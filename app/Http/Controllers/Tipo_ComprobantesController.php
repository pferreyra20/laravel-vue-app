<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Tipo_ComprobantesModel;
use sgt\Models\Tipo_Comprobantes_AFIPModel;
use Illuminate\Support\Facades\DB;

class Tipo_ComprobantesController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = Tipo_ComprobantesModel::select(DB::raw("*, (case origen when 1 then 'VENTAS' when 2 then 'COMPRAS' when 3 then 'CAJA' when 4 then 'BANCOS' when 5 then 'TARJETAS' else '' end) as origen_descripcion, (case when origen<>3 then (case imputacion_iva when 1 then 'DEBITO IMPOSITIVO' when 2 then 'CREDITO IMPOSITIVO'  when 3 then 'DEBITO NO IMPOSITIVO' when 4 then 'CREDITO NO IMPOSITIVO' else '' end) else '' end) as imputacion_iva_descripcion, (case imputacion_caja when 1 then 'INGRESO' when 2 then 'EGRESO' else '' end) as imputacion_caja_descripcion, (case imputacion_ctacte when 1 then 'DEBITO' when 2 then 'CREDITO' else '' end) as imputacion_ctacte_descripcion"))
                ->where('id_empresa', '=', \Auth::user()->id_empresa)
            	->orderBy('id', 'desc')
            	->paginate(15);    
        } else {
            $table = Tipo_ComprobantesModel::select(DB::raw("*, (case origen when 1 then 'VENTAS' when 2 then 'COMPRAS' when 3 then 'CAJA' when 4 then 'BANCOS' when 5 then 'TARJETAS' else '' end) as origen_descripcion, (case when origen<>3 then (case imputacion_iva when 1 then 'DEBITO IMPOSITIVO' when 2 then 'CREDITO IMPOSITIVO'  when 3 then 'DEBITO NO IMPOSITIVO' when 4 then 'CREDITO NO IMPOSITIVO' else '' end) else '' end) as imputacion_iva_descripcion, (case imputacion_caja when 1 then 'INGRESO' when 2 then 'EGRESO' else '' end) as imputacion_caja_descripcion, (case imputacion_ctacte when 1 then 'DEBITO' when 2 then 'CREDITO' else '' end) as imputacion_ctacte_descripcion"))
                ->where('id_empresa', '=', \Auth::user()->id_empresa)
            	->whereraw('UPPER(descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).')')
            	->orderBy('descripcion', 'asc')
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
        
        Tipo_ComprobantesModel::destroy($request->id);
    }

    private function save($accion, $request){
        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'descripcion' => 'required|max:100',
            'abreviatura'=>'required|max:3',
            'origen'=>'digits_between:1,5',
            'imputacion_iva'=>'digits_between:1,4',
            'imputacion_caja'=>'digits_between:1,2',
            'imputacion_ctacte'=>'digits_between:1,2',
            'tipo_condicion'=>'digits_between:1,3'
        ];

        $messages = [
            'descripcion.required'=>'La Descripcion del tipo de comprobante es obligatoria',
            'abreviatura.required' => 'La Abreviatura del tipo de comprobante es obligatoria',
            'origen.digits_between' => 'La opcion de Origen no es valida',
            'imputacion_iva.digits_between' => 'La opcion de Imputacion de IVA no es valida',
            'imputacion_caja.digits_between' => 'La opcion de Imputacion de Caja no es valida',
            'imputacion_ctacte.digits_between' => 'La opcion de Imputacion de Cuenta Corriente no es valida',
            'tipo_condicion.digits_between' => 'La opcion de Tipo de Condicion no es valida'
        ];
        $this->validate($request, $rules, $messages);

        if ($accion==1){
            // Insert
            $table = new Tipo_ComprobantesModel;
            $table->id_empresa = \Auth::user()->id_empresa;
        } else {
            // Update
            $table = Tipo_ComprobantesModel::findOrFail($request->id);  
        }
        $table->descripcion = $request->descripcion;
        $table->abreviatura = $request->abreviatura;
        $table->origen = $request->origen;
        $table->imputacion_iva = $request->imputacion_iva;
        $table->imputacion_caja = $request->imputacion_caja;
        $table->imputacion_ctacte = $request->imputacion_ctacte;
        $table->observacion = $this->if_null($request->observacion);
        $table->tipo_condicion = $request->tipo_condicion;
        $table->activo = $request->activo;
        
        $table->save();
    }

    public function select(Request $request){
        if (!$request->ajax()) return redirect('/');

        $select = Tipo_ComprobantesModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('origen' , '=', $request->origen)
            ->where('activo' , '=', 1)
            ->orderBy('descripcion', 'asc')->get();

        return ['select' => $select];
    }

    public function get(Request $request){
        if (!$request->ajax()) return redirect('/');

        $get = Tipo_ComprobantesModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('id' , '=', $request->id_tipo_comprobante)
            ->where('activo' , '=', 1)
            ->get();

        return ['get' => $get];
    }

    public function select_caja(Request $request){
        if (!$request->ajax()) return redirect('/');

        $select = Tipo_ComprobantesModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('origen' , '=', 3)
            ->where('id' , '!=', $request->id_tipo_comprobantes_caja_turnos)
            ->where('id' , '!=', $request->id_tipo_comprobantes_caja_abonos)
            ->where('id' , '!=', $request->id_tipo_comprobantes_caja_recibo_cobranza)
            ->where('id' , '!=', $request->id_tipo_comprobantes_caja_orden_pago)
            ->where('activo' , '=', 1)
            ->orderBy('descripcion')
            ->get();

        return ['select' => $select];
    }

    public function select_pagos(Request $request){
        if (!$request->ajax()) return redirect('/');

        $select = Tipo_ComprobantesModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('origen' , '=', 3)
            ->where('activo' , '=', 1)
            ->where('id' , '=', $request->id_tipo_comprobantes_caja_recibo_cobranza)
            ->orwhere('id' , '=', $request->id_tipo_comprobantes_caja_orden_pago)
            ->orderBy('descripcion')
            ->get();

        return ['select' => $select];
    }

    public function select_bancos(Request $request){
        if (!$request->ajax()) return redirect('/');

        $select = Tipo_ComprobantesModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('origen' , '=', 4)
            ->where('imputacion_iva' , '>', 2)
            ->where('imputacion_caja' , '=', $request->imputacion_caja)
            ->where('activo' , '=', 1)
            ->orderBy('descripcion')
            ->get();

        return ['select' => $select];
    }

    public function select_ventas(Request $request){
        if (!$request->ajax()) return redirect('/');

        $select = Tipo_ComprobantesModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('origen' , '=', 1)
            ->where('activo' , '=', 1)
            ->orderBy('descripcion')
            ->get();

        return ['select' => $select];
    }

    public function select_caja_general(Request $request){
        if (!$request->ajax()) return redirect('/');

        $select = Tipo_ComprobantesModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('origen' , '=', 3)
            ->orderBy('descripcion')
            ->get();

        return ['select' => $select];
    }

    public function select_tarjetas_general(Request $request){
        if (!$request->ajax()) return redirect('/');

        $select = Tipo_ComprobantesModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('origen' , '=', 5)
            ->orderBy('descripcion')
            ->get();

        return ['select' => $select];
    }

    public function select_ventas_general(Request $request){
        if (!$request->ajax()) return redirect('/');

        $select = Tipo_ComprobantesModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('origen' , '=', 1)
            ->orderBy('descripcion')
            ->get();

        return ['select' => $select];
    }

    public function select_afip(Request $request){
        if (!$request->ajax()) return redirect('/');

        $select = Tipo_Comprobantes_AFIPModel::where('activo' , '=', 1)
            ->orderBy('id')
            ->get();

        return ['select' => $select];
    }

    private function if_null($valor) {
    	$this->$valor = (is_null($valor) || empty($valor) || strlen($valor) < 1 ? '' : $valor);

    	return $this->$valor;
    }
}
