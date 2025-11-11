<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Movimientos_CajaModel;
use sgt\Models\Tarjetas_Creditos_MovimientosModel;
use sgt\Models\Bancos_Propios_MovimientosModel;
use sgt\Models\Cheques_TercerosModel;
use sgt\Models\PagosModel;
use sgt\Models\Users_Log_AccionesModel;
use Illuminate\Support\Facades\DB;


class Movimientos_CajaController extends Controller
{
    public function index_general(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
                $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
                })
                ->join('users',function($join){
                $join->on('movimientos_caja.id_user','=','users.id')
                     ->on('movimientos_caja.id_empresa','=','users.id_empresa');
                })
                ->leftJoin('pacientes',function($join){
                $join->on('movimientos_caja.id_paciente','=','pacientes.id')
                     ->on('movimientos_caja.id_empresa','=','pacientes.id_empresa');
                })
                ->leftJoin('medicos',function($join){
                $join->on('movimientos_caja.id_medico','=','medicos.id')
                     ->on('movimientos_caja.id_empresa','=','medicos.id_empresa');
                })
                ->leftJoin('obra_social',function($join){
                    $join->on('movimientos_caja.id_obra_social','=','obra_social.id')
                         ->on('movimientos_caja.id_empresa','=','obra_social.id_empresa');
                    })
            	->selectRaw("movimientos_caja.*, tipo_comprobantes.descripcion as tipo_comprobantes_descripcion, tipo_comprobantes.abreviatura as tipo_comprobantes_abreviatura, CONCAT(tipo_comprobantes.abreviatura, ' ', lpad(movimientos_caja.sucursal::character varying, 4, '0'), '-', lpad(movimientos_caja.numero::character varying, 8, '0'))::character varying AS comprobante_abreviatura, (case movimientos_caja.condicion when 1 then  'Contado' when 2 then 'Cta. Cte.' when 3 then 'Ambos' else '' end) as condicion_descripcion, (case tipo_comprobantes.imputacion_caja when 1 then  'Ingreso' when 2 then 'Egreso' else '' end) as imputacion_caja_descripcion, CONCAT(medicos.apellido, ' ', medicos.nombre) as medico, pacientes.apellido_nombre  as paciente, obra_social.descripcion as obra_social, users.nombre as user")
                ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('movimientos_caja.id_tipo_comprobante' , '!=', $request->id_tipo_comprobantes_caja_recibo_cobranza)
                ->where('movimientos_caja.id_tipo_comprobante' , '!=', $request->id_tipo_comprobantes_caja_orden_pago)
            	->orderByRaw('movimientos_caja.fecha desc, movimientos_caja.id desc')
            	->paginate(15);    
        } else {
        	$table = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
                $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
                })
                ->join('users',function($join){
                $join->on('movimientos_caja.id_user','=','users.id')
                     ->on('movimientos_caja.id_empresa','=','users.id_empresa');
                })
                ->leftJoin('pacientes',function($join){
                $join->on('movimientos_caja.id_paciente','=','pacientes.id')
                     ->on('movimientos_caja.id_empresa','=','pacientes.id_empresa');
                })
                ->leftJoin('medicos',function($join){
                $join->on('movimientos_caja.id_medico','=','medicos.id')
                     ->on('movimientos_caja.id_empresa','=','medicos.id_empresa');
                })
                ->leftJoin('obra_social',function($join){
                $join->on('movimientos_caja.id_obra_social','=','obra_social.id')
                    ->on('movimientos_caja.id_empresa','=','obra_social.id_empresa');
                })
                ->selectRaw("movimientos_caja.*, tipo_comprobantes.descripcion as tipo_comprobantes_descripcion, tipo_comprobantes.abreviatura as tipo_comprobantes_abreviatura, CONCAT(tipo_comprobantes.abreviatura, ' ', lpad(movimientos_caja.sucursal::character varying, 4, '0'), '-', lpad(movimientos_caja.numero::character varying, 8, '0'))::character varying AS comprobante_abreviatura, (case movimientos_caja.condicion when 1 then  'Contado' when 2 then 'Cta. Cte.' when 3 then 'Ambos' else '' end) as condicion_descripcion, (case tipo_comprobantes.imputacion_caja when 1 then  'Ingreso' when 2 then 'Egreso' else '' end) as imputacion_caja_descripcion, CONCAT(medicos.apellido, ' ', medicos.nombre) as medico, pacientes.apellido_nombre  as paciente, obra_social.descripcion as obra_social, users.nombre as user")
                ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('movimientos_caja.id_tipo_comprobante' , '!=', $request->id_tipo_comprobantes_caja_recibo_cobranza)
                ->where('movimientos_caja.id_tipo_comprobante' , '!=', $request->id_tipo_comprobantes_caja_orden_pago)
                //->whereraw('(UPPER(tipo_comprobantes.descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR CAST(movimientos_caja.sucursal as varchar) LIKE '.chr(39).$busqueda.chr(39).' OR CAST(movimientos_caja.numero as varchar) LIKE '.chr(39).$busqueda.chr(39).' OR CAST(movimientos_caja.fecha as varchar) LIKE '.chr(39).'%'.$busqueda.'%'.chr(39).' OR UPPER(COALESCE(pacientes.apellido_nombre,'.chr(39).chr(39).')) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR UPPER(CONCAT(COALESCE(medicos.apellido, '.chr(39).chr(39).'), ' .chr(39).' '.chr(39).', COALESCE(medicos.nombre,'.chr(39).chr(39).'))) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).'))')
                ->whereraw("(UPPER(tipo_comprobantes.descripcion) LIKE UPPER('%".$busqueda."%') OR CAST(movimientos_caja.sucursal as varchar) LIKE '".$busqueda."' OR CAST(movimientos_caja.numero as varchar) LIKE '".$busqueda."' OR CAST(movimientos_caja.fecha as varchar) LIKE '%".$busqueda."%' OR UPPER(COALESCE(pacientes.apellido_nombre,'')) LIKE UPPER('%".$busqueda."%') OR UPPER(CONCAT(COALESCE(medicos.apellido, ''), ' ', COALESCE(medicos.nombre,''))) LIKE UPPER('%".$busqueda."%') OR UPPER(obra_social.descripcion) LIKE UPPER('%".$busqueda."%') OR UPPER(movimientos_caja.observacion) LIKE UPPER('%".$busqueda."%'))")
            	->orderByRaw('movimientos_caja.fecha desc, movimientos_caja.id desc')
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

    public function index_pagos(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
                $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
                })
                ->join('users',function($join){
                $join->on('movimientos_caja.id_user','=','users.id')
                     ->on('movimientos_caja.id_empresa','=','users.id_empresa');
                })
                ->leftJoin('pacientes',function($join){
                $join->on('movimientos_caja.id_paciente','=','pacientes.id')
                     ->on('movimientos_caja.id_empresa','=','pacientes.id_empresa');
                })
                ->leftJoin('medicos',function($join){
                $join->on('movimientos_caja.id_medico','=','medicos.id')
                     ->on('movimientos_caja.id_empresa','=','medicos.id_empresa');
                })
                ->leftJoin('obra_social',function($join){
                    $join->on('movimientos_caja.id_obra_social','=','obra_social.id')
                         ->on('movimientos_caja.id_empresa','=','obra_social.id_empresa');
                })
                ->selectRaw("movimientos_caja.*, tipo_comprobantes.descripcion as tipo_comprobantes_descripcion, tipo_comprobantes.abreviatura as tipo_comprobantes_abreviatura, CONCAT(tipo_comprobantes.abreviatura, ' ', lpad(movimientos_caja.sucursal::character varying, 4, '0'), '-', lpad(movimientos_caja.numero::character varying, 8, '0'))::character varying AS comprobante_abreviatura, (case movimientos_caja.condicion when 1 then  'Contado' when 2 then 'Cta. Cte.' when 3 then 'Ambos' else '' end) as condicion_descripcion, (case tipo_comprobantes.imputacion_caja when 1 then  'Ingreso' when 2 then 'Egreso' else '' end) as imputacion_caja_descripcion, CONCAT(medicos.apellido, ' ', medicos.nombre) as medico, CONCAT(pacientes.apellido, ' ', pacientes.nombre)  as paciente, obra_social.descripcion as obra_social, users.nombre as user")
                ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw('(movimientos_caja.id_tipo_comprobante='.$request->id_tipo_comprobantes_caja_recibo_cobranza.' or movimientos_caja.id_tipo_comprobante='.$request->id_tipo_comprobantes_caja_orden_pago.')')
                ->orderByRaw('movimientos_caja.fecha desc, movimientos_caja.id desc')
                ->paginate(15);    
        } else {
            $table = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
                $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
                })
                ->join('users',function($join){
                $join->on('movimientos_caja.id_user','=','users.id')
                     ->on('movimientos_caja.id_empresa','=','users.id_empresa');
                })
                ->leftJoin('pacientes',function($join){
                $join->on('movimientos_caja.id_paciente','=','pacientes.id')
                     ->on('movimientos_caja.id_empresa','=','pacientes.id_empresa');
                })
                ->leftJoin('medicos',function($join){
                $join->on('movimientos_caja.id_medico','=','medicos.id')
                     ->on('movimientos_caja.id_empresa','=','medicos.id_empresa');
                })
                ->leftJoin('obra_social',function($join){
                    $join->on('movimientos_caja.id_obra_social','=','obra_social.id')
                         ->on('movimientos_caja.id_empresa','=','obra_social.id_empresa');
                })
                ->selectRaw("movimientos_caja.*, tipo_comprobantes.descripcion as tipo_comprobantes_descripcion, tipo_comprobantes.abreviatura as tipo_comprobantes_abreviatura, CONCAT(tipo_comprobantes.abreviatura, ' ', lpad(movimientos_caja.sucursal::character varying, 4, '0'), '-', lpad(movimientos_caja.numero::character varying, 8, '0'))::character varying AS comprobante_abreviatura, (case movimientos_caja.condicion when 1 then  'Contado' when 2 then 'Cta. Cte.' when 3 then 'Ambos' else '' end) as condicion_descripcion, (case tipo_comprobantes.imputacion_caja when 1 then  'Ingreso' when 2 then 'Egreso' else '' end) as imputacion_caja_descripcion, CONCAT(medicos.apellido, ' ', medicos.nombre) as medico, CONCAT(pacientes.apellido, ' ', pacientes.nombre)  as paciente, obra_social.descripcion as obra_social, users.nombre as user")
                ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw('(movimientos_caja.id_tipo_comprobante='.$request->id_tipo_comprobantes_caja_recibo_cobranza.' or movimientos_caja.id_tipo_comprobante='.$request->id_tipo_comprobantes_caja_orden_pago.')')
                ->whereraw("(UPPER(tipo_comprobantes.descripcion) LIKE UPPER('%".$busqueda."%') OR CAST(movimientos_caja.sucursal as varchar) LIKE '".$busqueda."' OR CAST(movimientos_caja.numero as varchar) LIKE '".$busqueda."' OR CAST(movimientos_caja.fecha as varchar) LIKE '%".$busqueda."%' OR UPPER(COALESCE(pacientes.apellido_nombre,'')) LIKE UPPER('%".$busqueda."%') OR UPPER(CONCAT(COALESCE(medicos.apellido, ''), ' ', COALESCE(medicos.nombre,''))) LIKE UPPER('%".$busqueda."%'))")
                ->orderByRaw('movimientos_caja.fecha desc, movimientos_caja.id desc')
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
        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'fecha' => 'required',
            'id_tipo_comprobante'=>'required',
            'sucursal'=>'required|numeric',
            'numero'=>'required|numeric',
            'condicion'=>'required|digits_between:1,3',
            'total'=>'numeric|required|not_in:0',
            'saldo'=>'numeric',
            'efectivo'=>'numeric',
            'bancos'=>'numeric',
            'cheques'=>'numeric',
            'tarjetas'=>'numeric',
            'id_medico'=>'numeric',
            'id_paciente'=>'numeric'
        ];

        $messages = [
            'fecha.required'=>'La Fecha es obligatoria',
            'id_tipo_comprobante.required' => 'El tipo de comprobante es obligatorio',
            'total.not_in' => 'El Total no puede ser CERO'
        ];
        $this->validate($request, $rules, $messages);

        try{
            //Inicio transaccion
            DB::beginTransaction();

            $table = new Movimientos_CajaModel;

            if ($request->condicion==2) {
                $request->efectivo = 0;
                $request->bancos = 0;
                $request->cheques = 0;
                $request->tarjetas = 0;
                $request->otros = 0;

                $request->efectivo_efectivo = 0;
                $request->efectivo_tarjeta = 0;
                $request->efectivo_bancos = 0;
                $request->efectivo_cheques = 0;
                $request->efectivo_otros = 0;

                $request->saldo = $request->total;
            } else {
                $request->saldo = 0;
            }

            // Si es recibo de cobranza u orden de pago
            if ($request->id_tipo_comprobante == $request->id_tipo_comprobantes_caja_recibo_cobranza || $request->id_tipo_comprobante == $request->id_tipo_comprobantes_caja_orden_pago) {
                $table->condicion = 1;

                if ($request->total>$request->cancela) {
                    $request->saldo = $request->total - $request->cancela;
                }
            }

            $table->id_empresa = \Auth::user()->id_empresa;
            $table->id_user = \Auth::user()->id;
            $table->fecha = $request->fecha;
            $table->id_tipo_comprobante = $request->id_tipo_comprobante;
            $table->sucursal = $request->sucursal;
            $table->numero = $request->numero;
            $table->condicion = $request->condicion;
            $table->total = $request->total;
            $table->saldo = $request->saldo;
            $table->efectivo = $request->efectivo;
            $table->bancos = $request->bancos;
            $table->cheques = $request->cheques;
            $table->tarjetas = $request->tarjetas;
            $table->otros = $request->otros;
            $table->efectivo_efectivo = $request->efectivo_efectivo;
            $table->efectivo_tarjeta = $request->efectivo_tarjeta;
            $table->efectivo_bancos = $request->efectivo_bancos;
            $table->efectivo_cheques = $request->efectivo_cheques;
            $table->efectivo_otros = $request->efectivo_otros;
            $table->id_medico = $request->id_medico;
            $table->id_paciente = $request->id_paciente;
            $table->id_obra_social = $request->id_obra_social;
            $table->observacion = $this->if_null($request->observacion);

            $table->save();

            // Guardo los movimientos de comprobantes cancelados
            if ($request->id_tipo_comprobante == $request->id_tipo_comprobantes_caja_recibo_cobranza || $request->id_tipo_comprobante == $request->id_tipo_comprobantes_caja_orden_pago) {
                
                $pagos = $request->movimientos_pagos;

                if (count($pagos)>0) {
                    foreach ($pagos as $key => $value) {                        
                        if ($value['cancela'] != 0) {

                            $detalles = new PagosModel;
                            $detalles->id_empresa               = \Auth::user()->id_empresa;
                            $detalles->id_movimientos_caja_pago = $table->id;

                            // Movimientos de caja
                            if ($value['origen'] == 1) {
                                $detalles->id_movimientos_caja = $value['id'];
                            } 

                            // Ventas
                            if ($value['origen'] == 2) {
                                $detalles->id_ventas = $value['id'];
                            } 
                            
                            $detalles->cancela                  = $value['cancela'];
                            $detalles->save();
                        }
                    }
                }
            }

            // Guardo los movimientos de tarjetas
            if ($table->tarjetas>0) {
                $tarjetas = $request->movimientos_tarjetas;

                if (count($tarjetas)<=0) {
                    throw new Exception('Se debe ingresar movimientos de tarjetas!!!');
                }

                $total_suma = 0;
                foreach ($tarjetas as $key => $value) {
                    /*$rules = [
                        'id_tarjeta_credito'.$key => 'required|not_in:0',
                        'id_tipo_comprobante'.$key => 'required|not_in:0',
                        'sucursal'.$key => 'required|not_in:0',
                        'numero'.$key => 'required|not_in:0',
                        'lote'.$key => 'required|not_in:0',
                        'cupon'.$key => 'required|not_in:0',
                        'cuotas'.$key => 'required|not_in:0',
                        'total'=>'numeric|required|not_in:0'
                    ];

                    $messages = [
                        'id_tarjeta_credito'.$key.'.not_in' => 'TARJETAS: El banco es obligatorio',
                        'id_tipo_comprobante'.$key.'.not_in' => 'TARJETAS: El comprobante es obligatorio',
                        'sucursal'.$key.'.not_in' => 'TARJETAS: La sucural es obligatorio',
                        'numero'.$key.'.not_in' => 'TARJETAS: La numero es obligatorio',
                        'lote'.$key.'.not_in' => 'TARJETAS: El lote es obligatorio',
                        'cupon'.$key.'.not_in' => 'TARJETAS: El cupon es obligatorio',
                        'cuotas'.$key.'.not_in' => 'TARJETAS: Las cuotas son obligatorias',
                        'total'.$key.'.not_in' => 'TARJETAS: El Total no puede ser CERO'
                    ];
                    $this->validate($request, $rules, $messages);*/

                    $detalles = new Tarjetas_Creditos_MovimientosModel;
                    $detalles->id_user             = \Auth::user()->id;
                    $detalles->id_empresa          = \Auth::user()->id_empresa;
                    $detalles->id_tarjeta_credito  = $value['id_tarjeta_credito'];
                    $detalles->fecha               = $table->fecha;
                    $detalles->fecha_caja          = $table->fecha;
                    $detalles->id_tipo_comprobante = $value['id_tipo_comprobante'];
                    $detalles->sucursal            = $value['sucursal'];
                    $detalles->numero              = $value['numero'];
                    $detalles->lote                = $value['lote'];
                    $detalles->cupon               = $value['cupon'];
                    $detalles->cuotas              = $value['cuotas'];
                    $detalles->total               = $value['total'];
                    $detalles->id_movimiento_caja  = $table->id;
                    $detalles->save();

                    $total_suma = $total_suma + $detalles->total;
                }

                if ($table->tarjetas != $total_suma) {
                    throw new Exception('El total de tarjetas ingresados no corresponde con el total de las cupones ingresados');
                }
            }

            // Guardo los movimientos de bancos propios
            if ($table->bancos>0) {
                $bancos_propios = $request->movimientos_bancos_propios;

                if (count($bancos_propios)<=0) {
                    throw new Exception('Se debe ingresar movimientos de bancos propios!!!');
                }

                $total_suma = 0;
                foreach ($bancos_propios as $key => $value) {
                    /*$rules = [
                        'id_banco_propio'.$key => 'required|not_in:0',
                        'id_tipo_comprobante'.$key => 'required|not_in:0',
                        'sucursal'.$key => 'required|not_in:0',
                        'numero'.$key => 'required|not_in:0',
                        'total'=>'numeric|required|not_in:0'
                    ];

                    $messages = [
                        'id_banco_propio'.$key.'.not_in' => 'BANCOS PROPIOS: El banco es obligatorio',
                        'id_tipo_comprobante'.$key.'.not_in' => 'BANCOS PROPIOS: El comprobante es obligatorio',
                        'sucursal'.$key.'.not_in' => 'BANCOS PROPIOS: La sucural es obligatorio',
                        'numero'.$key.'.not_in' => 'BANCOS PROPIOS: La numero es obligatorio',
                        'total'.$key.'.not_in' => 'BANCOS PROPIOS: El Total no puede ser CERO'
                    ];
                    $this->validate($request, $rules, $messages);*/

                    $detalles = new Bancos_Propios_MovimientosModel;
                    $detalles->id_user             = \Auth::user()->id;
                    $detalles->id_empresa          = \Auth::user()->id_empresa;
                    $detalles->id_banco_propio     = $value['id_banco_propio'];
                    $detalles->fecha               = $table->fecha;
                    $detalles->fecha_caja          = $table->fecha;
                    $detalles->id_tipo_comprobante = $value['id_tipo_comprobante'];
                    $detalles->sucursal            = $value['sucursal'];
                    $detalles->numero              = $value['numero'];
                    $detalles->total               = $value['total'];
                    $detalles->id_movimiento_caja  = $table->id;
                    $detalles->save();

                    $total_suma = $total_suma + $detalles->total;
                }

                if ($table->bancos != $total_suma) {
                    throw new Exception('El total de bancos ingresados no corresponde con el total de las movimientos ingresados');
                }
            }

            // movimientos de cheques de terceros
            if ($table->cheques>0) {
                $cheques_terceros = $request->movimientos_cheques_terceros;

                if (count($cheques_terceros)<=0) {
                    throw new Exception('Se debe ingresar movimientos de Cheques!!!');
                }
                
                $total_suma = 0;
                foreach ($cheques_terceros as $key => $value) {
                    if ($request->imputacion_caja == 1){
                        /*$rules = [
                            'fecha'.$key => 'required',
                            'fecha_cobro'.$key => 'required',
                            'titular'.$key =>'required',
                            'cuit_titular'.$key =>'required',
                            'numero'.$key =>'required|numeric',
                            'numero_cuenta'.$key =>'required',
                            'total'.$key =>'numeric|required|not_in:0'
                        ];

                        $messages = [
                            'fecha'.$key.'.required'=>'CHEQUES: La Fecha de emision es obligatoria',
                            'fecha_cobro'.$key.'.required'=>'CHEQUES: La Fecha de cobro es obligatoria',
                            'titular'.$key.'.required'=>'CHEQUES: Es necesario que ingrese el titular del cheque',
                            'cuit_titular'.$key.'.required'=>'CHEQUES: Es necesario que ingrese el CUIT del titular del cheque',
                            'numero'.$key.'.required'=>'CHEQUES: El Nº de cheque es obligatorio',
                            'total'.$key.'.not_in' => 'CHEQUES: El Total no puede ser CERO'
                        ];
                        $this->validate($request, $rules, $messages);*/

                        $detalles = new Cheques_TercerosModel;
                        $detalles->id_user                     = \Auth::user()->id;
                        $detalles->id_empresa                  = \Auth::user()->id_empresa;
                        $detalles->id_banco_sucursal           = $value['id_banco_sucursal'];
                        $detalles->fecha                       = $value['fecha'];
                        $detalles->fecha_caja                  = $table->fecha;
                        $detalles->fecha_cobro                 = $value['fecha_cobro'];
                        $detalles->echeq                       = $value['echeq'];
                        $detalles->echeq_numero                = $this->if_null($value['echeq_numero']);
                        $detalles->titular                     = $value['titular'];
                        $detalles->cuit_titular                = $value['cuit_titular'];
                        $detalles->numero                      = $value['numero'];
                        $detalles->numero_cuenta               = $value['numero_cuenta'];
                        $detalles->total                       = $value['total'];
                        $detalles->ingreso_id_movimientos_caja = $table->id;
                        $detalles->save();

                        $total_suma = $total_suma + $detalles->total;
                    } else {
                        if ($value['seleccionado']==1) {
                            // Da de baja los cheques
                            $detalles = Cheques_TercerosModel::findOrFail($value['id']);
                            $detalles->fecha_baja = $table->fecha;
                            $detalles->baja_id_movimientos_caja = $table->id;
                            $detalles->save();

                            $total_suma = $total_suma + $detalles->total ;
                        }
                    }
                }

                if ($table->cheques != $total_suma) {
                    if ($request->imputacion_caja == 1){
                        throw new Exception('El total de cheques ingresados no corresponde con el total de las movimientos ingresados');
                    } else {
                        throw new Exception('El total de cheques dados de baja no corresponde con el total de las movimientos ingresados');
                    }
                }
            }
            
            /////////////////////
            // LOG DE USUARIOS //
            /////////////////////
            $log_users = new Users_Log_AccionesModel;
            $log_users->id_empresa = \Auth::user()->id_empresa;
            $log_users->id_user = \Auth::user()->id;
            $log_users->tabla = 'movimientos_caja';
            $log_users->id_tabla = $table->id;

            // Recibos de cobranza u Orden de pago
            if ($request->id_tipo_comprobante == $request->id_tipo_comprobantes_caja_recibo_cobranza || $request->id_tipo_comprobante == $request->id_tipo_comprobantes_caja_orden_pago) {
                // Pacientes
                if ($request->tipo== 1) {
                    if ($request->tipo_forma_pago == 1) {
                        $log_users->accion = 'NUEVO MOVIMIENTO DE CAJA ('.$request->tipo_comprobante.') SUCURSAL Nro.: '.$request->sucursal.' NUMERO: '.$request->numero.', PACIENTE: '.$request->paciente.' (TOTAL $'.$request->total.': EFECTIVO $'.$request->efectivo_efectivo.' TARJETAS $'.$request->efectivo_tarjeta.' BANCOS $'.$request->efectivo_bancos.' CHEQUES $'.$request->efectivo_cheques.' OTROS $'.$request->efectivo_otros.')';
                    } else {
                        $log_users->accion = 'NUEVO MOVIMIENTO DE CAJA ('.$request->tipo_comprobante.') SUCURSAL Nro.: '.$request->sucursal.' NUMERO: '.$request->numero.', PACIENTE: '.$request->paciente.' (TOTAL $'.$request->total.': EFECTIVO $'.$request->efectivo.' TARJETAS $'.$request->tarjetas.' BANCOS $'.$request->bancos.' CHEQUES $'.$request->cheques.' OTROS $'.$request->otros.')';
                    }
                } else {
                    // Medicos
                    if ($request->tipo == 2) {
                        if ($request->tipo_forma_pago == 1) {
                            $log_users->accion = 'NUEVO MOVIMIENTO DE CAJA ('.$request->tipo_comprobante.') SUCURSAL Nro.: '.$request->sucursal.' NUMERO: '.$request->numero.', PROFESIONAL: '.$request->medico.' (TOTAL $'.$request->total.': EFECTIVO $'.$request->efectivo_efectivo.' TARJETAS $'.$request->efectivo_tarjeta.' BANCOS $'.$request->efectivo_bancos.' CHEQUES $'.$request->efectivo_cheques.' OTROS $'.$request->efectivo_otros.')';
                        } else {
                            $log_users->accion = 'NUEVO MOVIMIENTO DE CAJA ('.$request->tipo_comprobante.') SUCURSAL Nro.: '.$request->sucursal.' NUMERO: '.$request->numero.', PROFESIONAL: '.$request->medico.' (TOTAL $'.$request->total.': EFECTIVO $'.$request->efectivo.' TARJETAS $'.$request->tarjetas.' BANCOS $'.$request->bancos.' CHEQUES $'.$request->cheques.' OTROS $'.$request->otros.')';
                        }
                    } else {
                        // Obra Social
                        if ($request->tipo == 3) {
                            if ($request->tipo_forma_pago == 1) {
                                $log_users->accion = 'NUEVO MOVIMIENTO DE CAJA ('.$request->tipo_comprobante.') SUCURSAL Nro.: '.$request->sucursal.' NUMERO: '.$request->numero.', OBRA SOCIAL: '.$request->obra_social.' (TOTAL $'.$request->total.': EFECTIVO $'.$request->efectivo_efectivo.' TARJETAS $'.$request->efectivo_tarjeta.' BANCOS $'.$request->efectivo_bancos.' CHEQUES $'.$request->efectivo_cheques.' OTROS $'.$request->efectivo_otros.')';
                            } else {
                                $log_users->accion = 'NUEVO MOVIMIENTO DE CAJA ('.$request->tipo_comprobante.') SUCURSAL Nro.: '.$request->sucursal.' NUMERO: '.$request->numero.', OBRA SOCIAL: '.$request->obra_social.' (TOTAL $'.$request->total.': EFECTIVO $'.$request->efectivo.' TARJETAS $'.$request->tarjetas.' BANCOS $'.$request->bancos.' CHEQUES $'.$request->cheques.' OTROS $'.$request->otros.')';
                            }
                        }
                    }
                }
            } else {
                // Pacientes
                if ($request->id_tipo_comprobante == $request->id_tipo_comprobantes_caja_egreso_pacientes || $request->id_tipo_comprobante == $request->id_tipo_comprobantes_caja_ingreso_pacientes) {
                    if ($request->condicion == 1) {
                        if ($request->tipo_forma_pago == 1) {
                            $log_users->accion = 'NUEVO MOVIMIENTO DE CAJA ('.$request->tipo_comprobante.') SUCURSAL Nro.: '.$request->sucursal.' NUMERO: '.$request->numero.', PACIENTE: '.$request->paciente.' (CONTADO $'.$request->total.': EFECTIVO $'.$request->efectivo_efectivo.' TARJETAS $'.$request->efectivo_tarjeta.' BANCOS $'.$request->efectivo_bancos.' CHEQUES $'.$request->efectivo_cheques.' OTROS $'.$request->efectivo_otros.')';
                        } else {
                            $log_users->accion = 'NUEVO MOVIMIENTO DE CAJA ('.$request->tipo_comprobante.') SUCURSAL Nro.: '.$request->sucursal.' NUMERO: '.$request->numero.', PACIENTE: '.$request->paciente.' (CONTADO $'.$request->total.': EFECTIVO $'.$request->efectivo.' TARJETAS $'.$request->tarjetas.' BANCOS $'.$request->bancos.' CHEQUES $'.$request->cheques.' OTROS $'.$request->otros.')';
                        }
                    } else {
                        $log_users->accion = 'NUEVO MOVIMIENTO DE CAJA ('.$request->tipo_comprobante.') SUCURSAL Nro.: '.$request->sucursal.' NUMERO: '.$request->numero.', PACIENTE: '.$request->paciente.' (CUENTA CORRIENTE $'.$request->total.')';
                    }
                } else {
                    // Medicos
                    if ($request->id_tipo_comprobante == $request->id_tipo_comprobantes_caja_egreso_medicos || $request->id_tipo_comprobante == $request->id_tipo_comprobantes_caja_ingreso_medicos) {
                        if ($request->condicion == 1) {
                            if ($request->tipo_forma_pago == 1) {
                                $log_users->accion = 'NUEVO MOVIMIENTO DE CAJA ('.$request->tipo_comprobante.') SUCURSAL Nro.: '.$request->sucursal.' NUMERO: '.$request->numero.', PROFESIONAL: '.$request->medico.' (CONTADO $'.$request->total.': EFECTIVO $'.$request->efectivo_efectivo.' TARJETAS $'.$request->efectivo_tarjeta.' BANCOS $'.$request->efectivo_bancos.' CHEQUES $'.$request->efectivo_cheques.' OTROS $'.$request->efectivo_otros.')';
                            } else {
                                $log_users->accion = 'NUEVO MOVIMIENTO DE CAJA ('.$request->tipo_comprobante.') SUCURSAL Nro.: '.$request->sucursal.' NUMERO: '.$request->numero.', PROFESIONAL: '.$request->medico.' (CONTADO $'.$request->total.': EFECTIVO $'.$request->efectivo.' TARJETAS $'.$request->tarjetas.' BANCOS $'.$request->bancos.' CHEQUES $'.$request->cheques.' OTROS $'.$request->otros.')';
                            }
                        } else {
                            $log_users->accion = 'NUEVO MOVIMIENTO DE CAJA ('.$request->tipo_comprobante.') SUCURSAL Nro.: '.$request->sucursal.' NUMERO: '.$request->numero.', PROFESIONAL: '.$request->medico.' (CUENTA CORRIENTE $'.$request->total.')';
                        }
                    } else {
                        // Obra Social
                        if ($request->id_tipo_comprobante == $request->id_tipo_comprobantes_caja_egreso_obra_social || $request->id_tipo_comprobante == $request->id_tipo_comprobantes_caja_ingreso_obra_social) {
                            if ($request->condicion == 1) {
                                if ($request->tipo_forma_pago == 1) {
                                    $log_users->accion = 'NUEVO MOVIMIENTO DE CAJA ('.$request->tipo_comprobante.') SUCURSAL Nro.: '.$request->sucursal.' NUMERO: '.$request->numero.', OBRA SOCIAL: '.$request->obra_social.' (CONTADO $'.$request->total.': EFECTIVO $'.$request->efectivo_efectivo.' TARJETAS $'.$request->efectivo_tarjeta.' BANCOS $'.$request->efectivo_bancos.' CHEQUES $'.$request->efectivo_cheques.' OTROS $'.$request->efectivo_otros.')';
                                } else {
                                    $log_users->accion = 'NUEVO MOVIMIENTO DE CAJA ('.$request->tipo_comprobante.') SUCURSAL Nro.: '.$request->sucursal.' NUMERO: '.$request->numero.', OBRA SOCIAL: '.$request->obra_social.' (CONTADO $'.$request->total.': EFECTIVO $'.$request->efectivo.' TARJETAS $'.$request->tarjetas.' BANCOS $'.$request->bancos.' CHEQUES $'.$request->cheques.' OTROS $'.$request->otros.')';
                                }
                            } else {
                                $log_users->accion = 'NUEVO MOVIMIENTO DE CAJA ('.$request->tipo_comprobante.') SUCURSAL Nro.: '.$request->sucursal.' NUMERO: '.$request->numero.', OBRA SOCIAL: '.$request->obra_social.' (CUENTA CORRIENTE $'.$request->total.')';
                            }
                        } else {
                            // General
                            if ($request->tipo_forma_pago == 1) {
                                $log_users->accion = 'NUEVO MOVIMIENTO DE CAJA ('.$request->tipo_comprobante.') SUCURSAL Nro.: '.$request->sucursal.' NUMERO: '.$request->numero.' (TOTAL $'.$request->total.': EFECTIVO $'.$request->efectivo_efectivo.' TARJETAS $'.$request->efectivo_tarjeta.' BANCOS $'.$request->efectivo_bancos.' CHEQUES $'.$request->efectivo_cheques.' OTROS $'.$request->efectivo_otros.')';
                            } else {
                                $log_users->accion = 'NUEVO MOVIMIENTO DE CAJA ('.$request->tipo_comprobante.') SUCURSAL Nro.: '.$request->sucursal.' NUMERO: '.$request->numero.' (TOTAL $'.$request->total.': EFECTIVO $'.$request->efectivo.' TARJETAS $'.$request->tarjetas.' BANCOS $'.$request->bancos.' CHEQUES $'.$request->cheques.' OTROS $'.$request->otros.')';
                            }
                        }
                    }
                }
            }
            $log_users->save();

            DB::commit();

            return ['id' => $table->id];
        } catch (Exception $e){
            DB::rollBack();

            return ['id' => 0];
        }
    }

    public function destroy(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');
        
        try{
            //Inicio transaccion
            DB::beginTransaction();   

            Movimientos_CajaModel::destroy($request->id);

            // LOG DE USUARIOS
            $log_users = new Users_Log_AccionesModel;
            $log_users->id_empresa = \Auth::user()->id_empresa;
            $log_users->id_user = \Auth::user()->id;
            $log_users->tabla = 'movimientos_caja';
            $log_users->id_tabla = $request->id;
            $log_users->accion = 'ELIMINA MOVIMIENTO DE CAJA ('.$request->tipo_comprobante.') SUCURSAL Nro.: '.$request->sucursal.' NUMERO: '.$request->numero;

            $log_users->save();

            // Confirma Transaccion
            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function get_movimiento(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
            $movimiento = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
                $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
                })
                ->selectRaw("movimientos_caja.*, tipo_comprobantes.descripcion as tipo_comprobantes_descripcion, tipo_comprobantes.abreviatura as tipo_comprobantes_abreviatura, tipo_comprobantes.abreviatura || ' ' || lpad(movimientos_caja.sucursal::character varying, 4, '0') || '-' || lpad(movimientos_caja.numero::character varying, 8, '0') AS comprobante")
                ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('movimientos_caja.id', '=', $request->id)
                ->get();    

        return [ 'movimiento' => $movimiento ];
    }

    public function get_movimiento_abono(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
            $movimiento = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
                $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
                })
                ->selectRaw("movimientos_caja.*, tipo_comprobantes.descripcion as tipo_comprobantes_descripcion, tipo_comprobantes.abreviatura as tipo_comprobantes_abreviatura, tipo_comprobantes.abreviatura || ' ' || lpad(movimientos_caja.sucursal::character varying, 4, '0') || '-' || lpad(movimientos_caja.numero::character varying, 8, '0') || ' (' || case movimientos_caja.condicion when 1 then 'CONTADO' when 2 then 'CUENTA CORRIENTE' when 3 then 'CONTADO CON ENTREGA' else '' end || ')' AS comprobante")
                ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('movimientos_caja.id_pacientes_abonos', '=', $request->id_abono)
                ->where('movimientos_caja.id_pacientes_abonos_lineas', '=', 0)
                ->get();    

        return [ 'movimiento' => $movimiento ];
    }

    public function get_movimiento_abono_lineas(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
            $movimientos = Movimientos_CajaModel::join('pacientes_abonos_lineas',function($join){
                    $join->on('movimientos_caja.id_pacientes_abonos_lineas','=','pacientes_abonos_lineas.id')
                        ->on('movimientos_caja.id_empresa','=','pacientes_abonos_lineas.id_empresa');
                    })
                ->join('obra_social',function($join){
                    $join->on('pacientes_abonos_lineas.id_obra_social', '=', 'obra_social.id')
                        ->on('pacientes_abonos_lineas.id_empresa','=','obra_social.id_empresa');
                    })
                ->join('obra_social_prestaciones',function($join){
                    $join->on('pacientes_abonos_lineas.id_obra_social_prestaciones', '=', 'obra_social_prestaciones.id')
                        ->on('pacientes_abonos_lineas.id_empresa','=','obra_social_prestaciones.id_empresa');
                    })
                ->join('tipo_comprobantes',function($join){
                    $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                        ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
                    })
                ->selectRaw("movimientos_caja.*, obra_social.descripcion as obra_social, obra_social_prestaciones.descripcion as obra_social_prestacion, tipo_comprobantes.descripcion as tipo_comprobantes_descripcion, tipo_comprobantes.abreviatura as tipo_comprobantes_abreviatura, tipo_comprobantes.abreviatura || ' ' || lpad(movimientos_caja.sucursal::character varying, 4, '0') || '-' || lpad(movimientos_caja.numero::character varying, 8, '0') || ' (' || case movimientos_caja.condicion when 1 then 'CONTADO' when 2 then 'CUENTA CORRIENTE' when 3 then 'CONTADO CON ENTREGA' else '' end || ')' AS comprobante")
                ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('movimientos_caja.id_pacientes_abonos', '=', $request->id_abono)
                ->where('movimientos_caja.id_pacientes_abonos_lineas', '!=', 0)
                ->get();    

        return [ 'movimientos' => $movimientos ];
    }

    public function get_pagos(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $pagos = PagosModel::join('movimientos_caja',function($join){
                $join->on('pagos.id_movimientos_caja','=','movimientos_caja.id')
                    ->on('pagos.id_empresa','=','movimientos_caja.id_empresa');
                })
            ->join('tipo_comprobantes',function($join){
                $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                        ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("pagos.cancela, movimientos_caja.*, tipo_comprobantes.descripcion as tipo_comprobantes_descripcion, tipo_comprobantes.abreviatura as tipo_comprobantes_abreviatura, tipo_comprobantes.abreviatura || ' ' || lpad(movimientos_caja.sucursal::character varying, 4, '0') || '-' || lpad(movimientos_caja.numero::character varying, 8, '0') AS comprobante")
            ->where('pagos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('pagos.id_movimientos_caja_pago', '=', $request->id)
            ->get();    

        return [ 'pagos' => $pagos ];
    }

    /////////////////
    // IMPRESIONES //
    /////////////////
    public function imprime_rc(Request $request, $id)
    {   
        $consulta = "select * from movimientos_caja_recibo_cobranza(".\Auth::user()->id_empresa."::integer, ".$id."::integer) as 
            (descripcion_empresa character varying(100), 
            domicilio_empresa character varying(100), 
            cuit_empresa character varying(11), 
            condicion_iva_empresa character varying(40), 
            localidad_empresa character varying(200), 
            nombre character varying(200),
            domicilio character varying(100), 
            localidad character varying(500), 
            telefono character varying(200), 
            dni_cuit character varying(11), 
            condicion_iva character varying(40),
            fecha date, 
            comprobante character varying(50), 
            movimiento1 character varying(100), 
            movimiento2 character varying(100), 
            movimiento3 character varying(100),
            movimiento4 character varying(100), 
            movimiento5 character varying(100), 
            movimiento6 character varying(100), 
            movimiento7 character varying(100),
            movimiento8 character varying(100), 
            movimiento9 character varying(100), 
            movimiento10 character varying(100), 
            movimiento11 character varying(100),
            movimiento12 character varying(100), 
            movimiento13 character varying(100), 
            movimiento14 character varying(100), 
            movimiento15 character varying(100),
            movimiento16 character varying(100), 
            movimiento17 character varying(100), 
            movimiento18 character varying(100), 
            movimiento19 character varying(100),
            movimiento20 character varying(100), 
            movimiento21 character varying(100), 
            movimiento22 character varying(100), 
            movimiento23 character varying(100),
            movimiento24 character varying(100), 
            movimiento25 character varying(100), 
            movimiento26 character varying(100), 
            movimiento27 character varying(100),
            movimiento28 character varying(100), 
            movimiento29 character varying(100), 
            movimiento30 character varying(100), 
            cheque1 character varying(100),
            cheque2 character varying(100), 
            cheque3 character varying(100), 
            cheque4 character varying(100), 
            cheque5 character varying(100), 
            cheque6 character varying(100),
            cheque7 character varying(100), 
            cheque8 character varying(100), 
            cheque9 character varying(100), 
            cheque10 character varying(100), 
            cheque11 character varying(100),
            cheque12 character varying(100), 
            cheque13 character varying(100), 
            cheque14 character varying(100), 
            cheque15 character varying(100), 
            cheque16 character varying(100),
            cheque17 character varying(100), 
            cheque18 character varying(100), 
            cheque19 character varying(100), 
            cheque20 character varying(100), 
            cheque21 character varying(100),
            cheque22 character varying(100), 
            cheque23 character varying(100), 
            cheque24 character varying(100), 
            cheque25 character varying(100), 
            cheque26 character varying(100),
            cheque27 character varying(100), 
            cheque28 character varying(100), 
            cheque29 character varying(100), 
            cheque30 character varying(100), 
            total numeric(15,2),
            pago_efectivo numeric(15,2), 
            pago_cheques numeric(15,2), 
            pago_bancos numeric(15,2), 
            pago_tarjetas numeric(15,2), 
            pago_otros numeric(15,2),
            tipo_forma_pago smallint)";
        $datos = DB::select($consulta);

        $pdf = \PDF::loadView('pdf.movimientos_caja_rc', ['consulta'=>$datos]);
        return $pdf->stream();
    }

    public function imprime_gral(Request $request, $id)
    {   
        $consulta = "select * from movimientos_caja_recibo_general(".\Auth::user()->id_empresa."::integer, ".$id."::integer) as 
            (descripcion_empresa character varying(100), 
            domicilio_empresa character varying(100), 
            cuit_empresa character varying(11),
            condicion_iva_empresa character varying(40), 
            localidad_empresa character varying(200), 
            id_cuenta integer, 
            nombre character varying(200),
            domicilio character varying(100), 
            localidad character varying(500), 
            telefono character varying(200), 
            dni_cuit character varying(11),
            condicion_iva character varying(40), 
            fecha date, 
            comprobante character varying(50), 
            condicion smallint,
            total numeric(15,2), 
            pago_efectivo numeric(15,2),
            pago_cheques numeric(15,2), 
            pago_bancos numeric(15,2), 
            pago_tarjetas numeric(15,2), 
            pago_otros numeric(15,2), 
            tipo_forma_pago smallint,
            observacion text)";
        $datos = DB::select($consulta);

        $pdf = \PDF::loadView('pdf.movimientos_caja_general', ['consulta'=>$datos]);
        return $pdf->stream();
    }

    private function if_null($valor) {
    	$this->$valor = (is_null($valor) || empty($valor) || strlen($valor) < 1 ? '' : $valor);

    	return $this->$valor;
    }
}