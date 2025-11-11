<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Bancos_SucursalesModel;

class Bancos_SucursalesController extends Controller
{
	public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = Bancos_SucursalesModel::join('bancos',function($join){
                $join->on('bancos_sucursales.id_banco','=','bancos.id')
                     ->on('bancos_sucursales.id_empresa','=','bancos.id_empresa');
                })
            	->select('bancos_sucursales.*', 'bancos.numero as numero_banco', 'bancos.descripcion as descripcion_banco')
                ->where('bancos_sucursales.id_empresa', '=', \Auth::user()->id_empresa)
            	->orderBy('bancos_sucursales.descripcion', 'asc')->paginate(14);    
        } else {
        	$table = Bancos_SucursalesModel::join('bancos',function($join){
                $join->on('bancos_sucursales.id_banco','=','bancos.id')
                     ->on('bancos_sucursales.id_empresa','=','bancos.id_empresa');
                })
        		->select('bancos_sucursales.*', 'bancos.numero as numero_banco', 'bancos.descripcion as descripcion_banco')
                ->where('bancos_sucursales.id_empresa', '=', \Auth::user()->id_empresa)
        		->whereraw('(UPPER(bancos.descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR UPPER(bancos_sucursales.descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR CAST(bancos.numero as varchar) LIKE '.chr(39).$busqueda.chr(39).' OR CAST(bancos_sucursales.numero as varchar) LIKE '.chr(39).$busqueda.chr(39).')')
        		->orderBy('bancos_sucursales.descripcion', 'asc')->paginate(14);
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
        
        Bancos_SucursalesModel::destroy($request->id);
    }

    private function save($accion, $request){
        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
        	'id_banco'=>'required|not_in:0',
            'descripcion'=>'required|max:40',
            'numero'=>'required|not_in:0'
        ];

        $messages = [
        	'id_banco.required' => 'El banco es obligatorio',
            'descripcion.required'=>'La Descripcion es obligatoria',
            'numero.required' => 'El numero es obligatorio'
        ];
        $this->validate($request, $rules, $messages);

        if ($accion==1){
            // Insert
            $table = new Bancos_SucursalesModel;
            $table->id_empresa = \Auth::user()->id_empresa;
        } else {
            // Update
            $table = Bancos_SucursalesModel::findOrFail($request->id);  
        }
        $table->id_banco = $request->id_banco;
        $table->numero = $request->numero;
        $table->descripcion = $request->descripcion;
        $table->activo = $request->activo;
        
        $table->save();
    }

    public function select(Request $request){
        if (!$request->ajax()) return redirect('/');

        $filtro = $request->filtro;
        $sucursales = Bancos_SucursalesModel::selectraw("id, numero, descripcion, CONCAT(descripcion, ' (', numero, ')')  as sucursal")
            ->where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('activo', '=', 1)
            ->where('id_banco', '=', $request->id_banco)
            ->whereraw('(UPPER(descripcion) LIKE UPPER('.chr(39).'%'.$filtro.'%'.chr(39).') OR CAST(numero as varchar) LIKE '.chr(39).$filtro.chr(39).')')
            ->orderBy('descripcion', 'asc', 'numero', 'asc')->get();

        return ['sucursales' => $sucursales];
    }

    private function if_null($valor) {
        $this->$valor = (is_null($valor) || empty($valor) || strlen($valor) < 1 ? '' : $valor);

        return $this->$valor;
    }
}
