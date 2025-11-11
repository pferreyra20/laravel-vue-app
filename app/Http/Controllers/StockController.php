<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StockController extends Controller
{
    public function stock_listado(Request $request, $desde_fecha, $hasta_fecha, $id_rubro, $desde_codigo, $hasta_codigo, $tipo)
    { 
        if ($desde_codigo == 'S-A'){
            $desde_codigo = '';
        }

        if ($hasta_codigo == 'S-A'){
            $hasta_codigo = '';
        }
        if ($tipo==1)  {
            $consulta = "select * from stock_listado(".\Auth::user()->id_empresa."::integer, '".$desde_fecha."'::date, '".$hasta_fecha."'::date, ".$id_rubro."::integer, '".$desde_codigo."'::character varying, '".$hasta_codigo."'::character varying, 1::smallint) as (id_rubro integer, rubro character varying(200), id_articulo integer, codigo character varying(50), articulo character varying(200), costo numeric(15,2), stock numeric(15,2), valor numeric(15,2))";
            $stock_resumido = DB::select($consulta);
            $pdf = \PDF::loadView('pdf.stock_resumido', ['stock_resumido'=>$stock_resumido, 'hasta_fecha'=>$desde_fecha]);
        } else {
            $consulta = "select * from stock_listado(".\Auth::user()->id_empresa."::integer, '".$desde_fecha."'::date, '".$hasta_fecha."'::date, ".$id_rubro."::integer, '".$desde_codigo."'::character varying, '".$hasta_codigo."'::character varying, 2::smallint) as (id_rubro integer, rubro character varying(200), id_articulo integer, codigo character varying(50), articulo character varying(200), fecha date, comprobante character varying(50), paciente character varying(400), observacion text, cantidad numeric(15,2))";
            $stock_detallado = DB::select($consulta);
            $pdf = \PDF::loadView('pdf.stock_detallado', ['stock_detallado'=>$stock_detallado, 'desde_fecha'=>$desde_fecha, 'hasta_fecha'=>$hasta_fecha]);
        }
        return $pdf->stream();
    }
}
