<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\PaisesModel;

class PaisesController extends Controller
{
    public function select(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $select = PaisesModel::selectraw("*, CONCAT(descripcion, ' (', codigo_area, ')') as descripcion_codigo_area")
            ->orderBy('descripcion', 'asc')->get();    

        return [ 'select' => $select ];
    }
}
