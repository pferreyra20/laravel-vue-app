<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Cheques_TercerosModel;
use Illuminate\Support\Facades\DB;

class Cheques_TercerosController extends Controller
{
    public function index_consulta(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = Cheques_TercerosModel::join('bancos_sucursales',function($join){
                $join->on('cheques_terceros.id_banco_sucursal','=','bancos_sucursales.id')
                    ->on('cheques_terceros.id_empresa','=','bancos_sucursales.id_empresa');
                })
                ->join('bancos',function($join){
                    $join->on('bancos_sucursales.id_banco','=','bancos.id')
                        ->on('bancos_sucursales.id_empresa','=','bancos.id_empresa');
                    })
                ->select('cheques_terceros.*', 'bancos_sucursales.id_banco', 'bancos.numero as banco_numero', 'bancos.descripcion as banco_descripcion', 'bancos_sucursales.numero as banco_sucursal_numero', 'bancos_sucursales.descripcion as banco_sucursal_descripcion')
                ->where('cheques_terceros.id_empresa', '=', \Auth::user()->id_empresa)
                ->orderBy('cheques_terceros.id', 'desc')
                ->paginate(15);    
        } else {
            $table = Cheques_TercerosModel::join('bancos_sucursales',function($join){
                $join->on('cheques_terceros.id_banco_sucursal','=','bancos_sucursales.id')
                    ->on('cheques_terceros.id_empresa','=','bancos_sucursales.id_empresa');
                })
                ->join('bancos',function($join){
                    $join->on('bancos_sucursales.id_banco','=','bancos.id')
                        ->on('bancos_sucursales.id_empresa','=','bancos.id_empresa');
                    })
                ->select('cheques_terceros.*', 'bancos_sucursales.id_banco', 'bancos.numero as banco_numero', 'bancos.descripcion as banco_descripcion', 'bancos_sucursales.numero as banco_sucursal_numero', 'bancos_sucursales.descripcion as banco_sucursal_descripcion')
                ->where('cheques_terceros.id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw('(UPPER(cheques_terceros.numero) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR UPPER(cheques_terceros.numero_cuenta) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR UPPER(cheques_terceros.titular) LIKE '.chr(39).'%'.$busqueda.'%'.chr(39).' OR UPPER(cheques_terceros.cuit_titular) LIKE '.chr(39).'%'.$busqueda.'%'.chr(39).' OR CAST(bancos.numero as varchar) LIKE '.chr(39).'%'.$busqueda.'%'.chr(39).' OR UPPER(bancos.descripcion) LIKE '.chr(39).'%'.$busqueda.'%'.chr(39).' OR CAST(bancos_sucursales.numero as varchar) LIKE '.chr(39).'%'.$busqueda.'%'.chr(39).' OR UPPER(bancos_sucursales.descripcion) LIKE '.chr(39).'%'.$busqueda.'%'.chr(39).' OR CAST(cheques_terceros.fecha as varchar) LIKE '.chr(39).'%'.$busqueda.'%'.chr(39).' OR CAST(cheques_terceros.fecha_caja as varchar) LIKE '.chr(39).'%'.$busqueda.'%'.chr(39).' OR CAST(cheques_terceros.fecha_cobro as varchar) LIKE '.chr(39).'%'.$busqueda.'%'.chr(39).')')
                ->orderBy('cheques_terceros.fecha', 'asc', 'cheques_terceros.numero', 'asc')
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
        //if (!$request->ajax()) return redirect('/');
        //$this->save(1, $request);
    }

    public function update(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        //if (!$request->ajax()) return redirect('/');
        //$this->save(2, $request);
    }

    public function destroy(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        //if (!$request->ajax()) return redirect('/');
        //Tarjetas_Creditos_MovimientosModel::destroy($request->id);
    }
    
    private function save($accion, $request){
        
    }

    public function get_cartera(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $movimiento = Cheques_TercerosModel::join('bancos_sucursales',function($join){
            $join->on('cheques_terceros.id_banco_sucursal','=','bancos_sucursales.id')
                ->on('cheques_terceros.id_empresa','=','bancos_sucursales.id_empresa');
            })
            ->join('bancos',function($join){
                $join->on('bancos_sucursales.id_banco','=','bancos.id')
                    ->on('bancos_sucursales.id_empresa','=','bancos.id_empresa');
                })
            ->select(DB::raw("cheques_terceros.*, bancos_sucursales.id_banco, bancos.numero as banco_numero, bancos.descripcion as banco_descripcion, bancos_sucursales.numero as banco_sucursal_numero, bancos_sucursales.descripcion as banco_sucursal_descripcion, 0 as seleccionado"))
            ->where('cheques_terceros.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('cheques_terceros.baja_id_ventas', '=', 0)
            ->where('cheques_terceros.baja_id_compras', '=', 0)
            ->where('cheques_terceros.baja_id_movimientos_caja', '=', 0)
            ->where('cheques_terceros.baja_id_bancos_propios_movimientos', '=', 0)
            ->where('cheques_terceros.baja_id_tarjetas_creditos_movimientos', '=', 0)
            ->orderBy('cheques_terceros.id', 'asc')
            ->get();    

        return [ 'movimiento' => $movimiento ];
    }

    public function consulta_movimientos_caja(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $movimiento = Cheques_TercerosModel::join('bancos_sucursales',function($join){
            $join->on('cheques_terceros.id_banco_sucursal','=','bancos_sucursales.id')
                ->on('cheques_terceros.id_empresa','=','bancos_sucursales.id_empresa');
            })
            ->join('bancos',function($join){
                $join->on('bancos_sucursales.id_banco','=','bancos.id')
                    ->on('bancos_sucursales.id_empresa','=','bancos.id_empresa');
                })
            ->select('cheques_terceros.*', 'bancos_sucursales.id_banco', 'bancos.numero as banco_numero', 'bancos.descripcion as banco_descripcion', 'bancos_sucursales.numero as banco_sucursal_numero', 'bancos_sucursales.descripcion as banco_sucursal_descripcion')
            ->where('cheques_terceros.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('cheques_terceros.ingreso_id_movimientos_caja', '=', $request->id)
            ->orwhere('cheques_terceros.baja_id_movimientos_caja', '=', $request->id)
            ->orderBy('cheques_terceros.id', 'asc')
            ->get();    

        return [ 'movimiento' => $movimiento ];
    }

    public function consulta_venta(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $movimiento = Cheques_TercerosModel::join('bancos_sucursales',function($join){
            $join->on('cheques_terceros.id_banco_sucursal','=','bancos_sucursales.id')
                ->on('cheques_terceros.id_empresa','=','bancos_sucursales.id_empresa');
            })
            ->join('bancos',function($join){
                $join->on('bancos_sucursales.id_banco','=','bancos.id')
                    ->on('bancos_sucursales.id_empresa','=','bancos.id_empresa');
                })
            ->select('cheques_terceros.*', 'bancos_sucursales.id_banco', 'bancos.numero as banco_numero', 'bancos.descripcion as banco_descripcion', 'bancos_sucursales.numero as banco_sucursal_numero', 'bancos_sucursales.descripcion as banco_sucursal_descripcion')
            ->where('cheques_terceros.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('cheques_terceros.ingreso_id_ventas', '=', $request->id)
            ->orwhere('cheques_terceros.baja_id_ventas', '=', $request->id)
            ->orderBy('cheques_terceros.id', 'asc')
            ->get();    

        return [ 'movimiento' => $movimiento ];
    }
}
