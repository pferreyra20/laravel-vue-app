<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Tarjetas_Creditos_MovimientosModel;

class Tarjetas_Creditos_MovimientosController extends Controller
{
	public function index_consulta(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = Tarjetas_Creditos_MovimientosModel::join('tarjetas_creditos',function($join){
                $join->on('tarjetas_creditos_movimientos.id_tarjeta_credito','=','tarjetas_creditos.id')
                     ->on('tarjetas_creditos_movimientos.id_empresa','=','tarjetas_creditos.id_empresa');
                })
                ->join('tipo_comprobantes',function($join){
                $join->on('tarjetas_creditos_movimientos.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('tarjetas_creditos_movimientos.id_empresa','=','tipo_comprobantes.id_empresa');
                })
                ->select('tarjetas_creditos_movimientos.*', 'tarjetas_creditos.descripcion as tarjeta_descripcion', 'tipo_comprobantes.descripcion as tipo_comprobantes_descripcion')
                ->where('tarjetas_creditos_movimientos.id_empresa', '=', \Auth::user()->id_empresa)
                ->orderBy('tarjetas_creditos_movimientos.id', 'desc')
                ->paginate(15);    
        } else {
            $table = Tarjetas_Creditos_MovimientosModel::join('tarjetas_creditos',function($join){
                $join->on('tarjetas_creditos_movimientos.id_tarjeta_credito','=','tarjetas_creditos.id')
                     ->on('tarjetas_creditos_movimientos.id_empresa','=','tarjetas_creditos.id_empresa');
                })
                ->join('tipo_comprobantes',function($join){
                $join->on('tarjetas_creditos_movimientos.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('tarjetas_creditos_movimientos.id_empresa','=','tipo_comprobantes.id_empresa');
                })
                ->select('tarjetas_creditos_movimientos.*', 'tarjetas_creditos.descripcion as tarjeta_descripcion', 'tipo_comprobantes.descripcion as tipo_comprobantes_descripcion')
                ->where('tarjetas_creditos_movimientos.id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw('(UPPER(tipo_comprobantes.descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR UPPER(tarjetas_creditos.descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR CAST(tarjetas_creditos_movimientos.sucursal as varchar) LIKE '.chr(39).'%'.$busqueda.'%'.chr(39). ' OR CAST(tarjetas_creditos_movimientos.numero as varchar) LIKE '.chr(39).'%'.$busqueda.'%'.chr(39).' OR CAST(tarjetas_creditos_movimientos.cupon as varchar) LIKE '.chr(39).'%'.$busqueda.'%'.chr(39).' OR CAST(tarjetas_creditos_movimientos.lote as varchar) LIKE '.chr(39).'%'.$busqueda.'%'.chr(39).' OR CAST(tarjetas_creditos_movimientos.fecha as varchar) LIKE '.chr(39).'%'.$busqueda.'%'.chr(39).')')
                ->orderBy('tarjetas_creditos_movimientos.fecha', 'asc', 'tarjetas_creditos_movimientos.sucursal', 'asc', 'tarjetas_creditos_movimientos.numero', 'asc')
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
        
        Tarjetas_Creditos_MovimientosModel::destroy($request->id);
    }
    
    private function save($accion, $request){
        
    }

    public function consulta_movimientos_caja(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $movimiento = Tarjetas_Creditos_MovimientosModel::join('tarjetas_creditos',function($join){
            $join->on('tarjetas_creditos_movimientos.id_tarjeta_credito','=','tarjetas_creditos.id')
                ->on('tarjetas_creditos_movimientos.id_empresa','=','tarjetas_creditos.id_empresa');
            })
            ->select('tarjetas_creditos_movimientos.*', 'tarjetas_creditos.descripcion as tarjeta_descripcion')
            ->where('tarjetas_creditos_movimientos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tarjetas_creditos_movimientos.id_movimiento_caja', '=', $request->id)
            ->orderBy('tarjetas_creditos_movimientos.id', 'asc')->get();    

        return [ 'movimiento' => $movimiento ];
    }

    public function consulta_venta(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $movimiento = Tarjetas_Creditos_MovimientosModel::join('tarjetas_creditos',function($join){
            $join->on('tarjetas_creditos_movimientos.id_tarjeta_credito','=','tarjetas_creditos.id')
                ->on('tarjetas_creditos_movimientos.id_empresa','=','tarjetas_creditos.id_empresa');
            })
            ->select('tarjetas_creditos_movimientos.*', 'tarjetas_creditos.descripcion as tarjeta_descripcion')
            ->where('tarjetas_creditos_movimientos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('tarjetas_creditos_movimientos.id_ventas', '=', $request->id)
            ->orderBy('tarjetas_creditos_movimientos.id', 'asc')->get();    

        return [ 'movimiento' => $movimiento ];
    }
}
