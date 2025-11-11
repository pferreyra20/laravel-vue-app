<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\ProvinciasModel;

class ProvinciasController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = ProvinciasModel::orderBy('id', 'desc')
                    ->paginate(15);    
        } else {
            $table = ProvinciasModel::whereraw('UPPER(descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).')')
                    ->orderBy('descripcion', 'asc')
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

    public function select(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $select = ProvinciasModel::select('id', 'descripcion')
            ->orderBy('descripcion', 'asc')->get();    

        return [ 'select' => $select ];
    }

}
