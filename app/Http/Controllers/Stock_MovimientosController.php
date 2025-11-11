<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Stock_MovimientosModel;
use sgt\Models\Stock_Movimientos_LineasModel;
use Illuminate\Support\Facades\DB;

class Stock_MovimientosController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = Stock_MovimientosModel::selectraw("stock_movimientos.*, (case stock_movimientos.operacion when 1 then 'INGRESO' when 2 then 'EGRESO' else '' end) as operacion_descripcion")
                ->where('stock_movimientos.id_empresa', '=', \Auth::user()->id_empresa)
                ->orderBy('stock_movimientos.numero', 'desc')
                ->paginate(15);    
        } else {
            $table = Stock_MovimientosModel::selectraw("stock_movimientos.*, (case stock_movimientos.operacion when 1 then 'INGRESO' when 2 then 'EGRESO' else '' end) as operacion_descripcion")
                ->where('stock_movimientos.id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw("(CAST(stock_movimientos.numero as varchar) LIKE '".$busqueda."' OR CAST(stock_movimientos.fecha as varchar) LIKE '%".$busqueda."%' OR UPPER(stock_movimientos.observacion) LIKE UPPER('%".$filtro."%'))")
                ->orderBy('stock_movimientos.numero', 'desc')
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
        Stock_MovimientosModel::destroy($request->id);
    }

    public function numero(Request $request){
        if (!$request->ajax()) return redirect('/');

        $numero =  Stock_MovimientosModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->max('numero');

        return ['numero' => $numero];
    }

    public function select_lineas(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $lineas = Stock_Movimientos_LineasModel::Join('articulos',function($join){
            $join->on('stock_movimientos_lineas.id_articulo', '=', 'articulos.id')
                 ->on('stock_movimientos_lineas.id_empresa','=','articulos.id_empresa');
            })
            ->select('stock_movimientos_lineas.*', 'articulos.codigo', 'articulos.descripcion')
            ->where('stock_movimientos_lineas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('stock_movimientos_lineas.id_stock_movimiento', '=',$request->id)
            ->orderBy('stock_movimientos_lineas.id', 'asc')
            ->get();    

        return [ 'lineas' => $lineas ];
    }

    private function save($accion, $request){
        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'fecha' => 'required',
            'numero'=>'required|not_in:0',
            'operacion'=>'required|not_in:0'
        ];

        $messages = [
            'fecha.required'=>'La fecha es obligatorio',
            'numero.not_in' => 'El numero es obligatorio',
            'operacion.not_in' => 'La operacion no es valida'
        ];
        $this->validate($request, $rules, $messages);

        try{
            //Inicio transaccion
            DB::beginTransaction();

            if ($accion==1){
                // Insert
                $table = new Stock_MovimientosModel;
                $table->id_empresa = \Auth::user()->id_empresa;
                $table->id_user = \Auth::user()->id;
            } else {
                // Update
                $table = Stock_MovimientosModel::findOrFail($request->id);  
            }

            $table->fecha = $request->fecha;
            $table->numero = $request->numero;
            $table->operacion = $request->operacion;
            $table->observacion = $this->if_null($request->observacion);
            
            $table->save();

            $lineas = $request->lineas;
            if (count($lineas)<=0) {
                throw new Exception('Se debe ingresar Lineas!!!');
            }

            foreach ($lineas as $key => $value) {
                $detalles = new Stock_Movimientos_LineasModel;
                $detalles->id_empresa  = \Auth::user()->id_empresa;
                $detalles->id_stock_movimiento   = $table->id;
                $detalles->id_articulo = $value['id_articulo'];
                $detalles->cantidad    = $value['cantidad'];
                
                $detalles->save();
            }

            DB::commit();

            return ['id' => $table->id];
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    private function if_null($valor) {
    	$this->$valor = (is_null($valor) || empty($valor) || strlen($valor) < 1 ? '' : $valor);

    	return $this->$valor;
    }
}
