<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Turnos_TipoModel;

class Turnos_TipoController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = Turnos_TipoModel::where('id_empresa', '=', \Auth::user()->id_empresa)
                ->orderBy('id', 'desc')
                ->paginate(14);    
        } else {
        	$table = Turnos_TipoModel::where('id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw('UPPER(descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).')')->orderBy('id', 'desc')
                ->paginate(14);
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
        Turnos_TipoModel::destroy($request->id);
    }

    public function select(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $select = Turnos_TipoModel::select('id', 'descripcion')
            ->where('id_empresa', '=', \Auth::user()->id_empresa)
        	->where('activo', '=', '1')
			->orderBy('descripcion', 'asc')->get();    

        return [ 'select' => $select ];
    }

    private function save($accion, $request){
        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'descripcion'=>'required|max:50',
            'minutos' => 'required|not_in:0'
        ];

        $messages = [
            'descripcion.required'=>'La Descripcion es obligatoria',
            'minutos.not_in' => 'Los minutos no pueden ser CERO'
        ];
        $this->validate($request, $rules, $messages);

        if ($accion==1){
            // Insert
            $table = new Turnos_TipoModel;
            $table->id_empresa = \Auth::user()->id_empresa;
        } else {
            // Update
            $table = Turnos_TipoModel::findOrFail($request->id);  
        }
        
        $table->descripcion = $request->descripcion;
        $table->minutos = $request->minutos;
        $table->activo = $request->activo;
        
        $table->save();
    }
}
