<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GeneralController extends Controller
{
    public function day_next(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');
        $day = DB::select("select '".$request->fecha."'::date + 1 as day");

        return ['day' =>$day];
    }

    public function day_previus(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');
        $day = DB::select("select '".$request->fecha."'::date - 1 as day");

        return ['day' =>$day];
    }
}
