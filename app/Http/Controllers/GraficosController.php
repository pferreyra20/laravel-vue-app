<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GraficosController extends Controller
{
    public function __invoke(Request $request)
    {
    	// Obtengo el Año actual
    	$anio=date('Y');

    	//hace la consulta en la BD
    	$ingresos=DB::table('ingresos as i')
        ->select(DB::raw('extract(month from fecha_hora) as mes'),
        DB::raw('extract(year from fecha_hora) as anio'),
        DB::raw('SUM(i.total) as total'))
        ->whereYear('i.fecha_hora',$anio)
        ->groupBy(DB::raw('extract(month from fecha_hora)'),DB::raw('extract(year from fecha_hora)'))
        ->get();

        $ventas=DB::table('ventas as v')
        ->select(DB::raw('extract(month from fecha_hora) as mes'),
        DB::raw('extract(year from fecha_hora) as anio'),
        DB::raw('SUM(v.total) as total'))
        ->whereYear('v.fecha_hora',$anio)
        ->groupBy(DB::raw('extract(month from fecha_hora)'),DB::raw('extract(year from fecha_hora)'))
        ->get();

    	return ['ingresos'=>$ingresos, 'ventas'=>$ventas, 'anio'=>$anio];
    }
}
