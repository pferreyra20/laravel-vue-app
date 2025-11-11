<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Movimientos_CajaModel;
use sgt\Models\VentasModel;
use sgt\User;
use sgt\Models\Parametros_GeneralesModel;
use Illuminate\Support\Facades\DB;
use PDF;

class CierraCajaController extends Controller
{
    public function __invoke(Request $request)
    {
        //////////////
        // INGRESOS //
        //////////////
        $ingresos_mc = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
                $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(total - entrega) as ingresos")
            ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 1)
            ->whereraw('(movimientos_caja.condicion=1 or movimientos_caja.condicion=3)')
            ->whereraw('movimientos_caja.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('movimientos_caja.id_user=(case when '.$request->id_user.'=0 then movimientos_caja.id_user else '.$request->id_user.' end)');

        $ingresos_v = ventasModel::join('tipo_comprobantes',function($join){
                $join->on('ventas.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('ventas.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(total - entrega) as ingresos")
            ->where('ventas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 1)
            ->whereraw('(ventas.condicion=1 or ventas.condicion=3)')
            ->whereraw('ventas.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('ventas.id_user=(case when '.$request->id_user.'=0 then ventas.id_user else '.$request->id_user.' end)');

        $ingresos = ($ingresos_mc)->unionAll($ingresos_v)->get();

        //  EFECTIVO
        $ingresos_efectivo_1_mc = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
                $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(efectivo) as ingresos_efectivo_1")
            ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 1)
            ->whereraw('(movimientos_caja.condicion=1 or movimientos_caja.condicion=3)')
            ->where('movimientos_caja.efectivo', '!=', 0)
            ->where('movimientos_caja.efectivo_efectivo', '=', 0)
            ->where('movimientos_caja.efectivo_tarjeta', '=', 0)
            ->where('movimientos_caja.efectivo_bancos', '=', 0)
            ->where('movimientos_caja.efectivo_cheques', '=', 0)
            ->where('movimientos_caja.efectivo_otros', '=', 0)
            ->whereraw('movimientos_caja.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('movimientos_caja.id_user=(case when '.$request->id_user.'=0 then movimientos_caja.id_user else '.$request->id_user.' end)');

        $ingresos_efectivo_1_v = VentasModel::join('tipo_comprobantes',function($join){
                $join->on('ventas.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('ventas.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(efectivo) as ingresos_efectivo_1")
            ->where('ventas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 1)
            ->whereraw('(ventas.condicion=1 or ventas.condicion=3)')
            ->where('ventas.efectivo', '!=', 0)
            ->where('ventas.efectivo_efectivo', '=', 0)
            ->where('ventas.efectivo_tarjeta', '=', 0)
            ->where('ventas.efectivo_bancos', '=', 0)
            ->where('ventas.efectivo_cheques', '=', 0)
            ->where('ventas.efectivo_otros', '=', 0)
            ->whereraw('ventas.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('ventas.id_user=(case when '.$request->id_user.'=0 then ventas.id_user else '.$request->id_user.' end)');

        $ingresos_efectivo_1 = ($ingresos_efectivo_1_mc)->unionAll($ingresos_efectivo_1_v)->get();

        $ingresos_efectivo_2_mc = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
                $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(efectivo_efectivo) as ingresos_efectivo_2")
            ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 1)
            ->whereraw('(movimientos_caja.condicion=1 or movimientos_caja.condicion=3)')
            ->where('movimientos_caja.efectivo_efectivo', '!=', 0)
            ->whereraw('movimientos_caja.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('movimientos_caja.id_user=(case when '.$request->id_user.'=0 then movimientos_caja.id_user else '.$request->id_user.' end)');

        $ingresos_efectivo_2_v = VentasModel::join('tipo_comprobantes',function($join){
                $join->on('ventas.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('ventas.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(efectivo_efectivo) as ingresos_efectivo_2")
            ->where('ventas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 1)
            ->whereraw('(ventas.condicion=1 or ventas.condicion=3)')
            ->where('ventas.efectivo_efectivo', '!=', 0)
            ->whereraw('ventas.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('ventas.id_user=(case when '.$request->id_user.'=0 then ventas.id_user else '.$request->id_user.' end)');
            
        $ingresos_efectivo_2 = ($ingresos_efectivo_2_mc)->unionAll($ingresos_efectivo_2_v)->get();

        // TARJETAS
        $ingresos_tarjetas_mc = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
                $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(tarjetas + efectivo_tarjeta) as ingresos_tarjetas")
            ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 1)
            ->whereraw('(movimientos_caja.condicion=1 or movimientos_caja.condicion=3)')
            ->whereraw('(movimientos_caja.tarjetas<>0 or movimientos_caja.efectivo_tarjeta<>0) and movimientos_caja.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('movimientos_caja.id_user=(case when '.$request->id_user.'=0 then movimientos_caja.id_user else '.$request->id_user.' end)');

        $ingresos_tarjetas_v = VentasModel::join('tipo_comprobantes',function($join){
                $join->on('ventas.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('ventas.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(tarjetas + efectivo_tarjeta) as ingresos_tarjetas")
            ->where('ventas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 1)
            ->whereraw('(ventas.condicion=1 or ventas.condicion=3)')
            ->whereraw('(ventas.tarjetas<>0 or ventas.efectivo_tarjeta<>0) and ventas.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('ventas.id_user=(case when '.$request->id_user.'=0 then ventas.id_user else '.$request->id_user.' end)');
            
        $ingresos_tarjetas = ($ingresos_tarjetas_mc)->unionAll($ingresos_tarjetas_v)->get();

        //  BANCOS PROPIOS
        $ingresos_bancos_mc = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
                $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(bancos + efectivo_bancos) as ingresos_bancos")
            ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 1)
            ->whereraw('(movimientos_caja.condicion=1 or movimientos_caja.condicion=3)')
            ->whereraw('(movimientos_caja.bancos<>0 or movimientos_caja.efectivo_bancos<>0) and movimientos_caja.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('movimientos_caja.id_user=(case when '.$request->id_user.'=0 then movimientos_caja.id_user else '.$request->id_user.' end)');

        $ingresos_bancos_v = VentasModel::join('tipo_comprobantes',function($join){
                $join->on('ventas.id_tipo_comprobante','=','tipo_comprobantes.id')
                    ->on('ventas.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(bancos + efectivo_bancos) as ingresos_bancos")
            ->where('ventas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 1)
            ->whereraw('(ventas.condicion=1 or ventas.condicion=3)')
            ->whereraw('(ventas.bancos<>0 or ventas.efectivo_bancos<>0) and ventas.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('ventas.id_user=(case when '.$request->id_user.'=0 then ventas.id_user else '.$request->id_user.' end)');

        $ingresos_bancos =($ingresos_bancos_mc)->unionAll($ingresos_bancos_v)->get();

        // CHEQUES
        $ingresos_cheques_mc = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
                $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(cheques + efectivo_cheques) as ingresos_cheques")
            ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 1)
            ->whereraw('(movimientos_caja.condicion=1 or movimientos_caja.condicion=3)')
            ->whereraw('(movimientos_caja.cheques<>0 or movimientos_caja.efectivo_cheques<>0) and movimientos_caja.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('movimientos_caja.id_user=(case when '.$request->id_user.'=0 then movimientos_caja.id_user else '.$request->id_user.' end)');

        $ingresos_cheques_v = VentasModel::join('tipo_comprobantes',function($join){
                $join->on('ventas.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('ventas.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(cheques + efectivo_cheques) as ingresos_cheques")
            ->where('ventas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 1)
            ->whereraw('(ventas.condicion=1 or ventas.condicion=3)')
            ->whereraw('(ventas.cheques<>0 or ventas.efectivo_cheques<>0) and ventas.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('ventas.id_user=(case when '.$request->id_user.'=0 then ventas.id_user else '.$request->id_user.' end)');

        $ingresos_cheques = ($ingresos_cheques_mc)->unionAll($ingresos_cheques_v)->get();

        // OTROS
        $ingresos_otros_mc = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
                $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(otros + efectivo_otros) as ingresos_otros")
            ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 1)
            ->whereraw('(movimientos_caja.condicion=1 or movimientos_caja.condicion=3)')
            ->whereraw('(movimientos_caja.otros<>0 or movimientos_caja.efectivo_otros<>0) and movimientos_caja.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('movimientos_caja.id_user=(case when '.$request->id_user.'=0 then movimientos_caja.id_user else '.$request->id_user.' end)');

        $ingresos_otros_v = VentasModel::join('tipo_comprobantes',function($join){
                $join->on('ventas.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('ventas.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(otros + efectivo_otros) as ingresos_otros")
            ->where('ventas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 1)
            ->whereraw('(ventas.condicion=1 or ventas.condicion=3)')
            ->whereraw('(ventas.otros<>0 or ventas.efectivo_otros<>0) and ventas.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('ventas.id_user=(case when '.$request->id_user.'=0 then ventas.id_user else '.$request->id_user.' end)');

        $ingresos_otros = ($ingresos_otros_mc)->unionAll($ingresos_otros_v)->get();
    

        /////////////
        // EGRESOS //
        /////////////
        $egresos_mc = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
                $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(total - entrega) as egresos")
            ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 2)
            ->whereraw('(movimientos_caja.condicion=1 or movimientos_caja.condicion=3)')
            ->whereraw('movimientos_caja.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('movimientos_caja.id_user=(case when '.$request->id_user.'=0 then movimientos_caja.id_user else '.$request->id_user.' end)');

        $egresos_v = VentasModel::join('tipo_comprobantes',function($join){
                $join->on('ventas.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('ventas.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(total - entrega) as egresos")
            ->where('ventas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 2)
            ->whereraw('(ventas.condicion=1 or ventas.condicion=3)')
            ->whereraw('ventas.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('ventas.id_user=(case when '.$request->id_user.'=0 then ventas.id_user else '.$request->id_user.' end)');

        $egresos = ($egresos_mc)->unionAll($egresos_v)->get();

        // EFECTIVO
        $egresos_efectivo_1_mc = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
                $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(efectivo) as egresos_efectivo_1")
            ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 2)
            ->whereraw('(movimientos_caja.condicion=1 or movimientos_caja.condicion=3)')
            ->where('movimientos_caja.efectivo', '!=', 0)
            ->where('movimientos_caja.efectivo_efectivo', '=', 0)
            ->where('movimientos_caja.efectivo_tarjeta', '=', 0)
            ->where('movimientos_caja.efectivo_bancos', '=', 0)
            ->where('movimientos_caja.efectivo_cheques', '=', 0)
            ->where('movimientos_caja.efectivo_otros', '=', 0)
            ->whereraw('movimientos_caja.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('movimientos_caja.id_user=(case when '.$request->id_user.'=0 then movimientos_caja.id_user else '.$request->id_user.' end)');

        $egresos_efectivo_1_v = VentasModel::join('tipo_comprobantes',function($join){
                $join->on('ventas.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('ventas.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(efectivo) as egresos_efectivo_1")
            ->where('ventas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 2)
            ->whereraw('(ventas.condicion=1 or ventas.condicion=3)')
            ->where('ventas.efectivo', '!=', 0)
            ->where('ventas.efectivo_efectivo', '=', 0)
            ->where('ventas.efectivo_tarjeta', '=', 0)
            ->where('ventas.efectivo_bancos', '=', 0)
            ->where('ventas.efectivo_cheques', '=', 0)
            ->where('ventas.efectivo_otros', '=', 0)
            ->whereraw('ventas.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('ventas.id_user=(case when '.$request->id_user.'=0 then ventas.id_user else '.$request->id_user.' end)');

        $egresos_efectivo_1 = ($egresos_efectivo_1_mc)->unionAll($egresos_efectivo_1_v)->get();

        $egresos_efectivo_2_mc = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
                $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(efectivo_efectivo) as egresos_efectivo_2")
            ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 2)
            ->whereraw('(movimientos_caja.condicion=1 or movimientos_caja.condicion=3)')
            ->where('movimientos_caja.efectivo_efectivo', '!=', 0)
            ->whereraw('movimientos_caja.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('movimientos_caja.id_user=(case when '.$request->id_user.'=0 then movimientos_caja.id_user else '.$request->id_user.' end)');

        $egresos_efectivo_2_v = VentasModel::join('tipo_comprobantes',function($join){
                $join->on('ventas.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('ventas.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(efectivo_efectivo) as egresos_efectivo_2")
            ->where('ventas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 2)
            ->whereraw('(ventas.condicion=1 or ventas.condicion=3)')
            ->where('ventas.efectivo_efectivo', '!=', 0)
            ->whereraw('ventas.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('ventas.id_user=(case when '.$request->id_user.'=0 then ventas.id_user else '.$request->id_user.' end)');

        $egresos_efectivo_2 = ($egresos_efectivo_2_mc)->unionAll($egresos_efectivo_2_v)->get();

        // TARJETA
        $egresos_tarjetas_mc = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
                $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(tarjetas + efectivo_tarjeta) as egresos_tarjetas")
            ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 2)
            ->whereraw('(movimientos_caja.condicion=1 or movimientos_caja.condicion=3)')
            ->whereraw('(movimientos_caja.tarjetas<>0 or movimientos_caja.efectivo_tarjeta<>0) and movimientos_caja.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('movimientos_caja.id_user=(case when '.$request->id_user.'=0 then movimientos_caja.id_user else '.$request->id_user.' end)');
        
        $egresos_tarjetas_v = VentasModel::join('tipo_comprobantes',function($join){
                $join->on('ventas.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('ventas.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(tarjetas + efectivo_tarjeta) as egresos_tarjetas")
            ->where('ventas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 2)
            ->whereraw('(ventas.condicion=1 or ventas.condicion=3)')
            ->whereraw('(ventas.tarjetas<>0 or ventas.efectivo_tarjeta<>0) and ventas.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('ventas.id_user=(case when '.$request->id_user.'=0 then ventas.id_user else '.$request->id_user.' end)');
            
        $egresos_tarjetas = ($egresos_tarjetas_mc)->unionAll($egresos_tarjetas_v)->get();

        // BANCOS
        $egresos_bancos_mc = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
                $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(bancos + efectivo_bancos) as egresos_bancos")
            ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 2)
            ->whereraw('(movimientos_caja.condicion=1 or movimientos_caja.condicion=3)')
            ->whereraw('(movimientos_caja.bancos<>0 or movimientos_caja.efectivo_bancos<>0) and movimientos_caja.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('movimientos_caja.id_user=(case when '.$request->id_user.'=0 then movimientos_caja.id_user else '.$request->id_user.' end)');

        $egresos_bancos_v = VentasModel::join('tipo_comprobantes',function($join){
                $join->on('ventas.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('ventas.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(bancos + efectivo_bancos) as egresos_bancos")
            ->where('ventas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 2)
            ->whereraw('(ventas.condicion=1 or ventas.condicion=3)')
            ->whereraw('(ventas.bancos<>0 or ventas.efectivo_bancos<>0) and ventas.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('ventas.id_user=(case when '.$request->id_user.'=0 then ventas.id_user else '.$request->id_user.' end)');

        $egresos_bancos = ($egresos_bancos_mc)->unionAll($egresos_bancos_v)->get();

        // CHEQUES
        $egresos_cheques_mc = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
                $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(cheques + efectivo_cheques) as egresos_cheques")
            ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 2)
            ->whereraw('(movimientos_caja.condicion=1 or movimientos_caja.condicion=3)')
            ->whereraw('(movimientos_caja.cheques<>0 or movimientos_caja.efectivo_cheques<>0) and movimientos_caja.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('movimientos_caja.id_user=(case when '.$request->id_user.'=0 then movimientos_caja.id_user else '.$request->id_user.' end)');

        $egresos_cheques_v = VentasModel::join('tipo_comprobantes',function($join){
                $join->on('ventas.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('ventas.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(cheques + efectivo_cheques) as egresos_cheques")
            ->where('ventas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 2)
            ->whereraw('(ventas.condicion=1 or ventas.condicion=3)')
            ->whereraw('(ventas.cheques<>0 or ventas.efectivo_cheques<>0) and ventas.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('ventas.id_user=(case when '.$request->id_user.'=0 then ventas.id_user else '.$request->id_user.' end)');
        
        $egresos_cheques = ($egresos_cheques_mc)->unionAll($egresos_cheques_v)->get();

        // OTROS
        $egresos_otros_mc = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
                $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(otros + efectivo_otros) as egresos_otros")
            ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 2)
            ->whereraw('(movimientos_caja.condicion=1 or movimientos_caja.condicion=3)')
            ->whereraw('(movimientos_caja.otros<>0 or movimientos_caja.efectivo_otros<>0) and movimientos_caja.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('movimientos_caja.id_user=(case when '.$request->id_user.'=0 then movimientos_caja.id_user else '.$request->id_user.' end)');

        $egresos_otros_v = VentasModel::join('tipo_comprobantes',function($join){
                $join->on('ventas.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('ventas.id_empresa','=','tipo_comprobantes.id_empresa');
                })
            ->selectRaw("sum(otros + efectivo_otros) as egresos_otros")
            ->where('ventas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tipo_comprobantes.imputacion_caja', '=', 2)
            ->whereraw('(ventas.condicion=1 or ventas.condicion=3)')
            ->whereraw('(ventas.otros<>0 or ventas.efectivo_otros<>0) and ventas.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('ventas.id_user=(case when '.$request->id_user.'=0 then ventas.id_user else '.$request->id_user.' end)');

        $egresos_otros = ($egresos_otros_mc)->unionAll($egresos_otros_v)->get();
        
        return ['ingresos'=>$ingresos, 'ingresos_efectivo_1'=>$ingresos_efectivo_1, 'ingresos_efectivo_2'=>$ingresos_efectivo_2, 'ingresos_tarjetas'=>$ingresos_tarjetas, 'ingresos_bancos'=>$ingresos_bancos, 'ingresos_cheques'=>$ingresos_cheques, 'ingresos_otros'=>$ingresos_otros, 'egresos'=>$egresos, 'egresos_efectivo_1'=>$egresos_efectivo_1, 'egresos_efectivo_2'=>$egresos_efectivo_2, 'egresos_tarjetas'=>$egresos_tarjetas, 'egresos_bancos'=>$egresos_bancos, 'egresos_cheques'=>$egresos_cheques, 'egresos_otros'=>$egresos_otros];
    }

    public function caja_listado(Request $request, $desde_fecha, $hasta_fecha, $id_user)
    {   
        $consulta = "select * from caja_listado(".\Auth::user()->id_empresa."::integer, ".chr(39).$desde_fecha.chr(39)."::date, ".chr(39).$hasta_fecha.chr(39)."::date, ".$id_user."::integer) as (ingresos numeric, ingresos_efectivo numeric, ingresos_tarjetas numeric, ingresos_bancos numeric, ingresos_cheques numeric, ingresos_otros numeric, egresos numeric, egresos_efectivo numeric, egresos_tarjetas numeric, egresos_bancos numeric, egresos_cheques numeric, egresos_otros numeric, fecha date, descripcion_tipo_comprobante character varying(100), imputacion_caja_tipo_comprobante smallint, comprobante character varying, total numeric, efectivo numeric, bancos numeric, cheques numeric, tarjetas numeric,otros numeric, paciente character varying, medico character varying, obra_social character varying, observacion text) where imputacion_caja_tipo_comprobante=1";
        $caja_listado_ingresos = DB::select($consulta);

        $consulta = "select * from caja_listado(".\Auth::user()->id_empresa."::integer, ".chr(39).$desde_fecha.chr(39)."::date, ".chr(39).$hasta_fecha.chr(39)."::date, ".$id_user."::integer) as (ingresos numeric, ingresos_efectivo numeric, ingresos_tarjetas numeric, ingresos_bancos numeric, ingresos_cheques numeric, ingresos_otros numeric, egresos numeric, egresos_efectivo numeric, egresos_tarjetas numeric, egresos_bancos numeric, egresos_cheques numeric, egresos_otros numeric, fecha date, descripcion_tipo_comprobante character varying(100), imputacion_caja_tipo_comprobante smallint, comprobante character varying, total numeric, efectivo numeric, bancos numeric, cheques numeric, tarjetas numeric,otros numeric, paciente character varying, medico character varying, obra_social character varying, observacion text) where imputacion_caja_tipo_comprobante=2";
        $caja_listado_egresos = DB::select($consulta);

        ini_set('max_execution_time', '300'); //300 seconds = 5 minutes
        set_time_limit(300);

        $pdf = \PDF::loadView('pdf.caja_listados', ['caja_listado_ingresos'=>$caja_listado_ingresos, 'caja_listado_egresos'=>$caja_listado_egresos, 'desde_fecha'=>$desde_fecha, 'hasta_fecha'=>$hasta_fecha]);

        //return $pdf->download($numVenta[0]->num_comprobante .'.pdf');
        return $pdf->setPaper('a4', 'landscape')->stream();
        //return $pdf->setPaper('a4', 'landscape')->download();

    }

    public function caja_listado_pacientes(Request $request, $desde_fecha, $hasta_fecha, $id_paciente, $tipo_abono)
    {   
        $consulta = "select * from pacientes_movimientos_caja(".\Auth::user()->id_empresa."::integer, '".$desde_fecha."'::date, '".$hasta_fecha."'::date, ".$id_paciente."::integer, ".$tipo_abono."::smallint) as (dni integer, apellido_nombre character varying(400), id_movimiento integer, id_tipo_comprobante integer, descripcion_tipo_comprobante character varying(100), turno_abono smallint, fecha date, comprobante character varying, condicion smallint, total numeric, entrega numeric, efectivo numeric, bancos numeric, cheques numeric, tarjetas numeric, otros numeric,observacion text)";
        $caja_listado_pacientes = DB::select($consulta);

        if (count($caja_listado_pacientes) > 0) {
            $paciente_nombre = $caja_listado_pacientes[0]->apellido_nombre . ' ('.$caja_listado_pacientes[0]->dni . ')';
        } else {
            $paciente_nombre = '';
        }

        ini_set('max_execution_time', '300'); //300 seconds = 5 minutes
        set_time_limit(300);

        $pdf = \PDF::loadView('pdf.caja_listados_pacientes', ['caja_listado_paciente'=>$caja_listado_pacientes, 'paciente'=>$paciente_nombre, 'desde_fecha'=>$desde_fecha, 'hasta_fecha'=>$hasta_fecha]);

        //return $pdf->download($numVenta[0]->num_comprobante .'.pdf');
        return $pdf->setPaper('a4', 'landscape')->stream();
        //return $pdf->setPaper('a4', 'landscape')->download();

    }

    public function cierre_caja(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        if ($request->tipo_cierre_caja == 1) {
            $table = Parametros_GeneralesModel::findOrFail(\Auth::user()->id_empresa);  
        } else {
            $table = User::findOrFail($request->id_user);  
        }
        
        $table->fecha_cierre_caja = $request->fecha;
        $table->save();
    }

    protected function if_null($valor) {
        $this->$valor = (is_null($valor) || empty($valor) || strlen($valor) < 1 ? '' : $valor);

        return $this->$valor;
    }

}