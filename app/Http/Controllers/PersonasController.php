<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\PersonasModels;
use sgt\Http\Requests\PersonasRequest;

class PersonasController extends Controller
{
	public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;
        $critbusqueda = $request->critbusqueda;

        if ($busqueda==''){
            $table = PersonasModels::orderBy('id', 'desc')->paginate(7);    
        } else {
            $table = PersonasModels::where($critbusqueda, 'like', '%'.$busqueda.'%')->orderBy('id', 'desc')->paginate(7);    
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

    public function store(PersonasRequest $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');
        $this->save(1, $request);
    }

    public function update(PersonasRequest $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');
        $this->save(2, $request);
    }

    public function destroy(Request $request)
    {
        $table = PersonasModels::FindOrFail($request->id);
        $table->delete();
    }

    private function save($accion, $request){
        if ($accion==1){
            // Insert
            $table = new PersonasModels;
        } else {
            // Update
            $table = PersonasModels::findOrFail($request->id);  
        }
        $table->nombre         = $request->nombre;
        $table->tipo_documento = $request->tipo_documento;
        $table->num_documento  = $request->num_documento;
        $table->direccion      = $request->direccion;
        $table->telefono       = $request->telefono;
        $table->email          = $request->email;

        $table->save();
    }

    public function select(Request $request){
        if (!$request->ajax()) return redirect('/');

        $filtro = $request->filtro;
        $personas = PersonasModels::select('personas.id','personas.nombre','personas.num_documento')
            ->where('personas.nombre', 'like', '%'.$filtro.'%')
            ->orwhere('personas.num_documento', 'like', '%'.$filtro.'%')
            ->orderBy('personas.nombre', 'asc')->get();

        return ['personas' => $personas];
    }
}
