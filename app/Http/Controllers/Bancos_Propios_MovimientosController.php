<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Bancos_Propios_MovimientosModel;

class Bancos_Propios_MovimientosController extends Controller
{
	public function index_consulta(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = Bancos_Propios_MovimientosModel::join('bancos_propios',function($join){
                $join->on('bancos_propios_movimientos.id_banco_propio','=','bancos_propios.id')
                     ->on('bancos_propios_movimientos.id_empresa','=','bancos_propios.id_empresa');
                })
                ->join('tipo_comprobantes',function($join){
                	$join->on('bancos_propios_movimientos.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('bancos_propios_movimientos.id_empresa','=','tipo_comprobantes.id_empresa');
                	})
                ->select('bancos_propios_movimientos.*', 'bancos_propios.descripcion as bancos_propios_descripcion', 'tipo_comprobantes.descripcion as tipo_comprobante_descripcion')
                ->where('bancos_propios_movimientos.id_empresa', '=', \Auth::user()->id_empresa)
                ->orderBy('bancos_propios_movimientos.id', 'desc')
                ->paginate(15);    
        } else {
            $table = Bancos_Propios_MovimientosModel::join('bancos_propios',function($join){
                $join->on('bancos_propios_movimientos.id_banco_propio','=','bancos_propios.id')
                     ->on('bancos_propios_movimientos.id_empresa','=','bancos_propios.id_empresa');
                })
                ->join('tipo_comprobantes',function($join){
                	$join->on('bancos_propios_movimientos.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('bancos_propios_movimientos.id_empresa','=','tipo_comprobantes.id_empresa');
                	})
                ->select('bancos_propios_movimientos.*', 'bancos_propios.descripcion as bancos_propios_descripcion', 'tipo_comprobantes.descripcion as tipo_comprobante_descripcion')
                ->where('bancos_propios_movimientos.id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw('(UPPER(tipo_comprobantes.descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR UPPER(bancos_propios.descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR CAST(bancos_propios_movimientos.sucursal as varchar) LIKE '.chr(39).'%'.$busqueda.'%'.chr(39).' OR CAST(bancos_propios_movimientos.numero as varchar) LIKE '.chr(39).'%'.$busqueda.'%'.chr(39).' OR CAST(bancos_propios_movimientos.fecha as varchar) LIKE '.chr(39).'%'.$busqueda.'%'.chr(39).')')
                ->orderBy('bancos_propios_movimientos.fecha', 'asc', 'bancos_propios_movimientos.sucursal', 'asc',  'bancos_propios_movimientos.numero', 'asc')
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
        $movimiento = Bancos_Propios_MovimientosModel::join('bancos_propios',function($join){
                $join->on('bancos_propios_movimientos.id_banco_propio','=','bancos_propios.id')
                     ->on('bancos_propios_movimientos.id_empresa','=','bancos_propios.id_empresa');
                })
                ->join('tipo_comprobantes',function($join){
                	$join->on('bancos_propios_movimientos.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('bancos_propios_movimientos.id_empresa','=','tipo_comprobantes.id_empresa');
                	})
            ->select('bancos_propios_movimientos.*', 'bancos_propios.descripcion as banco_propio_descripcion', 'tipo_comprobantes.descripcion as tipo_comprobante_descripcion')
            ->where('bancos_propios_movimientos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('bancos_propios_movimientos.id_movimiento_caja', '=', $request->id)
            ->orderBy('bancos_propios_movimientos.id', 'asc')->get();    

        return [ 'movimiento' => $movimiento ];
    }

    public function consulta_venta(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $movimiento = Bancos_Propios_MovimientosModel::join('bancos_propios',function($join){
                $join->on('bancos_propios_movimientos.id_banco_propio','=','bancos_propios.id')
                     ->on('bancos_propios_movimientos.id_empresa','=','bancos_propios.id_empresa');
                })
                ->join('tipo_comprobantes',function($join){
                	$join->on('bancos_propios_movimientos.id_tipo_comprobante','=','tipo_comprobantes.id')
                     ->on('bancos_propios_movimientos.id_empresa','=','tipo_comprobantes.id_empresa');
                	})
            ->select('bancos_propios_movimientos.*', 'bancos_propios.descripcion as banco_propio_descripcion', 'tipo_comprobantes.descripcion as tipo_comprobante_descripcion')
            ->where('bancos_propios_movimientos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('bancos_propios_movimientos.id_ventas', '=', $request->id)
            ->orderBy('bancos_propios_movimientos.id', 'asc')->get();    

        return [ 'movimiento' => $movimiento ];
    }
}
