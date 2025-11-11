<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Obra_Social_PrestacionesModel;
use sgt\Models\Obra_Social_Prestaciones_HistorialModel;
use sgt\Models\Users_Log_AccionesModel;
use Illuminate\Support\Facades\DB;

class Obra_Social_PrestacionesController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = Obra_Social_PrestacionesModel::join('obra_social',function($join){
                    $join->on('obra_social_prestaciones.id_obra_social','=','obra_social.id')
                         ->on('obra_social_prestaciones.id_empresa','=','obra_social.id_empresa');
                })
                ->selectraw("obra_social_prestaciones.*, obra_social.descripcion as obra_social_descripcion, (case obra_social_prestaciones.tipo when 1 then 'NORMAL' when 2 then 'ABONO' when 3 then 'GENERAL' else '' end)::character varying(10) as tipo_descripcion")
                ->where('obra_social_prestaciones.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('obra_social.activo', '=', 1)
                ->orderBy('obra_social.descripcion', 'asc', 'obra_social_prestaciones.codigo', 'asc')
                ->paginate(14);    
        } else {
            $table = Obra_Social_PrestacionesModel::join('obra_social',function($join){
                    $join->on('obra_social_prestaciones.id_obra_social','=','obra_social.id')
                         ->on('obra_social_prestaciones.id_empresa','=','obra_social.id_empresa');
                })
                ->selectraw("obra_social_prestaciones.*, obra_social.descripcion as obra_social_descripcion, (case obra_social_prestaciones.tipo when 1 then 'NORMAL' when 2 then 'ABONO' when 3 then 'GENERAL' else '' end)::character varying(10) as tipo_descripcion")
                ->where('obra_social_prestaciones.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('obra_social.activo', '=', 1)
                ->whereraw('(UPPER(obra_social_prestaciones.descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR UPPER(obra_social.descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR UPPER(obra_social_prestaciones.codigo) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).'))')
                ->orderBy('obra_social.descripcion', 'asc', 'obra_social_prestaciones.codigo', 'asc')
                ->paginate(14);    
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

            Obra_Social_PrestacionesModel::destroy($request->id);

            // LOG DE USUARIOS
            $log_users = new Users_Log_AccionesModel;
            $log_users->id_empresa = \Auth::user()->id_empresa;
            $log_users->id_user = \Auth::user()->id;
            $log_users->tabla = 'obra_social_prestaciones';
            $log_users->id_tabla = $request->id;
            $log_users->accion = 'ELIMINA PRESTACION ('.$request->obra_social.' - '.$request->prestacion.'): Numero: '.$request->codigo;

            $log_users->save();

            // Confirma Transaccion
            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function select(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $select = Obra_Social_PrestacionesModel::join('obra_social',function($join){
                    $join->on('obra_social_prestaciones.id_obra_social','=','obra_social.id')
                         ->on('obra_social_prestaciones.id_empresa','=','obra_social.id_empresa');
                })
            ->selectraw("obra_social_prestaciones.*, obra_social_prestaciones.descripcion || ' (' || obra_social_prestaciones.codigo || ')' as descripcion_codigo, 1::smallint as seleccionar")
            ->where('obra_social_prestaciones.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('obra_social.activo', '=', '1')
            ->where('obra_social_prestaciones.activo', '=', '1')
            ->where('obra_social_prestaciones.id_obra_social', '=', $request->id_obra_social)
            ->whereraw("(case " . $request->tipo . " when 0 then 1=1 when 1 then (obra_social_prestaciones.tipo=1 or obra_social_prestaciones.tipo=3) when 2 then (obra_social_prestaciones.tipo=2 or obra_social_prestaciones.tipo=3) else 1=2 end)")
            ->orderBy('obra_social_prestaciones.descripcion', 'asc')->get();    

        return [ 'select' => $select ];
    }

    public function select_historial(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $select = Obra_Social_Prestaciones_HistorialModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('id_obra_social_prestaciones', '=', $request->id_obra_social_prestacion)
            ->orderBy('id', 'desc')
            ->get();    

        return [ 'select' => $select ];
    }

    private function save($accion, $request){
        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'codigo' => 'required',
        	'id_obra_social' => 'required|not_in:0',
            'descripcion'=>'required',
            'turnos_reservados' => 'required|not_in:0'
        ];

        $messages = [
            'codigo.required'=>'El codigo de la prestación es obligatoria',
        	'id_obra_social.not_in' => 'La Obra Social no puede ser CERO',
            'descripcion.required'=>'La descripcion de la Obra Social es obligatoria',
            'turnos_reservados.not_in' => 'La cantidad de turnos reservados no puede ser CERO'
        ];
        $this->validate($request, $rules, $messages);

        try{
            //Inicio transaccion
            DB::beginTransaction();

            if ($accion==1){
                // Insert
                $table = new Obra_Social_PrestacionesModel;
                $table->id_empresa = \Auth::user()->id_empresa;
            } else {
                // Update
                $table = Obra_Social_PrestacionesModel::findOrFail($request->id);  
            }
            $table->id_obra_social = $request->id_obra_social;
            $table->codigo = $request->codigo;
            $table->descripcion = $request->descripcion;
            $table->arancel = $request->arancel;
            $table->coseguro = $request->coseguro;
            $table->turnos_reservados = $request->turnos_reservados;
            $table->observacion = $this->if_null($request->observacion);
            $table->activo = $request->activo;
            $table->activo_web = $request->activo_web;
            $table->limites_sesiones_dia = $request->limites_sesiones_dia;
            $table->tipo = $request->tipo;
            if ($request->tipo == 1){
                $table->cantidad_sesiones_abono = 0;
                $table->total_abono = 0;
            } else {
                $table->cantidad_sesiones_abono = $request->cantidad_sesiones_abono;
                $table->total_abono = $request->total_abono;
            }
            $table->id_tasa_iva = $request->id_tasa_iva;

            $table->save();

            /////////////////////
            // LOG DE USUARIOS //
            /////////////////////
            $log_users = new Users_Log_AccionesModel;
            $log_users->id_empresa = \Auth::user()->id_empresa;
            $log_users->id_user = \Auth::user()->id;
            $log_users->tabla = 'obra_social_prestaciones';
            if ($accion==1){
                // Insert
                $log_users->id_tabla = $table->id;
                $log_users->accion = 'NUEVA PRESTACION ('.$request->obra_social.' - '.$request->descripcion.'): Numero: '.$request->codigo.', Arancel: '.$request->arancel.', Coseguro: '.$request->coseguro;
            } else {
                // Update
                $log_users->id_tabla = $request->id;
                $log_users->accion = 'ACTUALIZA PRESTACION ('.$request->obra_social.' - '.$request->descripcion.'): Numero: '.$request->codigo.', Arancel: '.$request->arancel.', Coseguro: '.$request->coseguro;
            }
            $log_users->save();

            // Confirma Transaccion
            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function select_actualiza_costos(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $select = Obra_Social_PrestacionesModel::join('obra_social',function($join){
                    $join->on('obra_social_prestaciones.id_obra_social','=','obra_social.id')
                         ->on('obra_social_prestaciones.id_empresa','=','obra_social.id_empresa');
                })
            ->selectraw("obra_social_prestaciones.*, obra_social.descripcion as obra_social_descripcion, 0::numeric(15,2) as arancel_nuevo, 0::numeric(15,2) as coseguro_nuevo, 0::numeric(15,2) as total_abono_nuevo, (case obra_social_prestaciones.tipo when 1 then 'NORMAL' when 2 then 'ABONO' when 3 then 'GENERAL' else '' end)::character varying(10) as tipo_descripcion, 2::smallint as seleccionar")
            ->where('obra_social_prestaciones.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('obra_social.activo', '=', '1')
            ->where('obra_social_prestaciones.activo', '=', '1')
            ->whereraw("(obra_social_prestaciones.arancel<>0 or obra_social_prestaciones.coseguro<>0)")
            ->whereraw("case when ".$request->id_obra_social."=0 then 1=1 else obra_social_prestaciones.id_obra_social=".$request->id_obra_social." end")
            ->orderBy('obra_social.descripcion', 'asc', 'obra_social_prestaciones.codigo', 'asc')->get();    

        return [ 'select' => $select ];
    }


    public function update_costos(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        try{
            //Inicio transaccion
            DB::beginTransaction();

            $prestaciones = $request->prestaciones;
            foreach ($prestaciones as $key => $value) {
                if ($value['seleccionar'] == 2) {
                    $table = Obra_Social_PrestacionesModel::findOrFail($value['id']);  

                    $Arancel = '';
                    $CoSeguro = '';

                    // Actualiza el Arancel si corresponde
                    if ($request->actualiza_arancel == true && $value['arancel'] != 0 && $value['arancel_nuevo'] != 0){
                        $table->arancel = $value['arancel_nuevo'];
                        $Arancel = 'Arancel: '.$value['arancel_nuevo'].', ';
                    }

                    // Actualiza el coseguro si corresponde
                    if ($request->actualiza_coseguro == true && $value['coseguro'] != 0 && $value['coseguro_nuevo'] != 0){
                        $table->coseguro = $value['coseguro_nuevo'];
                        $CoSeguro = 'CoSeguro:'.$value['coseguro_nuevo'].' ';

                        if ($value['tipo'] == 2 || $value['tipo'] == 3) {
                            $table->total_abono = $value['total_abono_nuevo'];
                        } 
                    }
                    $table->save();

                    if ($Arancel != '' || $CoSeguro != '')
                    {
                        /////////////////////
                        // LOG DE USUARIOS //
                        /////////////////////
                        $log_users = new Users_Log_AccionesModel;
                        $log_users->id_empresa = \Auth::user()->id_empresa;
                        $log_users->id_user = \Auth::user()->id;
                        $log_users->tabla = 'obra_social_prestaciones';

                        $log_users->id_tabla = $value['id'];
                        $log_users->accion = 'ACTUALIZA MASIVA PRESTACION  ('.$value['obra_social_descripcion'].' - '.$value['descripcion'].'): Numero: '.$value['codigo'].', '.$Arancel.' '.$CoSeguro;
                        $log_users->save();
                    }
                }
            }
            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function codigo(Request $request){
        if (!$request->ajax()) return redirect('/');

        $codigo =  Obra_Social_PrestacionesModel::select('codigo')
            ->where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('id_obra_social', '=', $request->id_obra_social)
            ->orderBy('id', 'desc')
            ->limit(1)
            ->get();  

        return ['codigo' => $codigo];
    }

    public function copia(Request $request){
        if (!$request->ajax()) return redirect('/');

        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'id_obra_social_origen' => 'required|not_in:0'
        ];

        $messages = [
            'id_obra_social_origen.not_in' => 'Debe elegir la obra social origen'
        ];
        $this->validate($request, $rules, $messages);

        try{
            //Inicio transaccion
            DB::beginTransaction();

                // Cursor de las prestaciones
                $prestaciones = $request->prestaciones; //Array de las Prestaciones
                foreach ($prestaciones as $key => $value_p) {

                    // Cursor de Obra social destino
                    $obrasocialdestino = $request->obra_social_destino; //Array de las Obra social destino
                    foreach ($obrasocialdestino as $key => $value_o) {

                        // Controla que la obra social destino sea distinta a la origen
                        if ($request->id_obra_social_origen!=$value_o['id']) {
                            
                            // Pregunta si pasa todas la obras sociales o alguna en particular 
                            if ($request->id_obra_social_destino==0 || ($request->id_obra_social_destino!=0 && $value_o['id']==$request->id_obra_social_destino)) {

                                // Pregunta si pasa todas las prestaciones o sola las seleccionadas
                                if ($request->importa==1 || ($request->importa==2 && $value_p['seleccionar']==2)) {
                                    // Ejecuta consulta
                                    $consulta = "select * from obra_social_prestaciones_copia(".\Auth::user()->id_empresa."::integer, ".\Auth::user()->id."::integer, ".$request->id_obra_social_origen."::integer, ".$value_o['id']."::integer, ".$value_p['id']."::integer, ".$request->actualiza."::smallint, ".$request->actualiza_arancel."::smallint, ".$request->actualiza_coseguro."::smallint)";
                                    echo $consulta;
                                    $accion = DB::select($consulta);
                                }
                            }
                        }
                    }
                }

            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function update_coseguro_abonos(Request $request){
        $consulta = "select * from pacientes_abonos_actualizacion_coseguro(".\Auth::user()->id_empresa."::integer, ".$request->id_obra_social."::integer, ".$request->id_obra_social_prestacion."::integer, ".\Auth::user()->id."::integer, '".$request->observacion."'::character varying, '".$request->fecha."'::date)";
        $turnos_lineas = DB::select($consulta);
    }

    private function if_null($valor) {
    	$this->$valor = (is_null($valor) || empty($valor) || strlen($valor) < 1 ? '' : $valor);

    	return $this->$valor;
    }
}
