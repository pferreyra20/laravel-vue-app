<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Users_Log_AccionesModel;
use Illuminate\Support\Facades\DB;

class Users_Log_AccionesController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        if ($request->busqueda3 == 0 && $request->busqueda4 == ''){
            $table = Users_Log_AccionesModel::join('users',function($join){
                    $join->on('users_log_acciones.id_user','=','users.id')
                         ->on('users_log_acciones.id_empresa','=','users.id_empresa');
                })
                ->where('users_log_acciones.id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw("cast(users_log_acciones.created_at as date) between '".$request->busqueda1."' and '".$request->busqueda2."' ")
                ->selectraw("users_log_acciones.*, users.nombre, users.usuario, cast(users_log_acciones.created_at as varchar) as fecha_hora, (case users_log_acciones.tabla when 'pacientes' then 'PACIENTES' when 'pacientes_abonos' then 'ABONOS' when 'obra_social_prestaciones' then 'PRESTACIONES' when 'turnos_lineas' then 'TURNOS' when 'movimientos_caja' then 'MOVIMIENTO DE CAJA' else users_log_acciones.tabla end) as tabla_desc")
                ->orderBy('users_log_acciones.id', 'desc')
                ->paginate(14);    
        } else {
            if ($request->busqueda3 != 0 && $request->busqueda4 == '') {
                $table = Users_Log_AccionesModel::join('users',function($join){
                    $join->on('users_log_acciones.id_user','=','users.id')
                         ->on('users_log_acciones.id_empresa','=','users.id_empresa');
                })
                ->where('users_log_acciones.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('users_log_acciones.id_user', '=', $request->busqueda3)
                ->whereraw("cast(users_log_acciones.created_at as date) between '".$request->busqueda1."' and '".$request->busqueda2."' ")
                ->selectraw("users_log_acciones.*, users.nombre, users.usuario, cast(users_log_acciones.created_at as varchar) as fecha_hora, (case users_log_acciones.tabla when 'pacientes' then 'PACIENTES' when 'pacientes_abonos' then 'ABONOS' when 'obra_social_prestaciones' then 'PRESTACIONES' when 'turnos_lineas' then 'TURNOS' when 'movimientos_caja' then 'MOVIMIENTO DE CAJA' else users_log_acciones.tabla end) as tabla_desc")
                ->orderBy('users_log_acciones.id', 'desc')
                ->paginate(14);    
            } else {
                if ($request->busqueda3 == 0 && $request->busqueda4 != '') {
                    $table = Users_Log_AccionesModel::join('users',function($join){
                        $join->on('users_log_acciones.id_user','=','users.id')
                             ->on('users_log_acciones.id_empresa','=','users.id_empresa');
                    })
                    ->where('users_log_acciones.id_empresa', '=', \Auth::user()->id_empresa)
                    ->whereraw("cast(users_log_acciones.created_at as date) between '".$request->busqueda1."' and '".$request->busqueda2."' ")
                    ->whereraw("users_log_acciones.tabla=case when '".$request->busqueda4."'='' then users_log_acciones.tabla else '".$request->busqueda4."' end")
                    ->selectraw("users_log_acciones.*, users.nombre, users.usuario, cast(users_log_acciones.created_at as varchar) as fecha_hora, (case users_log_acciones.tabla when 'pacientes' then 'PACIENTES' when 'pacientes_abonos' then 'ABONOS' when 'obra_social_prestaciones' then 'PRESTACIONES' when 'turnos_lineas' then 'TURNOS' when 'movimientos_caja' then 'MOVIMIENTO DE CAJA' else users_log_acciones.tabla end) as tabla_desc")
                    ->orderBy('users_log_acciones.id', 'desc')
                    ->paginate(14);    
                } else {
                    if ($request->busqueda3 != 0 && $request->busqueda4 != '') {
                        $table = Users_Log_AccionesModel::join('users',function($join){
                            $join->on('users_log_acciones.id_user','=','users.id')
                                 ->on('users_log_acciones.id_empresa','=','users.id_empresa');
                        })
                        ->where('users_log_acciones.id_empresa', '=', \Auth::user()->id_empresa)
                        ->whereraw("cast(users_log_acciones.created_at as date) between '".$request->busqueda1."' and '".$request->busqueda2."' ")
                        ->where('users_log_acciones.id_user', '=', $request->busqueda3)
                        ->whereraw("users_log_acciones.tabla=case when '".$request->busqueda4."'='' then users_log_acciones.tabla else '".$request->busqueda4."' end")
                        ->selectraw("users_log_acciones.*, users.nombre, users.usuario, cast(users_log_acciones.created_at as varchar) as fecha_hora, (case users_log_acciones.tabla when 'pacientes' then 'PACIENTES' when 'pacientes_abonos' then 'ABONOS' when 'obra_social_prestaciones' then 'PRESTACIONES' when 'turnos_lineas' then 'TURNOS' when 'movimientos_caja' then 'MOVIMIENTO DE CAJA' else users_log_acciones.tabla end) as tabla_desc")
                        ->orderBy('users_log_acciones.id', 'desc')
                        ->paginate(14);    
                    } else {
                        $table = Users_Log_AccionesModel::join('users',function($join){
                            $join->on('users_log_acciones.id_user','=','users.id')
                                 ->on('users_log_acciones.id_empresa','=','users.id_empresa');
                        })
                        ->where(1, '=', 2)
                        ->selectraw("users_log_acciones.*, users.nombre, users.usuario, cast(users_log_acciones.created_at as varchar) as fecha_hora, (case users_log_acciones.tabla when 'pacientes' then 'PACIENTES' when 'pacientes_abonos' then 'ABONOS' when 'obra_social_prestaciones' then 'PRESTACIONES' when 'turnos_lineas' then 'TURNOS' when 'movimientos_caja' then 'MOVIMIENTO DE CAJA' else users_log_acciones.tabla end) as tabla_desc")
                        ->paginate(14);    
                    }
                }
            }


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
