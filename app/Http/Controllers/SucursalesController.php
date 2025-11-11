<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\SucursalesModel;
use Illuminate\Support\Facades\DB;

class SucursalesController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = SucursalesModel::join('tipo_comprobantes',function($join){
                $join->on('sucursales.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('sucursales.id_empresa','=','tipo_comprobantes.id_empresa');
                })
                ->leftjoin('empresas_facturacion',function($join){
                    $join->on('sucursales.id_empresa_facturacion','=','empresas_facturacion.id')
                         ->on('sucursales.id_empresa','=','empresas_facturacion.id_empresa');
                    })
            	->select(DB::raw("sucursales.*, tipo_comprobantes.descripcion as tipo_comprobante_descripcion, tipo_comprobantes.origen as tipo_comprobante_origen, (case sucursales.tipo_numeracion when 1 then 'AUTOMATICO' when 2 then 'MANUAL' else '' end) as tipo_numeracion_descripcion, (case sucursales.imprime when 1 then 'SI' when 2 then 'NO' else '' end) as imprime_descripcion, (case tipo_comprobantes.origen when 1 then 'VENTAS' when 2 then 'COMPRAS' when 3 then 'CAJA' when 4 then 'BANCOS' when 5 then 'TARJETAS' else '' end) as tipo_comprobante_origen_descripcion, tipo_comprobantes.imputacion_iva as tipo_comprobante_imputacion_iva, empresas_facturacion.razon_social as empresa_facturacion_razon_social"))
                ->where('sucursales.id_empresa', '=', \Auth::user()->id_empresa)
            	->orderBy('sucursales.id', 'desc')
            	->paginate(15);    
        } else {
            $table = SucursalesModel::join('tipo_comprobantes',function($join){
                $join->on('sucursales.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('sucursales.id_empresa','=','tipo_comprobantes.id_empresa');
                })
                ->leftjoin('empresas_facturacion',function($join){
                    $join->on('sucursales.id_empresa_facturacion','=','empresas_facturacion.id')
                         ->on('sucursales.id_empresa','=','empresas_facturacion.id_empresa');
                    })
            	->select(DB::raw("sucursales.*, tipo_comprobantes.descripcion as tipo_comprobante_descripcion, tipo_comprobantes.origen as tipo_comprobante_origen, (case sucursales.tipo_numeracion when 1 then 'AUTOMATICO' when 2 then 'MANUAL' else '' end) as tipo_numeracion_descripcion, (case sucursales.imprime when 1 then 'SI' when 2 then 'NO' else '' end) as imprime_descripcion, (case tipo_comprobantes.origen when 1 then 'VENTAS' when 2 then 'COMPRAS' when 3 then 'CAJA' when 4 then 'BANCOS' when 5 then 'TARJETAS' else '' end) as tipo_comprobante_origen_descripcion, tipo_comprobantes.imputacion_iva as tipo_comprobante_imputacion_iva, empresas_facturacion.razon_social as empresa_facturacion_razon_social"))
                ->where('sucursales.id_empresa', '=', \Auth::user()->id_empresa)
            	->whereraw('UPPER(tipo_comprobantes.descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).')')
            	->orderBy('tipo_comprobantes.descripcion', 'asc')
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
        
        SucursalesModel::destroy($request->id);
    }

    private function save($accion, $request){
        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
        	'id_tipo_comprobante' => 'required|not_in:0',
            'sucursal'=>'required|not_in:0',
            'tipo_numeracion'=>'digits_between:1,2',
            'ultimo_numero'=>'required',
            'imprime'=>'digits_between:1,2',
            'copias'=>'required'
        ];

        $messages = [
            'id_tipo_comprobante.not_in'=>'El tipo de comprobante es obligatorio',
            'sucursal.required' => 'La sucursal es obligatoria',
            'tipo_numeracion.digits_between' => 'La opcion de Tipo de numeracion no es valida',
            'ultimo_numero.required' => 'El ultimo numero es obligatorio',
            'imprime.digits_between' => 'La opcion de Imprime no es valida',
            'copias.required' => 'La copia es obligatoria'
        ];
        $this->validate($request, $rules, $messages);

        if ($accion==1){
            // Insert
            $table = new SucursalesModel;
            $table->id_empresa = \Auth::user()->id_empresa;
        } else {
            // Update
            $table = SucursalesModel::findOrFail($request->id);  
        }
        $table->id_tipo_comprobante = $request->id_tipo_comprobante;
        $table->letra =  $this->if_null($request->letra);
        $table->sucursal = $request->sucursal;
        $table->tipo_numeracion = $request->tipo_numeracion;
        $table->ultimo_numero = $request->ultimo_numero;
        $table->imprime = $request->imprime;
        $table->copias = $request->copias;
        $table->id_empresa_facturacion = $request->id_empresa_facturacion;
        $table->id_tipo_comprobante_afip = $request->id_tipo_comprobante_afip;
        
        $table->save();
    }

    public function get(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $sucursal = SucursalesModel::select('tipo_numeracion', 'ultimo_numero', 'imprime', 'copias', 'id_tipo_comprobante_afip')
        ->where('id_empresa', '=', \Auth::user()->id_empresa)
        ->where('id_tipo_comprobante', '=', $request->id_tipo_comprobante)
        ->where('letra', '=', $this->if_null($request->letra))
        ->where('sucursal', '=', $request->sucursal)
        ->get();    

        return [ 'get' => $sucursal ];
    }

    public function get_empresa(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $sucursal = SucursalesModel::select('tipo_numeracion', 'ultimo_numero', 'imprime', 'copias', 'id_tipo_comprobante_afip')
        ->where('id_empresa', '=', \Auth::user()->id_empresa)
        ->where('id_empresa_facturacion', '=', $request->id_empresa_facturacion)
        ->where('id_tipo_comprobante', '=', $request->id_tipo_comprobante)
        ->where('letra', '=', $this->if_null($request->letra))
        ->where('sucursal', '=', $request->sucursal)
        ->get();    

        return [ 'get' => $sucursal ];
    }
    
    private function if_null($valor) {
    	$this->$valor = (is_null($valor) || empty($valor) || strlen($valor) < 1 ? '' : $valor);

    	return $this->$valor;
    }
}
