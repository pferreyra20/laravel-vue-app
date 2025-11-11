<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Empresas_FacturacionModel;
use sgt\Models\Empresas_Facturacion_WSModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Empresas_FacturacionController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = Empresas_FacturacionModel::leftJoin('localidades','empresas_facturacion.id_localidad','=','localidades.id')
                ->leftJoin('partidos','localidades.id_partido','=','partidos.id')
                ->leftJoin('provincias','partidos.id_provincia','=','provincias.id')
                ->leftJoin('paises','provincias.id_pais','=','paises.id')
                ->select('empresas_facturacion.*', 'localidades.descripcion as localidad', 'localidades.codigo_postal', 'partidos.descripcion as partido', 'provincias.descripcion as provincia', 'paises.descripcion as pais')
                ->where('id_empresa', '=', \Auth::user()->id_empresa)
                ->orderBy('empresas_facturacion.id', 'desc')
                ->paginate(15);    
        } else {
            $table = Empresas_FacturacionModel::leftJoin('localidades','empresas_facturacion.id_localidad','=','localidades.id')
                ->leftJoin('partidos','localidades.id_partido','=','partidos.id')
                ->leftJoin('provincias','partidos.id_provincia','=','provincias.id')
                ->leftJoin('paises','provincias.id_pais','=','paises.id')
                ->select('empresas_facturacion.*', 'localidades.descripcion as localidad', 'localidades.codigo_postal', 'partidos.descripcion as partido', 'provincias.descripcion as provincia', 'paises.descripcion as pais')
                ->where('id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw('UPPER(descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).')')
                ->whereraw('UPPER(razon_social) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).')')
                ->whereraw('UPPER(cuit) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).')')
                ->orderBy('empresas_facturacion.razon_social', 'asc')
                ->paginate(15);    
        }

        return [
            'pagination' => [
                'total'        => $table->total(),
                'current_page' => $table->currentPage(),
                'per_page'     => $table->perPage(),
                'last_page'    => $table->lastPage(),
                'first_item'   => $table->firstItem(),
                'last_item'    => $table->lastItem(),
            ],
            'table' => $table
        ];
    }

    public function store(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');
        $this->save(1, $request);
    }

    public function update(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');
        $this->save(2, $request);
    }

    public function destroy(Request $request)
    {
    	// Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        try{
            //Inicio transaccion
            DB::beginTransaction();

            $ws = Empresas_Facturacion_WSModel::where('id_empresa', '=', \Auth::user()->id_empresa)
                ->where('id_empresa_facturacion', '=', $request->id)
                ->orderby('id', 'desc')
                ->get();

            foreach ($ws as $ws_1) {
                unlink(storage_path("app\public/".$ws_1->certificado_digital));
                unlink(storage_path("app\public/".$ws_1->privada_key));

                Empresas_Facturacion_WSModel::destroy($ws_1->id);
            }

            Empresas_FacturacionModel::destroy($request->id);

            // Confirma Transaccion
            DB::commit();

        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function select(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $select = Empresas_FacturacionModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('activo', '=', '1')
            ->orderBy('razon_social', 'asc')
            ->get();    

        return [ 'select' => $select ];
    }

    public function get(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $select = Empresas_FacturacionModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('id', '=', $request->id)
            ->get();    

        return [ 'select' => $select ];
    }

    public function get_ws(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $get = Empresas_Facturacion_WSModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->selectraw("*, (case when current_date between desde_fecha and hasta_fecha then 'VIGENTE' else 'VENCIDO' end) as estado, 0::smallint as eliminado")
            ->where('id_empresa_facturacion', '=', $request->id)
            ->orderby('id','asc')
            ->get();    

        return [ 'get' => $get ];
    }

    private function save($accion, $request){
        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'descripcion'=>'required',
            'razon_social'=>'required',
            'id_condicion_iva_empresa' => 'required|not_in:0',
            'cuit'=>'required',
            'sucursal_afip' => 'required|not_in:0'
        ];

        $messages = [
            'descripcion.required'=>'La descripcion es obligatoria',
            'razon_social.required'=>'La razon social es obligatoria',
            'id_condicion_iva_empresa.not_in' => 'La condicion de IVA no puede ser CERO',
            'cuit.required'=>'El CUIT es obligatorio',
            'sucursal_afip.not_in' => 'La sucursal por defecto de AFIP no puede ser CERO'
        ];
        $this->validate($request, $rules, $messages);

        if ($accion==1){
            // Insert
            $table = new Empresas_FacturacionModel;
            $table->id_empresa = \Auth::user()->id_empresa;
            $table->principal = 2;
        } else {
            // Update
            $table = Empresas_FacturacionModel::findOrFail($request->id);  
        }

        $table->id_user = \Auth::user()->id;
        $table->descripcion = $request->descripcion;
        $table->razon_social = $request->razon_social;
		$table->id_localidad = $request->id_localidad;
        $table->domicilio = $this->if_null($request->domicilio);
        $table->id_condicion_iva_empresa = $request->id_condicion_iva_empresa;
        $table->cuit = $request->cuit;
        $table->dgr = $this->if_null($request->dgr);
        $table->fecha_actividad = $request->fecha_actividad;
        $table->activo = $request->activo;
        $table->facturacion_m = $request->facturacion_m;
        $table->id_pais = $request->id_pais;
        $table->tipo_actividad = $request->tipo_actividad;
        $table->sucursal_afip = $request->sucursal_afip;

        $table->save();

        if ($accion==2){
        // Controla la Imagen
            try{
                //Inicio transaccion
                DB::beginTransaction();
            
                    // NUEVO CERTIFICADO
                if ($request->nuevo_certificado == true){
                    // NUEVOS
                    if ($request->hasFile('certificado_crt') && $request->hasFile('certificado_key')){
                        $name_crt = Str::uuid().".crt";
                        $name_key = Str::uuid().".key";

                        $ws = new Empresas_Facturacion_WSModel;
                        $ws->id_empresa = \Auth::user()->id_empresa;
                        $ws->id_empresa_facturacion = $table->id;
                        $ws->desde_fecha = $request->certificado_desde_fecha;
                        $ws->hasta_fecha = $request->certificado_hasta_fecha;

                        $ws->certificado_digital = $request->file('certificado_crt')->storeAs(\Auth::user()->id_empresa . '/afip/' . $request->cuit . '/certificados', $name_crt);
                        $ws->privada_key = $request->file('certificado_key')->storeAs(\Auth::user()->id_empresa . '/afip/' . $request->cuit . '/certificados', $name_key);

                        $ws->save();
                    }
                } else {
                    // ELIMINA
                    foreach ($request->certificados_ws as $key => $value) {
                        // Elimina registro
                        if ($value['eliminado'] == 1) {
                            unlink(storage_path("app\public/".$value['certificado_digital']));
                            unlink(storage_path("app\public/".$value['privada_key']));

                            $ws = Empresas_Facturacion_WSModel::destroy($value['id']);
                        }
                    }
                }

                // Confirma Transaccion
                DB::commit();

            } catch (Exception $e){
                DB::rollBack();
            }
        }
    }

    private function if_null($valor) {
    	$this->$valor = (is_null($valor) || empty($valor) || strlen($valor) < 1 ? '' : $valor);

    	return $this->$valor;
    }
}
