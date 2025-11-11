<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\users_logModel;
use Illuminate\Support\Facades\DB;

class Users_LogController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        if ($request->busqueda3==0){
            $table = users_logModel::join('users',function($join){
                    $join->on('users_log.id_user','=','users.id')
                         ->on('users_log.id_empresa','=','users.id_empresa');
                })
                ->where('users_log.id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw("cast(users_log.created_at as date) between '".$request->busqueda1."' and '".$request->busqueda2."' ")
                ->selectraw("users_log.*, users.nombre, users.usuario, cast(users_log.created_at as varchar) as conexion")
                ->orderBy('users_log.id', 'desc')
                ->paginate(14);    
        } else {
            $table = users_logModel::join('users',function($join){
                    $join->on('users_log.id_user','=','users.id')
                        ->on('users_log.id_empresa','=','users.id_empresa');
                })
                ->where('users_log.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('users_log.id_user', '=', $request->busqueda3)
                ->whereraw("cast(users_log.created_at as date) between '".$request->busqueda1."' and '".$request->busqueda2."' ")
                ->selectraw("users_log.*, users.nombre, users.usuario, cast(users_log.created_at as varchar) as conexion")
                ->orderBy('users_log.id', 'desc')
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
}
