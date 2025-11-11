<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\IngresosModels;
use sgt\Models\Ingresos_DetalleModels;
use sgt\User;
use sgt\Http\Requests\IngresosRequest;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use sgt\Notifications\NotifyAdmin;

class IngresosController extends Controller
{
		public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;
        $critbusqueda = $request->critbusqueda;

        if ($busqueda==''){
            $table = IngresosModels::join('personas','ingresos.idproveedor','=','personas.id')
            	->join('users','ingresos.idusuario','=','users.id')
            	->select('ingresos.id', 'ingresos.tipo_comprobante', 'ingresos.serie_comprobante', 'ingresos.num_comprobante', 'ingresos.fecha_hora', 'ingresos.impuesto', 'ingresos.total', 'ingresos.estado', 'personas.nombre', 'users.usuario')
            	->orderBy('ingresos.id', 'desc')
            	->paginate(7);    
        } else {
            $table = IngresosModels::join('personas','ingresos.id','=','personas.id')
            	->join('users','ingresos.idusuario','=','users.id')
            	->select('ingresos.id', 'ingresos.tipo_comprobante', 'ingresos.serie_comprobante', 'ingresos.num_comprobante', 'ingresos.fecha_hora', 'ingresos.impuesto', 'ingresos.total', 'ingresos.estado', 'personas.nombre', 'users.usuario')
            	->where('ingresos.'.$critbusqueda, 'like', '%'.$busqueda.'%')
            	->orderBy('ingresos.id', 'desc')
            	->paginate(7);    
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

    public function store(IngresosRequest $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        try{
        	//Inicio transaccion
        	DB::beginTransaction();

        	$mytime = Carbon::now('America/Argentina/Buenos_Aires');

            $ingresos = new IngresosModels;

        	$ingresos->idproveedor       = $request->idproveedor;
        	$ingresos->idusuario         = \Auth::user()->id;
        	$ingresos->tipo_comprobante  = $request->tipo_comprobante;
        	$ingresos->serie_comprobante = $request->serie_comprobante;
        	$ingresos->num_comprobante   = $request->num_comprobante;
        	$ingresos->fecha_hora        = $mytime->toDateString();
        	$ingresos->impuesto          = $request->impuesto;
        	$ingresos->total             = $request->total;
        	$ingresos->estado            = 'Registrado';
        	$ingresos->save();

        	// Guardo los detalles
        	$lineas = $request->detalles; //Array de las lineas
        	foreach ($lineas as $key => $value) {
           		$detalles = new Ingresos_DetalleModels;

        		$detalles->idingreso  = $ingresos->id;
        		$detalles->idarticulo = $value['idarticulo'];
        		$detalles->cantidad   = $value['cantidad'];
        		$detalles->precio     = $value['precio'];
        		$detalles->save();        
        	}

            // Notificaciones
            $fechaActual = date('Y-m-d');
            $numVentas = DB::table('ventas')->whereDate('created_at',$fechaActual)->count();
            $numIngresos = DB::table('ingresos')->whereDate('created_at',$fechaActual)->count();
            $arregloDatos = [
                'ventas' => [
                        'numero' => $numVentas,
                        'msj' => 'Ventas'
                    ],
                'ingresos' => [
                        'numero' => $numIngresos,
                        'msj' => 'Ingresos'
                    ]
            ];
            
            $allUsers = User::all();

            foreach ($allUsers as $notificar) {
                User::findOrFail($notificar->id)->notify(new NotifyAdmin($arregloDatos));
            }

        	DB::commit();
        } catch (Exception $e){
        	DB::rollBack();
        }

    }
    public function anular(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $table = IngresosModels::findOrFail($request->id);
        $table->estado = 'Anulado';
        $table->update();
    }

    public function consultarIngreso(Request $request){
    	// Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $id = $request->id;
        $ingreso = IngresosModels::join('personas','ingresos.idproveedor','=','personas.id')
            ->join('users','ingresos.idusuario','=','users.id')
            ->select('ingresos.id', 'ingresos.tipo_comprobante', 'ingresos.serie_comprobante', 'ingresos.num_comprobante', 'ingresos.fecha_hora', 'ingresos.impuesto', 'ingresos.total', 'ingresos.estado', 'personas.nombre', 'users.usuario')
            ->where('ingresos.id','=',$id)
            ->take(1)
            ->get();
        return ['ingreso' => $ingreso];
    }

    public function consultarDetalles(Request $request){
    	// Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $id = $request->id;
        $detalles = Ingresos_DetalleModels::join('articulos','ingresos_detalle.idarticulo','=','articulos.id')
            ->select('ingresos_detalle.cantidad', 'ingresos_detalle.precio', 'articulos.nombre as articulo')
            ->where('ingresos_detalle.idingreso','=',$id)
            ->orderBy('ingresos_detalle.id', 'desc')
            ->get();
        return ['detalles' => $detalles];
    }
}
