<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Bancos_PropiosModel;

class Bancos_PropiosController extends Controller
{
	public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = Bancos_PropiosModel::join('bancos_sucursales',function($join){
                $join->on('bancos_propios.id_banco_sucursal','=','bancos_sucursales.id')
                     ->on('bancos_propios.id_empresa','=','bancos_sucursales.id_empresa');
                })
                ->join('bancos',function($join){
                    $join->on('bancos_sucursales.id_banco','=','bancos.id')
                         ->on('bancos_sucursales.id_empresa','=','bancos.id_empresa');
                })
            	->select('bancos_propios.*', 'bancos.id as id_banco', 'bancos.numero as numero_banco', 'bancos.descripcion as descripcion_banco', 'bancos_sucursales.numero as numero_banco_sucursal', 'bancos_sucursales.descripcion as descripcion_banco_sucursal')
                ->where('bancos_propios.id_empresa', '=', \Auth::user()->id_empresa)
            	->orderBy('bancos_propios.descripcion', 'asc')->paginate(14);    
        } else {
        	$table = Bancos_PropiosModel::join('bancos_sucursales',function($join){
                $join->on('bancos_propios.id_banco_sucursal','=','bancos_sucursales.id')
                     ->on('bancos_propios.id_empresa','=','bancos_sucursales.id_empresa');
                })
                ->join('bancos',function($join){
                    $join->on('bancos_sucursales.id_banco','=','bancos.id')
                         ->on('bancos_sucursales.id_empresa','=','bancos.id_empresa');
                })
            	->select('bancos_propios.*', 'bancos.id as id_banco', 'bancos.numero as numero_banco', 'bancos.descripcion as descripcion_banco', 'bancos_sucursales.numero as numero_banco_sucursal', 'bancos_sucursales.descripcion as descripcion_banco_sucursal')
                ->where('bancos_propios.id_empresa', '=', \Auth::user()->id_empresa)
            	->whereraw('(UPPER(bancos_propios.descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR UPPER(bancos.descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR UPPER(bancos_sucursales.descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR CAST(bancos.numero as varchar) LIKE '.chr(39).$busqueda.chr(39).' OR CAST(bancos_sucursales.numero as varchar) LIKE '.chr(39).$busqueda.chr(39).')')
        		->orderBy('bancos_propios.descripcion', 'asc')->paginate(14);    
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
        
        Bancos_PropiosModel::destroy($request->id);
    }

    private function save($accion, $request){
        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
        	'id_banco_sucursal'=>'required|not_in:0',
            'descripcion'=>'required|max:40',
            'numero'=>'required|max:40',
            'cbu'=>'required|max:22',
            'alias'=>'required|max:40'
        ];

        $messages = [
        	'id_banco_sucursal.required' => 'El banco es obligatorio',
            'descripcion.required'=>'La Descripcion es obligatoria',
            'numero.required'=>'El numero de cuenta es obligatoria',
            'cbu.required'=>'El CBU de cuenta es obligatoria',
            'alias.required'=>'El alias de cuenta es obligatoria'
        ];
        $this->validate($request, $rules, $messages);

        if ($accion==1){
            // Insert
            $table = new Bancos_PropiosModel;
            $table->id_empresa = \Auth::user()->id_empresa;
        } else {
            // Update
            $table = Bancos_PropiosModel::findOrFail($request->id);  
        }
        $table->id_banco_sucursal = $request->id_banco_sucursal;
        $table->descripcion = $request->descripcion;
        $table->numero = $request->numero;
        $table->cbu = $request->cbu;
        $table->alias = $request->alias;
        $table->activo = $request->activo;
        
        $table->save();
    }

    public function select(Request $request){
        if (!$request->ajax()) return redirect('/');

        $bancos_propios = Bancos_PropiosModel::select('id', 'descripcion')
            ->where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('activo', '=' , '1')
            ->orderBy('descripcion' , 'asc')
            ->get();

        return ['select' => $bancos_propios];
    }

    private function if_null($valor) {
        $this->$valor = (is_null($valor) || empty($valor) || strlen($valor) < 1 ? '' : $valor);

        return $this->$valor;
    }
}