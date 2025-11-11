<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\CategoriasModels;
use sgt\Http\Requests\CategoriasRequest;

class CategoriasController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;
        $critbusqueda = $request->critbusqueda;

        if ($busqueda==''){
            $table = CategoriasModels::orderBy('id', 'desc')->paginate(7);    
        } else {
            $table = CategoriasModels::where($critbusqueda, 'like', '%'.$busqueda.'%')->orderBy('id', 'desc')->paginate(7);    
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

    public function select(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $select = CategoriasModels::where('condicion', '=', '1')
            ->select('id', 'nombre')
            ->orderBy('nombre', 'asc')->get();    

        return [ 'select' => $select ];
    }

    public function store(CategoriasRequest $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');
        $this->save(1, $request);
    }

    public function update(CategoriasRequest $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');
        $this->save(2, $request);
    }

    public function destroy($id)
    {
        //
    }

    public function desactivar(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $table = CategoriasModels::findOrFail($request->id);
        $table->condicion = 'false';
        $table->update();
    }

    public function activar(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $table = CategoriasModels::findOrFail($request->id);
        $table->condicion = 'true';
        $table->update();
    }

    private function save($accion, $request){
        if ($accion==1){
            // Insert
            $table = new CategoriasModels;
        } else {
            // Update
            $table = CategoriasModels::findOrFail($request->id);  
        }
        $table->nombre      = $request->nombre;
        $table->descripcion = $request->descripcion;
        $table->condicion   = 'true';

        $table->save();
    }
}
