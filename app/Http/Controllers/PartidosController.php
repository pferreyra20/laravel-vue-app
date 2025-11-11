<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\PartidosModel;

class PartidosController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = PartidosModel::join('provincias','partidos.id_provincia','=','provincias.id')
            ->select('partidos.id','partidos.id_provincia','provincias.descripcion as provincia_descricion','partidos.descripcion')
            ->orderBy('provincias.descripcion', 'asc', 'partidos.descripcion','asc')
            ->paginate(14);    
        } else {
            $table = PartidosModel::join('provincias','partidos.id_provincia','=','provincias.id')
            ->select('partidos.id','partidos.id_provincia','provincias.descripcion as provincia_descricion','partidos.descripcion')
            ->whereraw('UPPER(partidos.descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).')')
            ->orwhereraw('UPPER(provincias.descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).')')
            ->orderBy('provincias.descripcion', 'asc', 'partidos.descripcion','asc')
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
        
        PartidosModel::destroy($request->id);
    }

    public function select(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $select = PartidosModel::select('id', 'descripcion')
            ->where('partidos.id_provincia', '=', $request->id_provincia)
            ->orderBy('descripcion', 'asc')->get();    

        return [ 'select' => $select ];
    }

    private function save($accion, $request){
        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'descripcion'=>'required',
            'id_provincia' => 'required|not_in:0'
        ];

        $messages = [
            'descripcion.required'=>'La Descripcion del partido es obligatoria',
            'id_provincia.not_in' => 'Debe elegir la provincia'
        ];
        $this->validate($request, $rules, $messages);

        if ($accion==1){
            // Insert
            $table = new PartidosModel;
        } else {
            // Update
            $table = PartidosModel::findOrFail($request->id);  
        }
        $table->id_provincia   = $request->id_provincia;
        $table->descripcion   = $request->descripcion;
        
        $table->save();
    }
}
