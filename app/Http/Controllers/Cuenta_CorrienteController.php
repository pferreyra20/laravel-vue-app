<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Movimientos_CajaModel;
use sgt\Models\VentasModel;
use Illuminate\Support\Facades\DB;

class Cuenta_CorrienteController extends Controller
{
    public function get_paciente(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        // MOVIMIENTO DE CAJA
        $movimientos_caja = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
            $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
            })
            ->selectraw("1::smallint as origen, movimientos_caja.id, movimientos_caja.fecha, tipo_comprobantes.imputacion_ctacte, CONCAT(tipo_comprobantes.abreviatura, ' ', lpad(movimientos_caja.sucursal::character varying, 4, '0'), '-', lpad(movimientos_caja.numero::character varying, 8, '0')) AS comprobante, movimientos_caja.prestaciones_turnos_abonos as prestaciones, movimientos_caja.total, movimientos_caja.saldo, 0::numeric(15,2) as cancela")
            ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('movimientos_caja.id_paciente', '=', $request->id_paciente) 
            ->where('movimientos_caja.saldo', '!=', 0);
        
        
        $ventas = VentasModel::join('tipo_comprobantes',function($join){
            $join->on('ventas.id_tipo_comprobante','=','tipo_comprobantes.id')
                ->on('ventas.id_empresa','=','tipo_comprobantes.id_empresa');
            })
            ->selectraw("2::smallint as origen, ventas.id, ventas.fecha, tipo_comprobantes.imputacion_ctacte, CONCAT(tipo_comprobantes.abreviatura, ' ', ventas.letra, ' ', lpad(ventas.sucursal::character varying, 4, '0'), '-', lpad(ventas.numero::character varying, 8, '0')) AS comprobante, ventas.prestaciones_turnos_abonos as prestaciones, ventas.total, ventas.saldo, 0::numeric(15,2) as cancela")
            ->where('ventas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('ventas.id_paciente', '=', $request->id_paciente) 
            ->where('ventas.saldo', '!=', 0);
        
        
        $cta_cte = ($movimientos_caja)->unionAll($ventas)
            ->orderBy('fecha', 'asc')
            ->get();    

        return [ 'cta_cte' => $cta_cte ];
    }

    public function get_medico(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $movimientos_caja = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
            $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
            })
            ->selectraw("1::smallint as origen, movimientos_caja.id, movimientos_caja.fecha, tipo_comprobantes.imputacion_ctacte, CONCAT(tipo_comprobantes.abreviatura, ' ', lpad(movimientos_caja.sucursal::character varying, 4, '0'), '-', lpad(movimientos_caja.numero::character varying, 8, '0')) AS comprobante, ''::text as prestaciones, movimientos_caja.total, movimientos_caja.saldo, 0::numeric(15,2) as cancela")
            ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('movimientos_caja.id_medico', '=', $request->id_medico) 
            ->where('movimientos_caja.saldo', '!=', 0);

        $ventas = VentasModel::join('tipo_comprobantes',function($join){
            $join->on('ventas.id_tipo_comprobante','=','tipo_comprobantes.id')
                ->on('ventas.id_empresa','=','tipo_comprobantes.id_empresa');
            })
            ->selectraw("2::smallint as origen, ventas.id, ventas.fecha, tipo_comprobantes.imputacion_ctacte, CONCAT(tipo_comprobantes.abreviatura, ' ', ventas.letra, ' ', lpad(ventas.sucursal::character varying, 4, '0'), '-', lpad(ventas.numero::character varying, 8, '0')) AS comprobante, ''::text as prestaciones, ventas.total, ventas.saldo, 0::numeric(15,2) as cancela")
            ->where('ventas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('ventas.id_medico', '=', $request->id_medico) 
            ->where('ventas.saldo', '!=', 0);

        $cta_cte = ($movimientos_caja)->unionAll($ventas)
            ->orderBy('fecha', 'asc')
            ->get();    

        return [ 'cta_cte' => $cta_cte ];
    }

    public function get_obra_social(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $movimientos_caja = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
            $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
            })
            ->selectraw("1::smallint as origen, movimientos_caja.id, movimientos_caja.fecha, tipo_comprobantes.imputacion_ctacte, CONCAT(tipo_comprobantes.abreviatura, ' ', lpad(movimientos_caja.sucursal::character varying, 4, '0'), '-', lpad(movimientos_caja.numero::character varying, 8, '0')) AS comprobante, ''::text as prestaciones, movimientos_caja.total, movimientos_caja.saldo, 0::numeric(15,2) as cancela")
            ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('movimientos_caja.id_obra_social', '=', $request->id_obra_social) 
            ->where('movimientos_caja.saldo', '!=', 0);

        $ventas = VentasModel::join('tipo_comprobantes',function($join){
            $join->on('ventas.id_tipo_comprobante','=','tipo_comprobantes.id')
                ->on('ventas.id_empresa','=','tipo_comprobantes.id_empresa');
            })
            ->selectraw("2::smallint as origen, ventas.id, ventas.fecha, tipo_comprobantes.imputacion_ctacte, CONCAT(tipo_comprobantes.abreviatura, ' ', ventas.letra, ' ', lpad(ventas.sucursal::character varying, 4, '0'), '-', lpad(ventas.numero::character varying, 8, '0')) AS comprobante, ''::text as prestaciones, ventas.total, ventas.saldo, 0::numeric(15,2) as cancela")
            ->where('ventas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('ventas.id_obra_social', '=', $request->id_obra_social) 
            ->where('ventas.saldo', '!=', 0);


        $cta_cte = ($movimientos_caja)->unionAll($ventas)
            ->orderBy('fecha', 'asc')
            ->get();    

        return [ 'cta_cte' => $cta_cte ];
    }
    
    public function get_saldo_paciente(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $saldo = DB::select("select * from ctacte_saldo_paciente(".\Auth::user()->id_empresa."::integer, ".$request->id_paciente."::integer, ".$request->tipo_abono."::smallint)");
        return [ 'cta_cte' => $saldo ];
    }

    public function saldo_pacientes_listado(Request $request, $desde_fecha, $hasta_fecha, $origen, $desde_dni, $hasta_dni, $id_medico, $id_obra_social, $forma, $tipo, $tipo_abono)
    { 
        if ($tipo==1)  {
            $consulta = "select * from ctacte_listado(".\Auth::user()->id_empresa."::integer, '".$desde_fecha."'::date, '".$hasta_fecha."'::date, ".$origen."::smallint, ".$desde_dni."::integer, ".$hasta_dni."::integer, ".$id_medico."::integer, ".$id_obra_social."::integer, ".$forma."::smallint, ".$tipo."::smallint, ".$tipo_abono."::smallint) as (numero character varying(11), apellido character varying(100), nombre character varying(100), saldo numeric, total numeric)";
            $cuenta_corriente_saldos = DB::select($consulta);
            $pdf = \PDF::loadView('pdf.cuenta_corriente_saldos', ['cuenta_corriente_saldos'=>$cuenta_corriente_saldos, 'hasta_fecha'=>$desde_fecha, 'origen'=>$origen]);
        } else {
            $consulta = "select * from ctacte_listado(".\Auth::user()->id_empresa."::integer, '".$desde_fecha."'::date, '".$hasta_fecha."'::date, ".$origen."::smallint, ".$desde_dni."::integer, ".$hasta_dni."::integer, ".$id_medico."::integer, ".$id_obra_social."::integer, ".$forma."::smallint, ".$tipo."::smallint, ".$tipo_abono."::smallint) as (numero character varying(11), apellido character varying(100), nombre character varying(100), id_movimiento integer, id_tipo_comprobante integer, turno_abono smallint,fecha date, comprobante character varying, total numeric, prestacion text, observacion text, saldo numeric)";
            $cuenta_corriente_estados = DB::select($consulta);
            $pdf = \PDF::loadView('pdf.cuenta_corriente_estados', ['cuenta_corriente_estados'=>$cuenta_corriente_estados, 'desde_fecha'=>$desde_fecha, 'hasta_fecha'=>$hasta_fecha, 'origen'=>$origen]);
        }

        if ($tipo==1) {
            return $pdf->stream();
        } else {
            return $pdf->setPaper('a4', 'landscape')->stream();
        }
        
    }
}
