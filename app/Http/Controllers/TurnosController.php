<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\TurnosModel;
use sgt\Models\Turnos_LineasModel;
use sgt\Models\Turnos_Lineas_PrestacionesModel;
use sgt\Models\Movimientos_CajaModel;
use sgt\Models\Tarjetas_Creditos_MovimientosModel;
use sgt\Models\Bancos_Propios_MovimientosModel;
use sgt\Models\Cheques_TercerosModel;
use sgt\Models\Medicos_EspecialidadesModel;
use sgt\Models\Parametros_GeneralesModel;
use sgt\Models\PacientesModel;
use sgt\Models\Pacientes_AbonosModel;
use sgt\Models\Pacientes_Abonos_LineasModel;
use sgt\Models\Users_Log_AccionesModel;
use sgt\Models\VentasModel;
use sgt\Models\Ventas_LineasModel;
use sgt\Models\Ventas_IVAModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use sgt\Mail\NotificationsTurnos;
use sgt\Mail\ReservaTurno;
use sgt\Mail\CancelaTurno;
//use Exception;

class TurnosController extends Controller
{
	/**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index_1(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda_fecha = $request->busqueda_fecha;
        $busqueda_especialidad = $request->busqueda_especialidad;
        $busqueda_medico = $request->busqueda_medico;
        if ($busqueda_especialidad=='0' && $busqueda_medico=='0'){
        	$table = TurnosModel::join('medicos',function($join){
                $join->on('turnos.id_medico','=','medicos.id')
                     ->on('turnos.id_empresa','=','medicos.id_empresa');
                })
            ->join('especialidades',function($join){
                $join->on('turnos.id_especialidad','=','especialidades.id')
                     ->on('turnos.id_empresa','=','especialidades.id_empresa');
                })
            ->join('medicos_especialidades',function($join){
                $join->on('turnos.id_especialidad','=','medicos_especialidades.id_especialidad')
                     ->on('turnos.id_medico','=','medicos_especialidades.id_medico')
                     ->on('turnos.id_empresa','=','medicos_especialidades.id_empresa');
            })
            ->leftjoin('medicos_especialidades_fechas',function($join){
                $join->on('medicos_especialidades.id','=','medicos_especialidades_fechas.id_medico_especialidad')
                     ->on('medicos_especialidades.id_empresa','=','medicos_especialidades_fechas.id_empresa');
            })
        	->selectraw("turnos.*, (medicos.apellido || ' ' || medicos.nombre) as medico, especialidades.descripcion as especialidad, current_date as fecha_actual, round(turnos.turnos_disponibles*100/turnos.turnos_total,2) as disponibilidad")
            ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('medicos.activo', '=', '1')
            ->where('especialidades.activo', '=', '1')
            ->where('medicos_especialidades.activo', '=', '1')
        	->whereraw("fecha = '".$busqueda_fecha."'::date")
            ->whereraw("(case when medicos_especialidades.tipo_agenda=1 then medicos_especialidades.fecha_limite_agenda>='".$busqueda_fecha."' else '".$busqueda_fecha."' between coalesce(medicos_especialidades_fechas.desde_fecha,'01/01/1900') and coalesce(medicos_especialidades_fechas.hasta_fecha,'01/01/1900') end)")
            ->orderBy('turnos.fecha', 'asc')
            ->orderBy('especialidades.descripcion', 'asc')
            ->orderBy('medicos.apellido', 'asc',)
            ->orderBy('medicos.nombre', 'asc')
            ->paginate(14);
        } else {
            if ($busqueda_especialidad!='0' &&  $busqueda_medico=='0'){
                $table = TurnosModel::join('medicos',function($join){
                    $join->on('turnos.id_medico','=','medicos.id')
                         ->on('turnos.id_empresa','=','medicos.id_empresa');
                    })
                ->join('especialidades',function($join){
                    $join->on('turnos.id_especialidad','=','especialidades.id')
                         ->on('turnos.id_empresa','=','especialidades.id_empresa');
                    })
                ->join('medicos_especialidades',function($join){
                    $join->on('turnos.id_especialidad','=','medicos_especialidades.id_especialidad')
                         ->on('turnos.id_medico','=','medicos_especialidades.id_medico')
                         ->on('turnos.id_empresa','=','medicos_especialidades.id_empresa');
                })
                ->leftjoin('medicos_especialidades_fechas',function($join){
                    $join->on('medicos_especialidades.id','=','medicos_especialidades_fechas.id_medico_especialidad')
                         ->on('medicos_especialidades.id_empresa','=','medicos_especialidades_fechas.id_empresa');
                })
                ->selectraw("turnos.*, (medicos.apellido || ' ' || medicos.nombre) as medico, especialidades.descripcion as especialidad, current_date as fecha_actual, round(turnos.turnos_disponibles*100/turnos.turnos_total,2) as disponibilidad")
                ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('medicos.activo', '=', '1')
                ->where('especialidades.activo', '=', '1')
                ->where('medicos_especialidades.activo', '=', '1')
                ->whereraw("fecha = '".$busqueda_fecha."'::date")
                ->whereraw("(case when medicos_especialidades.tipo_agenda=1 then medicos_especialidades.fecha_limite_agenda>='".$busqueda_fecha."' else '".$busqueda_fecha."' between coalesce(medicos_especialidades_fechas.desde_fecha,'01/01/1900') and coalesce(medicos_especialidades_fechas.hasta_fecha,'01/01/1900') end)")
                ->whereraw('turnos.id_especialidad = '.$busqueda_especialidad)
                ->orderBy('turnos.fecha','asc')
                ->orderBy('especialidades.descripcion', 'asc')
                ->orderBy('medicos.apellido','asc')
                ->orderBy('medicos.nombre', 'asc')
                ->paginate(14);    
            } else {
                if ($busqueda_especialidad=='0' &&  $busqueda_medico!='0'){
                    $table = TurnosModel::join('medicos',function($join){
                        $join->on('turnos.id_medico','=','medicos.id')
                            ->on('turnos.id_empresa','=','medicos.id_empresa');
                        })
                    ->join('especialidades',function($join){
                        $join->on('turnos.id_especialidad','=','especialidades.id')
                            ->on('turnos.id_empresa','=','especialidades.id_empresa');
                        })
                    ->join('medicos_especialidades',function($join){
                        $join->on('turnos.id_especialidad','=','medicos_especialidades.id_especialidad')
                            ->on('turnos.id_medico','=','medicos_especialidades.id_medico')
                            ->on('turnos.id_empresa','=','medicos_especialidades.id_empresa');
                    })
                    ->leftjoin('medicos_especialidades_fechas',function($join){
                        $join->on('medicos_especialidades.id','=','medicos_especialidades_fechas.id_medico_especialidad')
                             ->on('medicos_especialidades.id_empresa','=','medicos_especialidades_fechas.id_empresa');
                    })
                    ->selectraw("turnos.*, (medicos.apellido || ' ' || medicos.nombre) as medico, especialidades.descripcion as especialidad, current_date as fecha_actual, round(turnos.turnos_disponibles*100/turnos.turnos_total,2) as disponibilidad")
                    ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
                    ->where('medicos.activo', '=', '1')
                    ->where('especialidades.activo', '=', '1')
                    ->where('medicos_especialidades.activo', '=', '1')
                    ->whereraw("fecha = '".$busqueda_fecha."'::date")
                    ->whereraw("(case when medicos_especialidades.tipo_agenda=1 then medicos_especialidades.fecha_limite_agenda>='".$busqueda_fecha."' else '".$busqueda_fecha."' between coalesce(medicos_especialidades_fechas.desde_fecha,'01/01/1900') and coalesce(medicos_especialidades_fechas.hasta_fecha,'01/01/1900') end)")
                    ->whereraw('turnos.id_medico = '.$busqueda_medico)
                    ->orderBy('turnos.fecha','asc')
                    ->orderBy('especialidades.descripcion', 'asc')
                    ->orderBy('medicos.apellido','asc')
                    ->orderBy('medicos.nombre', 'asc')
                    ->paginate(14);
                } else {
                    $table = TurnosModel::join('medicos',function($join){
                        $join->on('turnos.id_medico','=','medicos.id')
                            ->on('turnos.id_empresa','=','medicos.id_empresa');
                        })
                    ->join('especialidades',function($join){
                        $join->on('turnos.id_especialidad','=','especialidades.id')
                            ->on('turnos.id_empresa','=','especialidades.id_empresa');
                        })
                    ->join('medicos_especialidades',function($join){
                        $join->on('turnos.id_especialidad','=','medicos_especialidades.id_especialidad')
                            ->on('turnos.id_medico','=','medicos_especialidades.id_medico')
                            ->on('turnos.id_empresa','=','medicos_especialidades.id_empresa');
                    })
                    ->leftjoin('medicos_especialidades_fechas',function($join){
                        $join->on('medicos_especialidades.id','=','medicos_especialidades_fechas.id_medico_especialidad')
                             ->on('medicos_especialidades.id_empresa','=','medicos_especialidades_fechas.id_empresa');
                    })
                    ->selectraw("turnos.*, (medicos.apellido || ' ' || medicos.nombre) as medico, especialidades.descripcion as especialidad, current_date as fecha_actual, round(turnos.turnos_disponibles*100/turnos.turnos_total,2) as disponibilidad")
                    ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
                    ->where('medicos.activo', '=', '1')
                    ->where('especialidades.activo', '=', '1')
                    ->where('medicos_especialidades.activo', '=', '1')
                    ->whereraw("fecha = '".$busqueda_fecha."'::date")
                    ->whereraw("(case when medicos_especialidades.tipo_agenda=1 then medicos_especialidades.fecha_limite_agenda>='".$busqueda_fecha."' else '".$busqueda_fecha."' between coalesce(medicos_especialidades_fechas.desde_fecha,'01/01/1900') and coalesce(medicos_especialidades_fechas.hasta_fecha,'01/01/1900') end)")
                    ->whereraw('turnos.id_especialidad = '.$busqueda_especialidad)
                    ->whereraw('turnos.id_medico = '.$busqueda_medico)
                    ->orderBy('turnos.fecha','asc')
                    ->orderBy('especialidades.descripcion', 'asc')
                    ->orderBy('medicos.apellido','asc')
                    ->orderBy('medicos.nombre', 'asc')
                    ->paginate(14);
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

    public function index_2(Request $request){
        // Si la peticion es diferente de AJAX redirije todo al raiz
       if (!$request->ajax()) return redirect('/');

       if (\Auth::user()->id_rol != 3) {
            $table = Medicos_EspecialidadesModel::join('medicos',function($join){
                $join->on('medicos_especialidades.id_medico','=','medicos.id')
                    ->on('medicos_especialidades.id_empresa','=','medicos.id_empresa');
                })
                ->join('especialidades',function($join){
                    $join->on('medicos_especialidades.id_especialidad','=','especialidades.id')
                        ->on('medicos_especialidades.id_empresa','=','especialidades.id_empresa');
                })
                ->select(DB::raw("medicos.id as id_medico, CONCAT(medicos.apellido, ' ', medicos.nombre) as medico, especialidades.id as id_especialidad, especialidades.descripcion as especialidad"))
                ->where('medicos_especialidades.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('medicos.activo', '=', '1')
                ->where('especialidades.activo', '=', '1')
                ->where('medicos_especialidades.activo', '=', '1')
                ->orderBy('especialidades.descripcion', 'asc')
                ->orderBy('medicos.apellido', 'asc')
                ->orderBy('medicos.nombre', 'asc')
                ->paginate(14);
            } else {
                $table = Medicos_EspecialidadesModel::join('medicos',function($join){
                    $join->on('medicos_especialidades.id_medico','=','medicos.id')
                        ->on('medicos_especialidades.id_empresa','=','medicos.id_empresa');
                    })
                    ->join('especialidades',function($join){
                        $join->on('medicos_especialidades.id_especialidad','=','especialidades.id')
                            ->on('medicos_especialidades.id_empresa','=','especialidades.id_empresa');
                    })
                    ->select(DB::raw("medicos.id as id_medico, CONCAT(medicos.apellido, ' ', medicos.nombre) as medico, especialidades.id as id_especialidad, especialidades.descripcion as especialidad"))
                    ->where('medicos_especialidades.id_empresa', '=', \Auth::user()->id_empresa)
                    ->where('medicos.activo', '=', '1')
                    ->where('especialidades.activo', '=', '1')
                    ->where('medicos_especialidades.activo', '=', '1')
                    ->where('medicos.id', '=', \Auth::user()->id_medico)
                    ->orderBy('especialidades.descripcion', 'asc')
                    ->orderBy('medicos.apellido', 'asc')
                    ->orderBy('medicos.nombre', 'asc')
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

    public function turnos_agenda_individual(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $turnos = TurnosModel::join('turnos_lineas',function($join){
                    $join->on('turnos.id','=','turnos_lineas.id_turno')
                        ->on('turnos.id_empresa','=','turnos_lineas.id_empresa');
                    })
                ->selectraw("turnos_lineas.*, (case turnos_lineas.estado when 1 then CONCAT(turnos_lineas.hora, ' (Disponible)') when 2 then CONCAT(turnos_lineas.hora, ' (Reservado)') when 3 then CONCAT(turnos_lineas.hora, ' (Continuacion)') when 4 then CONCAT(turnos_lineas.hora, ' (Finalizado)') when 5 then CONCAT(turnos_lineas.hora, ' (Anulado)') else '' end) as hora_estado")
                ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('turnos_lineas.estado', '=', $request->estado)
                ->whereraw('fecha = '.chr(39).$request->fecha.chr(39).'::date')
                ->whereraw('turnos.id_especialidad = '.$request->especialidad)
                ->whereraw('turnos.id_medico = '.$request->medico)
                ->orderBy('turnos_lineas.hora','asc')
                ->get();
        return ['turnos' => $turnos];
    }

    public function turnos_genera(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $consulta = "select * from turnos_genera(".\Auth::user()->id_empresa."::integer, '".$request->fecha."'::date, ".\Auth::user()->id."::integer, 0::smallint)";
        $consulta = DB::select($consulta);
    }

    public function turnos_genera_manuales(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $consulta = "select * from turnos_genera_manual(".\Auth::user()->id_empresa."::integer, '".$request->desde_fecha."'::date, '".$request->hasta_fecha."'::date, ".$request->id_medico."::integer, ".$request->id_especialidad."::integer, ".$request->id_turno_tipo."::integer, '".$request->desde_hora."'::character varying, '".$request->hasta_hora."'::character varying, ".\Auth::user()->id."::integer, ".$request->cantidad_turnos."::smallint)";
        $consulta = DB::select($consulta);
    }

    public function turnos_lineas(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        if ($request->estado == 0) {
            $turnos_lineas = Turnos_LineasModel::Join('turnos',function($join){
                    $join->on('turnos_lineas.id_turno', '=', 'turnos.id')
                         ->on('turnos_lineas.id_empresa','=','turnos.id_empresa');
                    })
                ->leftJoin('obra_social',function($join){
                    $join->on('turnos_lineas.id_obra_social', '=', 'obra_social.id')
                         ->on('turnos_lineas.id_empresa','=','obra_social.id_empresa');
                    })
                ->selectraw("turnos_lineas.*, CONCAT(turnos_lineas.apellido, ' ', turnos_lineas.nombre)  as paciente, obra_social.descripcion as obra_social, obra_social.activo as obra_social_activo, current_date as fecha_actual, turnos.turnos_total, turnos.turnos_disponibles, turnos.turnos_reservados, turnos.turnos_continuacion, turnos.turnos_finalizados, turnos.turnos_anulados, turnos.turnos_finalizados_en_espera, turnos.turnos_finalizados_inasistencia, false::boolean as check_anula, false::boolean as check_cancela, false::boolean as check_reabre")
                ->where('turnos_lineas.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('turnos_lineas.id_turno', '=', $request->id_turno)
                ->orderBy('turnos_lineas.hora','asc')
                ->orderBy('turnos_lineas.id','asc')
                //->get();    
                ->paginate(200);  
        } else {
            if ($request->agenda_espera != 1) {
                if ($request->estado <> 4 && $request->estado <> 6) {
                    $turnos_lineas = Turnos_LineasModel::Join('turnos',function($join){
                        $join->on('turnos_lineas.id_turno', '=', 'turnos.id')
                             ->on('turnos_lineas.id_empresa','=','turnos.id_empresa');
                        })
                        ->leftJoin('obra_social',function($join){
                            $join->on('turnos_lineas.id_obra_social', '=', 'obra_social.id')
                                ->on('turnos_lineas.id_empresa','=','obra_social.id_empresa');
                            })
                        ->selectraw("turnos_lineas.*, CONCAT(turnos_lineas.apellido, ' ', turnos_lineas.nombre)  as paciente, obra_social.descripcion as obra_social, obra_social.activo as obra_social_activo, current_date as fecha_actual, turnos.turnos_total, turnos.turnos_disponibles, turnos.turnos_reservados, turnos.turnos_continuacion, turnos.turnos_finalizados, turnos.turnos_anulados, turnos.turnos_finalizados_en_espera, turnos.turnos_finalizados_inasistencia, false::boolean as check_anula, false::boolean as check_cancela, false::boolean as check_reabre")
                        ->where('turnos_lineas.id_empresa', '=', \Auth::user()->id_empresa)
                        ->where('turnos_lineas.id_turno', '=', $request->id_turno)
                        ->where('turnos_lineas.estado', '=', $request->estado)
                        ->orderBy('turnos_lineas.hora','asc')
                        ->orderBy('turnos_lineas.id','asc')
                        //->get();    
                        ->paginate(200);  
                } else {
                    if ($request->estado == 4) {
                        $turnos_lineas = Turnos_LineasModel::Join('turnos',function($join){
                            $join->on('turnos_lineas.id_turno', '=', 'turnos.id')
                                 ->on('turnos_lineas.id_empresa','=','turnos.id_empresa');
                            })
                            ->leftJoin('obra_social',function($join){
                                $join->on('turnos_lineas.id_obra_social', '=', 'obra_social.id')
                                    ->on('turnos_lineas.id_empresa','=','obra_social.id_empresa');
                                })
                            ->selectraw("turnos_lineas.*, CONCAT(turnos_lineas.apellido, ' ', turnos_lineas.nombre)  as paciente, obra_social.descripcion as obra_social, obra_social.activo as obra_social_activo, current_date as fecha_actual, turnos.turnos_total, turnos.turnos_disponibles, turnos.turnos_reservados, turnos.turnos_continuacion, turnos.turnos_finalizados, turnos.turnos_anulados, turnos.turnos_finalizados_en_espera, turnos.turnos_finalizados_inasistencia, false::boolean as check_anula, false::boolean as check_cancela, false::boolean as check_reabre")
                            ->where('turnos_lineas.id_empresa', '=', \Auth::user()->id_empresa)
                            ->where('turnos_lineas.id_turno', '=', $request->id_turno)
                            ->where('turnos_lineas.estado', '=', 4)
                            ->where('turnos_lineas.inasistencia', '=', 0)
                            ->orderBy('turnos_lineas.hora','asc')
                            ->orderBy('turnos_lineas.id','asc')
                            //->get();    
                            ->paginate(200); 
                    } else {
                        $turnos_lineas = Turnos_LineasModel::Join('turnos',function($join){
                            $join->on('turnos_lineas.id_turno', '=', 'turnos.id')
                                 ->on('turnos_lineas.id_empresa','=','turnos.id_empresa');
                            })
                            ->leftJoin('obra_social',function($join){
                                $join->on('turnos_lineas.id_obra_social', '=', 'obra_social.id')
                                    ->on('turnos_lineas.id_empresa','=','obra_social.id_empresa');
                                })
                            ->selectraw("turnos_lineas.*, CONCAT(turnos_lineas.apellido, ' ', turnos_lineas.nombre)  as paciente, obra_social.descripcion as obra_social, obra_social.activo as obra_social_activo, current_date as fecha_actual, turnos.turnos_total, turnos.turnos_disponibles, turnos.turnos_reservados, turnos.turnos_continuacion, turnos.turnos_finalizados, turnos.turnos_anulados, turnos.turnos_finalizados_en_espera, turnos.turnos_finalizados_inasistencia, false::boolean as check_anula, false::boolean as check_cancela, false::boolean as check_reabre")
                            ->where('turnos_lineas.id_empresa', '=', \Auth::user()->id_empresa)
                            ->where('turnos_lineas.id_turno', '=', $request->id_turno)
                            ->where('turnos_lineas.estado', '=', 4)
                            ->where('turnos_lineas.inasistencia', '=', 1)
                            ->orderBy('turnos_lineas.hora','asc')
                            ->orderBy('turnos_lineas.id','asc')
                            //->get();    
                            ->paginate(200); 
                    }
                }
                
            } else {
                if ($request->estado <> 4 && $request->estado <> 6 && $request->estado <> 7) {
                    $turnos_lineas = Turnos_LineasModel::Join('turnos',function($join){
                        $join->on('turnos_lineas.id_turno', '=', 'turnos.id')
                             ->on('turnos_lineas.id_empresa','=','turnos.id_empresa');
                        })
                        ->leftJoin('obra_social',function($join){
                            $join->on('turnos_lineas.id_obra_social', '=', 'obra_social.id')
                                ->on('turnos_lineas.id_empresa','=','obra_social.id_empresa');
                            })
                        ->selectraw("turnos_lineas.*, CONCAT(turnos_lineas.apellido, ' ', turnos_lineas.nombre)  as paciente, obra_social.descripcion as obra_social, obra_social.activo as obra_social_activo, current_date as fecha_actual, turnos.turnos_total, turnos.turnos_disponibles, turnos.turnos_reservados, turnos.turnos_continuacion, turnos.turnos_finalizados, turnos.turnos_anulados, turnos.turnos_finalizados_en_espera, turnos.turnos_finalizados_inasistencia, false::boolean as check_anula, false::boolean as check_cancela, false::boolean as check_reabre")
                        ->where('turnos_lineas.id_empresa', '=', \Auth::user()->id_empresa)
                        ->where('turnos_lineas.id_turno', '=', $request->id_turno)
                        ->where('turnos_lineas.estado', '=', $request->estado)
                        ->orderBy('turnos_lineas.hora','asc')
                        ->orderBy('turnos_lineas.id','asc')
                        //->get();    
                        ->paginate(200); 
                } else {
                    if ($request->estado == 4) {
                        $turnos_lineas = Turnos_LineasModel::Join('turnos',function($join){
                            $join->on('turnos_lineas.id_turno', '=', 'turnos.id')
                                ->on('turnos_lineas.id_empresa','=','turnos.id_empresa');
                            })
                            ->leftJoin('obra_social',function($join){
                                $join->on('turnos_lineas.id_obra_social', '=', 'obra_social.id')
                                    ->on('turnos_lineas.id_empresa','=','obra_social.id_empresa');
                                })
                            ->selectraw("turnos_lineas.*, CONCAT(turnos_lineas.apellido, ' ', turnos_lineas.nombre)  as paciente, obra_social.descripcion as obra_social, obra_social.activo as obra_social_activo, current_date as fecha_actual, turnos.turnos_total, turnos.turnos_disponibles, turnos.turnos_reservados, turnos.turnos_continuacion, turnos.turnos_finalizados, turnos.turnos_anulados, turnos.turnos_finalizados_en_espera, turnos.turnos_finalizados_inasistencia, false::boolean as check_anula, false::boolean as check_cancela, false::boolean as check_reabre")
                            ->where('turnos_lineas.id_empresa', '=', \Auth::user()->id_empresa)
                            ->where('turnos_lineas.id_turno', '=', $request->id_turno)
                            ->where('turnos_lineas.estado', '=', 4)
                            ->where('turnos_lineas.inasistencia', '=', 0)
                            ->where('turnos_lineas.espera', '=', 2)
                            ->orderBy('turnos_lineas.hora','asc')
                            ->orderBy('turnos_lineas.id','asc')
                            //->get();    
                            ->paginate(200);
                    } else if ($request->estado == 6){
                        $turnos_lineas = Turnos_LineasModel::Join('turnos',function($join){
                            $join->on('turnos_lineas.id_turno', '=', 'turnos.id')
                                ->on('turnos_lineas.id_empresa','=','turnos.id_empresa');
                            })
                            ->leftJoin('obra_social',function($join){
                                $join->on('turnos_lineas.id_obra_social', '=', 'obra_social.id')
                                    ->on('turnos_lineas.id_empresa','=','obra_social.id_empresa');
                                })
                            ->selectraw("turnos_lineas.*, CONCAT(turnos_lineas.apellido, ' ', turnos_lineas.nombre)  as paciente, obra_social.descripcion as obra_social, obra_social.activo as obra_social_activo, current_date as fecha_actual, turnos.turnos_total, turnos.turnos_disponibles, turnos.turnos_reservados, turnos.turnos_continuacion, turnos.turnos_finalizados, turnos.turnos_anulados, turnos.turnos_finalizados_en_espera, turnos.turnos_finalizados_inasistencia, false::boolean as check_anula, false::boolean as check_cancela, false::boolean as check_reabre")
                            ->where('turnos_lineas.id_empresa', '=', \Auth::user()->id_empresa)
                            ->where('turnos_lineas.id_turno', '=', $request->id_turno)
                            ->where('turnos_lineas.estado', '=', 4)
                            ->where('turnos_lineas.inasistencia', '=', 1)
                            ->orderBy('turnos_lineas.hora','asc')
                            ->orderBy('turnos_lineas.id','asc')
                            //->get();    
                            ->paginate(200);
                    } else {
                        $turnos_lineas = Turnos_LineasModel::Join('turnos',function($join){
                            $join->on('turnos_lineas.id_turno', '=', 'turnos.id')
                                ->on('turnos_lineas.id_empresa','=','turnos.id_empresa');
                            })
                            ->leftJoin('obra_social',function($join){
                                $join->on('turnos_lineas.id_obra_social', '=', 'obra_social.id')
                                    ->on('turnos_lineas.id_empresa','=','obra_social.id_empresa');
                                })
                            ->selectraw("turnos_lineas.*, CONCAT(turnos_lineas.apellido, ' ', turnos_lineas.nombre)  as paciente, obra_social.descripcion as obra_social, obra_social.activo as obra_social_activo, current_date as fecha_actual, turnos.turnos_total, turnos.turnos_disponibles, turnos.turnos_reservados, turnos.turnos_continuacion, turnos.turnos_finalizados, turnos.turnos_anulados, turnos.turnos_finalizados_en_espera, turnos.turnos_finalizados_inasistencia, false::boolean as check_anula, false::boolean as check_cancela, false::boolean as check_reabre")
                            ->where('turnos_lineas.id_empresa', '=', \Auth::user()->id_empresa)
                            ->where('turnos_lineas.id_turno', '=', $request->id_turno)
                            ->where('turnos_lineas.estado', '=', 4)
                            ->where('turnos_lineas.inasistencia', '=', 0)
                            ->where('turnos_lineas.espera', '=', 1)
                            ->orderBy('turnos_lineas.hora','asc')
                            ->orderBy('turnos_lineas.id','asc')
                            //->get();    
                            ->paginate(200);
                    }
                }
            }
        } 

        return [
            'pagination' => [
                'total'        => $turnos_lineas->total(),
                'current_page' => $turnos_lineas->currentPage(),
                'per_page'     => $turnos_lineas->perPage(),
                'last_page'    => $turnos_lineas->lastPage(),
                'first_item'   => $turnos_lineas->firstItem(),
                'last_item'    => $turnos_lineas->lastItem(),
            ],
            'turnos_lineas' => $turnos_lineas
        ];
        //return [ 'turnos_lineas' => $turnos_lineas ];
    }

    public function turnos_lineas_semanal(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $consulta = "select *, current_date as fecha_actual from agenda_semanal(".\Auth::user()->id_empresa."::integer, ".\Auth::user()->id."::integer, '".$request->desde_fecha."'::date, ".$request->id_medico."::integer, ".$request->id_especialidad."::integer, ".$request->estado."::smallint) as 
        (id integer, id_empresa integer, hora character varying(5), dia_1 character varying(50), fecha_1 date, turno_manual_1 smallint, id_1inea_1 integer, estado_1 smallint, id_paciente_1 integer, id_paciente_suma_1 integer, dni_1 integer, ficha_1 integer, nombre_1 character varying(100), apellido_1 character varying(100), paciente_1 character varying(200), celular_1 character varying(50), e_mail_1 character varying(50), id_obra_social_1 integer, obra_social_1 character varying(200), nro_afiliado_1 character varying(50), nro_plan_1 character varying(50), obra_social_activo_1 smallint, id_pacientes_abonos_lineas_1 integer, observacion_1 text, coseguro_1 numeric(15,2), primer_turno_1 smallint, estado_continuacion_1 smallint, cantidad_turnos_1 smallint, sobre_turno_1 smallint, espera_1 smallint, tipo_descuento_1 smallint, descuento_1 numeric(15,2), total_1 numeric(15,2), descuento_recargo_1 smallint, inasistencia_1 smallint, anulado_1 boolean, feriado_1 smallint, confirma_cancela_whatsapp_1 smallint, turno_manual_linea_1 smallint,
															        dia_2 character varying(50), fecha_2 date, turno_manual_2 smallint, id_1inea_2 integer, estado_2 smallint, id_paciente_2 integer, id_paciente_suma_2 integer, dni_2 integer, ficha_2 integer, nombre_2 character varying(100), apellido_2 character varying(100), paciente_2 character varying(200), celular_2 character varying(50), e_mail_2 character varying(50), id_obra_social_2 integer, obra_social_2 character varying(200), nro_afiliado_2 character varying(50), nro_plan_2 character varying(50), obra_social_activo_2 smallint, id_pacientes_abonos_lineas_2 integer, observacion_2 text, coseguro_2 numeric(15,2), primer_turno_2 smallint, estado_continuacion_2 smallint, cantidad_turnos_2 smallint, sobre_turno_2 smallint, espera_2 smallint, tipo_descuento_2 smallint, descuento_2 numeric(15,2), total_2 numeric(15,2), descuento_recargo_2 smallint, inasistencia_2 smallint, anulado_2 boolean, feriado_2 smallint, confirma_cancela_whatsapp_2 smallint, turno_manual_linea_2 smallint,
                                                                    dia_3 character varying(50), fecha_3 date, turno_manual_3 smallint, id_1inea_3 integer, estado_3 smallint, id_paciente_3 integer, id_paciente_suma_3 integer, dni_3 integer, ficha_3 integer, nombre_3 character varying(100), apellido_3 character varying(100), paciente_3 character varying(200), celular_3 character varying(50), e_mail_3 character varying(50), id_obra_social_3 integer, obra_social_3 character varying(200), nro_afiliado_3 character varying(50), nro_plan_3 character varying(50), obra_social_activo_3 smallint, id_pacientes_abonos_lineas_3 integer, observacion_3 text, coseguro_3 numeric(15,2), primer_turno_3 smallint, estado_continuacion_3 smallint, cantidad_turnos_3 smallint, sobre_turno_3 smallint, espera_3 smallint, tipo_descuento_3 smallint, descuento_3 numeric(15,2), total_3 numeric(15,2), descuento_recargo_3 smallint, inasistencia_3 smallint, anulado_3 boolean, feriado_3 smallint, confirma_cancela_whatsapp_3 smallint, turno_manual_linea_3 smallint,
                                                                    dia_4 character varying(50), fecha_4 date, turno_manual_4 smallint, id_1inea_4 integer, estado_4 smallint, id_paciente_4 integer, id_paciente_suma_4 integer, dni_4 integer, ficha_4 integer, nombre_4 character varying(100), apellido_4 character varying(100), paciente_4 character varying(200), celular_4 character varying(50), e_mail_4 character varying(50), id_obra_social_4 integer, obra_social_4 character varying(200), nro_afiliado_4 character varying(50), nro_plan_4 character varying(50), obra_social_activo_4 smallint, id_pacientes_abonos_lineas_4 integer, observacion_4 text, coseguro_4 numeric(15,2), primer_turno_4 smallint, estado_continuacion_4 smallint, cantidad_turnos_4 smallint, sobre_turno_4 smallint, espera_4 smallint, tipo_descuento_4 smallint, descuento_4 numeric(15,2), total_4 numeric(15,2), descuento_recargo_4 smallint, inasistencia_4 smallint, anulado_4 boolean, feriado_4 smallint, confirma_cancela_whatsapp_4 smallint, turno_manual_linea_4 smallint,
                                                                    dia_5 character varying(50), fecha_5 date, turno_manual_5 smallint, id_1inea_5 integer, estado_5 smallint, id_paciente_5 integer, id_paciente_suma_5 integer, dni_5 integer, ficha_5 integer, nombre_5 character varying(100), apellido_5 character varying(100), paciente_5 character varying(200), celular_5 character varying(50), e_mail_5 character varying(50), id_obra_social_5 integer, obra_social_5 character varying(200), nro_afiliado_5 character varying(50), nro_plan_5 character varying(50), obra_social_activo_5 smallint, id_pacientes_abonos_lineas_5 integer, observacion_5 text, coseguro_5 numeric(15,2), primer_turno_5 smallint, estado_continuacion_5 smallint, cantidad_turnos_5 smallint, sobre_turno_5 smallint, espera_5 smallint, tipo_descuento_5 smallint, descuento_5 numeric(15,2), total_5 numeric(15,2), descuento_recargo_5 smallint, inasistencia_5 smallint, anulado_5 boolean, feriado_5 smallint, confirma_cancela_whatsapp_5 smallint, turno_manual_linea_5 smallint,
                                                                    dia_6 character varying(50), fecha_6 date, turno_manual_6 smallint, id_1inea_6 integer, estado_6 smallint, id_paciente_6 integer, id_paciente_suma_6 integer, dni_6 integer, ficha_6 integer, nombre_6 character varying(100), apellido_6 character varying(100), paciente_6 character varying(200), celular_6 character varying(50), e_mail_6 character varying(50), id_obra_social_6 integer, obra_social_6 character varying(200), nro_afiliado_6 character varying(50), nro_plan_6 character varying(50), obra_social_activo_6 smallint, id_pacientes_abonos_lineas_6 integer, observacion_6 text, coseguro_6 numeric(15,2), primer_turno_6 smallint, estado_continuacion_6 smallint, cantidad_turnos_6 smallint, sobre_turno_6 smallint, espera_6 smallint, tipo_descuento_6 smallint, descuento_6 numeric(15,2), total_6 numeric(15,2), descuento_recargo_6 smallint, inasistencia_6 smallint, anulado_6 boolean, feriado_6 smallint, confirma_cancela_whatsapp_6 smallint, turno_manual_linea_6 smallint,
                                                                    dia_7 character varying(50), fecha_7 date, turno_manual_7 smallint, id_1inea_7 integer, estado_7 smallint, id_paciente_7 integer, id_paciente_suma_7 integer, dni_7 integer, ficha_7 integer, nombre_7 character varying(100), apellido_7 character varying(100), paciente_7 character varying(200), celular_7 character varying(50), e_mail_7 character varying(50), id_obra_social_7 integer, obra_social_7 character varying(200), nro_afiliado_7 character varying(50), nro_plan_7 character varying(50), obra_social_activo_7 smallint, id_pacientes_abonos_lineas_7 integer, observacion_7 text, coseguro_7 numeric(15,2), primer_turno_7 smallint, estado_continuacion_7 smallint, cantidad_turnos_7 smallint, sobre_turno_7 smallint, espera_7 smallint, tipo_descuento_7 smallint, descuento_7 numeric(15,2), total_7 numeric(15,2), descuento_recargo_7 smallint, inasistencia_7 smallint, anulado_7 boolean, feriado_7 smallint, confirma_cancela_whatsapp_7 smallint, turno_manual_linea_7 smallint)";
        $turnos_lineas = DB::select($consulta);
        //$turnos_lineas = DB::select($consulta)->paginate(1000);  
        //$pagination = $this->arrayPaginator($turnos_lineas, $request);
        
        return ['turnos_lineas' =>$turnos_lineas];
        /*return [
            'pagination' => [
                'total'        => $turnos_lineas->total(),
                'current_page' => $turnos_lineas->currentPage(),
                'per_page'     => $turnos_lineas->perPage(),
                'last_page'    => $turnos_lineas->lastPage(),
                'first_item'   => $turnos_lineas->firstItem(),
                'last_item'    => $turnos_lineas->lastItem(),
            ],
            'turnos_lineas' => $turnos_lineas
        ];*/
    }

    private function arrayPaginator($array, $request)
    {
        $page = Input::get('page', 1);
        $perPage = 1000;
        $offset = ($page * $perPage) - $perPage;

        return new LengthAwarePaginator(array_slice($array, $offset, $perPage, true), count($array), $perPage, $page,
            ['path' => $request->url(), 'query' => $request->query()]);
    }

    public function get_turno_linea(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $turno_linea = Turnos_LineasModel::Join('turnos',function($join){
                $join->on('turnos_lineas.id_turno', '=', 'turnos.id')
                     ->on('turnos_lineas.id_empresa','=','turnos.id_empresa');
                })
            ->join('medicos',function($join){
                $join->on('turnos.id_medico','=','medicos.id')
                     ->on('turnos.id_empresa','=','medicos.id_empresa');
                })
            ->join('especialidades',function($join){
                $join->on('turnos.id_especialidad','=','especialidades.id')
                     ->on('turnos.id_empresa','=','especialidades.id_empresa');
                })
            ->select(DB::raw("turnos_lineas.*, turnos.fecha, turnos.id_medico, (medicos.apellido || chr(32) || medicos.nombre) as medico, turnos.id_especialidad, especialidades.descripcion as especialidad"))
            ->where('turnos_lineas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('turnos_lineas.id', '=', $request->id_turno)
            ->orderBy('turnos_lineas.hora', 'asc')
            ->orderBy('turnos_lineas.id','asc')
            ->get();    

        return [ 'turno_linea' => $turno_linea ];
    }

    public function get_turno_recordatorios(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $turnos_linea = Turnos_LineasModel::Join('turnos',function($join){
                $join->on('turnos_lineas.id_turno', '=', 'turnos.id')
                     ->on('turnos_lineas.id_empresa','=','turnos.id_empresa');
                })
            ->join('medicos',function($join){
                $join->on('turnos.id_medico','=','medicos.id')
                     ->on('turnos.id_empresa','=','medicos.id_empresa');
                })
            ->join('especialidades',function($join){
                $join->on('turnos.id_especialidad','=','especialidades.id')
                     ->on('turnos.id_empresa','=','especialidades.id_empresa');
                })
            ->select(DB::raw("turnos_lineas.*, turnos.fecha, turnos.id_medico, (medicos.apellido || chr(32) || medicos.nombre) as medico, turnos.id_especialidad, especialidades.descripcion as especialidad, true::boolean as check_select, 1::smallint as estado_envio"))
            ->where('turnos_lineas.id_empresa', '=', \Auth::user()->id_empresa)
            ->whereraw("turnos.fecha = '".$request->fecha."'::date")
            ->whereraw("turnos.id_especialidad=(case when ".$request->id_especialidad."=0 then turnos.id_especialidad else ".$request->id_especialidad." end)")
            ->whereraw("turnos.id_medico=(case when ".$request->id_medico."=0 then turnos.id_medico else ".$request->id_medico." end)")
            ->whereraw("turnos_lineas.estado=2")
            ->whereraw("(confirma_cancela_whatsapp=0 OR confirma_cancela_whatsapp=1)")
            //->whereraw("(turnos_lineas.celular<>'' and turnos_lineas.celular<>'S/N')")
            ->orderBy('turnos.id_especialidad', 'asc')
            ->orderBy('turnos.id_medico', 'asc')
            ->orderBy('turnos_lineas.hora', 'asc')
            ->orderBy('turnos_lineas.id','asc')
            ->get();    

        return [ 'turnos_linea' => $turnos_linea ];
    }

    public function prestaciones(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
            $prestaciones = Turnos_Lineas_PrestacionesModel::Join('obra_social_prestaciones',function($join){
                    $join->on('turnos_lineas_prestaciones.id_obra_social_prestaciones', '=', 'obra_social_prestaciones.id')
                         ->on('turnos_lineas_prestaciones.id_empresa','=','obra_social_prestaciones.id_empresa');
                    })
            ->select('obra_social_prestaciones.*', 'turnos_lineas_prestaciones.cantidad', 'turnos_lineas_prestaciones.total_sin_descuento', 'turnos_lineas_prestaciones.tipo_descuento', 'turnos_lineas_prestaciones.descuento', 'turnos_lineas_prestaciones.total')
            ->where('turnos_lineas_prestaciones.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('turnos_lineas_prestaciones.id_turno_linea', '=', $request->id_turno_linea)
            ->orderBy('turnos_lineas_prestaciones.id', 'asc')
            ->get();    

        return [ 'prestaciones' => $prestaciones ];
    }

    public function prestaciones_consulta(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $prestaciones = Turnos_Lineas_PrestacionesModel::Join('obra_social_prestaciones',function($join){
                    $join->on('turnos_lineas_prestaciones.id_obra_social_prestaciones', '=', 'obra_social_prestaciones.id')
                         ->on('turnos_lineas_prestaciones.id_empresa','=','obra_social_prestaciones.id_empresa');
                    })
            ->selectraw("turnos_lineas_prestaciones.*, obra_social_prestaciones.descripcion, (case turnos_lineas_prestaciones.tipo_descuento when 1 then 'PORC. (%)' when 2 then 'IMPO. ($)' else '' end) as tipo_descuento_descripcion")
            ->where('turnos_lineas_prestaciones.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('turnos_lineas_prestaciones.id_turno_linea', '=', $request->id_turno_linea)
            ->orderBy('turnos_lineas_prestaciones.id', 'asc')
            ->get();    

        return [ 'prestaciones' => $prestaciones ];
    }

    public function reservar_turno(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'apellido_linea'=>'required',
            'nombre_linea'=>'required',
            'dni_linea'=>'required|not_in:0',
            'id_obra_social_linea'=>'required|not_in:0',
            'tipo_turno_linea'=>'required|not_in:0'
        ];

        $messages = [
            'apellido_linea.required'=>'El APELLIDO del paciente es obligatorio',
            'nombre_linea.required' => 'El NOMBRE del paciente es obligatorio',
            'dni_linea.required' => 'El DNI del paciente es obligatorio',
            'dni_linea.not_in' => 'El DNI del paciente no puede ser CERO',
            'id_obra_social_linea.not_in' => 'La Obra Social del paciente no puede ser CERO',
            'tipo_turno_linea.not_in' => 'Debe indicar que tipo de turno es'
        ];
        $this->validate($request, $rules, $messages);

        if (!$request->ajax()) return redirect('/');

        try{
            //Inicio transaccion
            DB::beginTransaction();

            // Contro de un turno finalizado por un profesional
            if ($request->user_id_rol == 3 && $request->user_medico_reserva_turnos == 2) {
                throw new Exception('Los profesionales no pudes reservar!!!');
            }

            // Guardo las prestaciones si es un turno NORMAL
            if ($request->tipo_turno_linea == 1) {
                $prestaciones = $request->prestataciones_linea; //Array de las lineas
                foreach ($prestaciones as $key => $value) {
                    $detalles = new Turnos_Lineas_PrestacionesModel;

                    $detalles->id_empresa = \Auth::user()->id_empresa;
                    $detalles->id_turno_linea = $request->id_linea;
                    $detalles->id_obra_social_prestaciones = $value['id'];
                    $detalles->cantidad = $value['cantidad'];
                    $detalles->coseguro = $value['coseguro'];
                    $detalles->total_sin_descuento = $value['total'];
                    $detalles->tipo_descuento = 1;
                    $detalles->descuento = 0;
                    $detalles->total = $value['total'];
                    $detalles->turnos_reservados = $value['turnos_reservados'];
                    $detalles->observacion  = $this->if_null($value['observacion']);
                    $detalles->save();        
                }

                $request->id_pacientes_abonos_linea = 0;
            }

            // Reservo el turno
            $consulta = "select * from turnos_reserva(".\Auth::user()->id_empresa."::integer, ".$request->id_linea."::integer, '".$request->hora_linea."'::character varying, ".\Auth::user()->id."::integer, ".$request->id_paciente_linea."::integer, ".$request->id_paciente_suma_linea."::integer, ".$request->dni_linea."::integer, ".$request->ficha_linea."::integer, '".$request->apellido_linea."'::character varying, '".$request->nombre_linea."'::character varying, ".$request->id_obra_social_linea."::integer, '".$request->nro_afiliado_linea."':: character varying, '".$request->nro_plan_linea."'::character varying, '".$request->celular_linea."'::character varying, '".$request->e_mail_linea."'::character varying, ".$request->id_pacientes_abonos_linea."::integer, '".$request->observacion_linea."'::character varying, 0::smallint)";
            $turnos_lineas = DB::select($consulta);

            // Parametros de envio de Email
            $parametros_generales = Parametros_GeneralesModel::select('envia_email_reserva', 'asunto_email_reserva', 'mensaje_email_reserva')
                ->where('id_empresa', '=', \Auth::user()->id_empresa)
                ->get();

            if ($parametros_generales[0]->envia_email_reserva == 1){
                $message_mail = $parametros_generales[0]->mensaje_email_reserva;
                $message_mail = str_replace('%FECHA%', $request->fecha_turno, $message_mail);
                $message_mail = str_replace('%HORA%', $request->hora_linea, $message_mail);
                $message_mail = str_replace('%PACIENTE%', $request->apellido_linea.' '.$request->nombre_linea, $message_mail);
                $message_mail = str_replace('%MEDICO%', $request->medico_turno, $message_mail);
                
                $this->enviar_mail_turno(1, $request->e_mail_linea, $message_mail, $parametros_generales[0]->asunto_email_reserva);
            }

            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function reservar_turno_fijos(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'apellido'=>'required',
            'nombre'=>'required',
            'dni'=>'required|not_in:0',
            'id_obra_social'=>'required|not_in:0'
        ];

        $messages = [
            'apellido.required'=>'El APELLIDO del paciente es obligatorio',
            'nombre.required' => 'El NOMBRE del paciente es obligatorio',
            'dni.required' => 'El DNI del paciente es obligatorio',
            'dni.not_in' => 'El DNI del paciente no puede ser CERO',
            'id_obra_social.not_in' => 'La Obra Social del paciente no puede ser CERO'
        ];
        $this->validate($request, $rules, $messages);

        try{
            //Inicio transaccion
            DB::beginTransaction();

            // EJECUTO CONSULTA
            $consulta = "select * from turnos_reserva_fijos(".\Auth::user()->id_empresa."::integer, '".$request->desde_fecha."'::date, '".$request->hasta_fecha."'::date, ".$request->id_medico."::integer, ".$request->id_especialidad."::integer, ".$request->lunes."::smallint, ".$request->martes."::smallint, ".$request->miercoles."::smallint, ".$request->jueves."::smallint, ".$request->viernes."::smallint, ".$request->sabado."::smallint, ".$request->domingo."::smallint, '".$request->hora."'::character varying, ".\Auth::user()->id."::integer, ".$request->id_paciente."::integer, ".$request->id_paciente_suma."::integer, ".$request->dni."::integer, ".$request->ficha."::integer, '".$request->apellido."'::character varying, '".$request->nombre."'::character varying, ".$request->id_obra_social."::integer, '".$request->nro_afiliado."':: character varying, '".$request->nro_plan."'::character varying, '".$request->celular."'::character varying, '".$request->e_mail."'::character varying, ".$request->id_pacientes_abonos."::integer, ".$request->id_obra_social_prestaciones."::integer, ".$request->id_obra_social_prestaciones_cantidad."::smallint, '".$request->observacion."'::character varying, ".$request->sobre_turno."::smallint) as (fecha date, hora character varying(5), medico character varying(200))";
            $turnos_lineas = DB::select($consulta);

             // ENVIA EMAIL SI CORRESPONDE
             $parametros_generales = Parametros_GeneralesModel::select('envia_email_reserva', 'asunto_email_reserva', 'mensaje_email_reserva')
                ->where('id_empresa', '=', \Auth::user()->id_empresa)
                ->get();

            if ($parametros_generales[0]->envia_email_reserva == 1) {
                $var_fecha_hora = chr(13);
                $var_medico = '';
                foreach ($turnos_lineas as $turnos) {
                    $var_fecha_hora = $var_fecha_hora . '*   ' . $turnos->fecha . ' (' . $turnos->hora . ' horas) ' .chr(13);
                    $var_medico = $turnos->medico;
                }

                $message_mail = $parametros_generales[0]->mensaje_email_reserva;
                $message_mail = str_replace('%FECHA%', $var_fecha_hora, $message_mail);
                $message_mail = str_replace('%HORA%', 'ESPECIFICADA', $message_mail); 
                $message_mail = str_replace('%PACIENTE%', $request->apellido.' '.$request->nombre, $message_mail); 
                $message_mail = str_replace('%MEDICO%', $var_medico, $message_mail);    
                
                $this->enviar_mail_turno(1, $request->e_mail, $message_mail, $parametros_generales[0]->asunto_email_reserva);
            }

            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function cancela_turno_fijos_select(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $select = TurnosModel::Join('turnos_lineas',function($join){
            $join->on('turnos.id_empresa','=','turnos_lineas.id_empresa')
                 ->on('turnos.id', '=', 'turnos_lineas.id_turno');
            })
            ->Join('medicos',function($join){
                $join->on('turnos.id_empresa','=','medicos.id_empresa')
                     ->on('turnos.id_medico', '=', 'medicos.id');
                })
                ->Join('especialidades',function($join){
                    $join->on('turnos.id_empresa','=','especialidades.id_empresa')
                         ->on('turnos.id_especialidad', '=', 'especialidades.id');
                    })
                ->Join('pacientes',function($join){
                    $join->on('turnos_lineas.id_empresa','=','pacientes.id_empresa')
                            ->on('turnos_lineas.id_paciente', '=', 'pacientes.id');
                    })
            ->selectraw("turnos_lineas.id, turnos.fecha, turnos_lineas.apellido, turnos_lineas.nombre, CONCAT(medicos.apellido, ' ', medicos.nombre) as medico, especialidades.descripcion as especialidad, turnos_lineas.hora, turnos_lineas.celular, turnos_lineas.e_mail, turnos_lineas.observacion, true::boolean as accion")
            ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('turnos_lineas.id_paciente', '=', $request->id_paciente)
            ->where('turnos_lineas.estado', '=', 2)
            ->whereraw("turnos.fecha between '".$request->desde_fecha."' and '".$request->hasta_fecha."' ")
            ->whereraw("turnos.id_medico = (case when ".$request->id_medico."=0 then turnos.id_medico else ".$request->id_medico." end)")
            ->whereraw("turnos.id_especialidad = (case when ".$request->id_especialidad."=0 then turnos.id_especialidad else ".$request->id_especialidad." end)")
            ->orderBy('turnos.fecha','asc')
            ->orderBy('turnos_lineas.hora','asc')

            ->get();  
            
            return [ 'select' => $select ];
    }

    public function cancela_turno_fijos(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        try{
            //Inicio transaccion
            DB::beginTransaction();

            // El nombre no es el de la base de datos sino del objeto en la vista
            $rules = [
                'id_paciente'=>'required|not_in:0'
            ];

            $messages = [
                'id_paciente.not_in' => 'Se debe ingresar el paciente!!!'
            ];
            $this->validate($request, $rules, $messages);

            $var_fecha_hora_medico = chr(13);
            $var_paciente = '';
            $var_e_mail = '';
            $turnos = $request->turnos; //Array de las lineas
            foreach ($turnos as $key => $value) {
                if ($value['accion'] == true) {
                    $consulta = "select * from turnos_cancela(".\Auth::user()->id_empresa."::integer, ".$value['id']."::integer, '".$value['hora']."'::character varying, ".\Auth::user()->id."::integer, ".$request->id_paciente."::integer, 0::smallint, '".$request->comentario."'::character varying)";
                    $turnos_lineas = DB::select($consulta);

                    $var_fecha_hora_medico = $var_fecha_hora_medico . '*   ' . $value['fecha'] . ' (' . $value['hora'] . ' horas) ' . $value['medico'] . chr(13);
                    $var_paciente = $value['apellido'] . ' ' . $value['nombre'];
                    $var_e_mail = $value['e_mail'];
                }
            }

            // ENVIA EMAIL SI CORRESPONDE
            $parametros_generales = Parametros_GeneralesModel::select('envia_email_cancela', 'asunto_email_cancela', 'mensaje_email_cancela')
                ->where('id_empresa', '=', \Auth::user()->id_empresa)
                ->get();

            if ($parametros_generales[0]->envia_email_cancela == 1) {
                $message_mail = $parametros_generales[0]->mensaje_email_cancela;
                $message_mail = str_replace('%FECHA%', $var_fecha_hora_medico, $message_mail);
                $message_mail = str_replace('%HORA%', 'ESPECIFICADA', $message_mail); 
                $message_mail = str_replace('%PACIENTE%', $var_paciente, $message_mail); 
                $message_mail = str_replace('%MEDICO%', 'ESPECIFICADO', $message_mail);    
                
                $this->enviar_mail_turno(2, $var_e_mail, $message_mail, $parametros_generales[0]->asunto_email_cancela);
            }
            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function asigna_turnos_abono_select(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $select = TurnosModel::Join('turnos_lineas',function($join){
                $join->on('turnos.id_empresa','=','turnos_lineas.id_empresa')
                    ->on('turnos.id', '=', 'turnos_lineas.id_turno');
            })
            ->Join('turnos_lineas_prestaciones',function($join){
                $join->on('turnos_lineas.id_empresa','=','turnos_lineas_prestaciones.id_empresa')
                    ->on('turnos_lineas.id', '=', 'turnos_lineas_prestaciones.id_turno_linea');
            })
            ->Join('medicos',function($join){
                $join->on('turnos.id_empresa','=','medicos.id_empresa')
                    ->on('turnos.id_medico', '=', 'medicos.id');
            })
            ->Join('especialidades',function($join){
                $join->on('turnos.id_empresa','=','especialidades.id_empresa')
                    ->on('turnos.id_especialidad', '=', 'especialidades.id');
            })
            ->selectraw("turnos_lineas.id, turnos_lineas_prestaciones.id as id_prestacion, turnos_lineas_prestaciones.id_obra_social_prestaciones, turnos.fecha, CONCAT(medicos.apellido, ' ', medicos.nombre) as medico, especialidades.descripcion as especialidad, turnos_lineas.hora, true::boolean as accion")
            ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('turnos_lineas.id_paciente', '=', $request->id_paciente)
            ->where('turnos_lineas.estado', '=', 4)
            ->where('turnos_lineas.id_pacientes_abonos_lineas', '=', 0)
            ->where('turnos_lineas_prestaciones.id_obra_social_prestaciones', '=', $request->id_prestacion)
            ->where('turnos_lineas.total', '=', 0)
            ->whereraw("turnos.fecha between '".$request->desde_fecha."' and '".$request->hasta_fecha."' ")
            ->whereraw("(select count(*) from turnos_lineas_prestaciones where turnos_lineas.id_empresa=turnos_lineas_prestaciones.id_empresa and turnos_lineas.id=turnos_lineas_prestaciones.id_turno_linea)=1")
            ->orderBy('turnos.fecha','asc')
            ->orderBy('turnos_lineas.hora','asc')

            ->get();  
            
            return [ 'select' => $select ];
    }

    public function asigna_turnos_abono(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        try{
            //Inicio transaccion
            DB::beginTransaction();

            // El nombre no es el de la base de datos sino del objeto en la vista
            $rules = [
                'id_paciente'=>'required|not_in:0',
                'id_obra_social'=>'required|not_in:0',
                'id_obra_social_prestacion'=>'required|not_in:0'
            ];

            $messages = [
                'id_paciente.not_in' => 'Se debe ingresar el paciente!!!'
            ];
            $this->validate($request, $rules, $messages);

            $turnos = $request->turnos; //Array de las lineas
            foreach ($turnos as $key => $value) {
                if ($value['accion'] == true) {
                    $consulta = "select * from turnos_linea_asigna_abonos(".\Auth::user()->id_empresa."::integer, ".$request->id_paciente."::integer, ".$request->id_paciente_abono_linea."::integer, ".$value['id']."::integer, ".$value['id_obra_social_prestaciones']."::integer, ".\Auth::user()->id.")";
                    $turnos_lineas = DB::select($consulta);
                }
            }

            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function finalizar_turno(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'id_obra_social_linea'=>'required|not_in:0'
        ];

        $messages = [
            'id_obra_social_linea.not_in' => 'La Obra Social del paciente no puede ser CERO'
        ];
        $this->validate($request, $rules, $messages);

        if (!$request->ajax()) return redirect('/');

        try{
            //Inicio transaccion
            DB::beginTransaction();

            // Contro de un turno finalizado por un profesional
            if ($request->user_id_rol == 3 && $request->user_medico_finaliza_turnos == 1 && $request->total_caja > 0 && $request->condicion_caja != 2) {
                throw new Exception('Los profesionales no pudes finalizar turnos que afecten cajas!!!');
            }

            // Elimna los las prestaciones del turno cuando lo reserva
            Turnos_Lineas_PrestacionesModel::where('id_empresa', '=', \Auth::user()->id_empresa)
                ->where('id_turno_linea', '=', $request->id_linea)
                ->delete();

            // Guardo las prestaciones si es un turno NORMAL
            $total_coseguro = 0;
            if ($request->tipo_turno_linea == 1) {
                // Guardo las prestaciones Nuevas
                $prestaciones = $request->prestataciones_linea; //Array de las lineas
                foreach ($prestaciones as $key => $value) {
                    $detalles = new Turnos_Lineas_PrestacionesModel;

                    $detalles->id_empresa = \Auth::user()->id_empresa;
                    $detalles->id_turno_linea = $request->id_linea;
                    $detalles->id_obra_social_prestaciones = $value['id'];
                    $detalles->cantidad = $value['cantidad'];
                    $detalles->coseguro = $value['coseguro'];
                    $detalles->total_sin_descuento = $value['total_sin_descuento'];
                    $detalles->tipo_descuento = $value['tipo_descuento'];
                    $detalles->descuento = $value['descuento'];
                    $detalles->total = $value['total'];
                    $detalles->turnos_reservados = $value['turnos_reservados'];
                    $detalles->observacion  = $this->if_null($value['observacion']);
                    $detalles->save();

                    $total_coseguro = $total_coseguro + $value['total'];
                }

                $request->id_pacientes_abonos_linea = 0;
            } else {
                $request->total_caja = 0;
            }

            $consulta = "select * from turnos_finaliza(".\Auth::user()->id_empresa."::integer, ".$request->id_linea."::integer, '".$request->hora_linea."'::character varying, ".\Auth::user()->id."::integer, ".$request->id_paciente_linea."::integer, ".$request->id_paciente_suma_linea."::integer, ".$request->id_obra_social_linea."::integer, '".$request->nro_afiliado_linea."':: character varying, '".$request->nro_plan_linea."'::character varying, ".$request->id_pacientes_abonos_linea."::integer, '".$request->observacion_linea."'::character varying, ".$request->descuento_recargo_linea."::smallint, ".$request->tipo_descuento_linea."::smallint, ".$request->descuento_linea."::numeric, ".$request->total_caja."::numeric, ".$request->inasistencia_linea."::smallint)";
            $turnos_lineas = DB::select($consulta);

            if ($request->total_caja > 0 && $request->inasistencia_linea == 0) {
                if ($request->condicion_caja==1) {
                    $request->entrega_caja = 0;
                }

                if ($request->condicion_caja==2) {
                    $request->efectivo_caja = 0;
                    $request->bancos_caja = 0;
                    $request->cheques_caja = 0;
                    $request->tarjetas_caja = 0;
                    $request->otros_caja = 0;
                    $request->entrega_caja = 0;

                    $request->efectivo_efectivo_caja = 0;
                    $request->efectivo_tarjeta_caja = 0;
                    $request->efectivo_bancos_caja = 0;
                    $request->efectivo_cheques_caja = 0;
                    $request->efectivo_otros_caja = 0;

                    $request->saldo_caja = $request->total_caja;
                }

                if ($request->tipo_movimiento_caja == 1) {
                    $movimiento_caja = new Movimientos_CajaModel;
                    $movimiento_caja->id_empresa = \Auth::user()->id_empresa;
                    $movimiento_caja->id_user = \Auth::user()->id;
                    $movimiento_caja->fecha = $request->fecha_turno;
                    $movimiento_caja->id_tipo_comprobante = $request->id_tipo_comprobante_caja;
                    $movimiento_caja->sucursal = $request->sucursal_caja;
                    $movimiento_caja->numero = $request->numero_caja;
                    $movimiento_caja->condicion = $request->condicion_caja;
                    $movimiento_caja->total_sin_descuento = $request->coseguro_linea;
                    $movimiento_caja->descuento_recargo = $request->descuento_recargo_linea;
                    $movimiento_caja->tipo_descuento = $request->tipo_descuento_linea;
                    $movimiento_caja->descuento = $request->descuento_linea;
                    $movimiento_caja->total = $request->total_caja;
                    $movimiento_caja->saldo = $request->saldo_caja;
                    $movimiento_caja->efectivo = $request->efectivo_caja;
                    $movimiento_caja->bancos = $request->bancos_caja;
                    $movimiento_caja->cheques = $request->cheques_caja;
                    $movimiento_caja->tarjetas = $request->tarjetas_caja;
                    $movimiento_caja->otros = $request->otros_caja;
                    $movimiento_caja->entrega = $request->entrega_caja;
                    $movimiento_caja->efectivo_efectivo = $request->efectivo_efectivo_caja;
                    $movimiento_caja->efectivo_tarjeta = $request->efectivo_tarjeta_caja;
                    $movimiento_caja->efectivo_bancos = $request->efectivo_bancos_caja;
                    $movimiento_caja->efectivo_cheques = $request->efectivo_cheques_caja;
                    $movimiento_caja->efectivo_otros = $request->efectivo_otros_caja;
                    $movimiento_caja->id_turno_linea = $request->id_linea;
                    $movimiento_caja->id_paciente = $request->id_paciente_linea;
                    $movimiento_caja->observacion = $this->if_null($request->observacion_linea);
                    
                    $movimiento_caja->save();
                } else {
                    // OBTENGO LOS DATOS DEL PACIENTE PARA INGRESAR LOS DATOS QUE CORRESPONDEN
                    $pacientes = PacientesModel::where('id_empresa', '=', \Auth::user()->id_empresa)
                    ->where('id', '=', $request->id_paciente_linea)
                    ->get();

                    $venta = new VentasModel;
                    $venta->id_empresa = \Auth::user()->id_empresa;
                    $venta->id_empresa_facturacion = $request->id_empresa_facturacion_caja;
                    $venta->id_user = \Auth::user()->id;
                    $venta->id_turno_linea = $request->id_linea;
                    $venta->fecha = $request->fecha_turno;
                    $venta->vencimiento =$request->fecha_turno;
                    $venta->tipo = 1;
                    $venta->id_paciente = $request->id_paciente_linea;
                    $venta->id_medico = 0;
                    $venta->id_obra_social = 0;
                    $venta->id_condicion_iva_empresa = $pacientes[0]->id_condicion_iva_empresa;
                    $venta->nombre = $pacientes[0]->apellido_nombre;
                    $venta->domicilio = $this->if_null($pacientes[0]->domicilio);
                    $venta->tipo_documento_afip = $request->tipo_documento_afip_caja;
                    $venta->cuit = $this->if_null($request->cuit_caja);
                    $venta->id_localidad = $pacientes[0]->id_localidad;
                    $venta->id_tipo_comprobante = $request->id_tipo_comprobante_caja;
                    $venta->id_tipo_comprobante_afip = $request->id_tipo_comprobante_afip_caja;
                    $venta->letra = $request->letra_caja;
                    $venta->sucursal = $request->sucursal_caja;
                    $venta->numero = $request->numero_caja;
                    $venta->condicion = $request->condicion_caja;
                    $venta->total_sin_descuento = $request->coseguro_linea;
                    $venta->descuento_recargo = $request->descuento_recargo_linea;
                    $venta->tipo_descuento = $request->tipo_descuento_linea;
                    $venta->descuento = $request->descuento_linea;
                    $venta->iva = $request->iva_caja;
                    $venta->gravado = $request->gravado_caja;
                    $venta->exento = $request->exento_caja;
                    $venta->total = $request->total_caja;
                    $venta->saldo = $request->saldo_caja;
                    $venta->efectivo = $request->efectivo_caja;
                    $venta->bancos = $request->bancos_caja;
                    $venta->cheques = $request->cheques_caja;
                    $venta->tarjetas = $request->tarjetas_caja;
                    $venta->otros = $request->otros_caja;
                    $venta->efectivo_efectivo = $request->efectivo_efectivo_caja;
                    $venta->efectivo_tarjeta = $request->efectivo_tarjeta_caja;
                    $venta->efectivo_bancos = $request->efectivo_bancos_caja;
                    $venta->efectivo_cheques = $request->efectivo_cheques_caja;
                    $venta->efectivo_otros = $request->efectivo_otros_caja;
                    $venta->entrega = $request->entrega_caja;
                    $venta->observacion = '';

                    $venta->save();

                    // Ventas lineas
                    $detallesVentas = new Ventas_LineasModel;
                    $detallesVentas->id_empresa  = \Auth::user()->id_empresa;
                    $detallesVentas->id_ventas   = $venta->id;
                    $detallesVentas->descripcion = $request->descripcion_linea_caja;
                    $detallesVentas->tasa_iva    = $request->iva_tasa_caja;
                    $detallesVentas->cantidad    = 1;
                    $detallesVentas->precio      = $request->total_caja;
                    $detallesVentas->iva         = $request->iva_caja;
                    $detallesVentas->gravado     = $request->gravado_caja;
                    $detallesVentas->exento      = $request->exento_caja;
                    $detallesVentas->total       = $request->total_caja;
                    $detallesVentas->save();

                    if ($request->iva_caja>0 || $request->gravado_caja>0){
                        $detallesVentas = new Ventas_IVAModel;
                        $detallesVentas->id_empresa  = \Auth::user()->id_empresa;
                        $detallesVentas->id_ventas   = $venta->id;
                        $detallesVentas->tasa_iva    = $request->iva_tasa_caja;
                        $detallesVentas->descripcion = $request->iva_descripcion_caja;
                        $detallesVentas->iva         = $request->iva_caja;
                        $detallesVentas->gravado     = $request->gravado_caja;
                        $detallesVentas->save();
                    }
                }


                // Guardo los movimientos de tarjetas
                if ($request->tipo_movimiento_caja == 1) {
                    $movTarjetas = $movimiento_caja->tarjetas;
                } else {
                    $movTarjetas = $venta->tarjetas;
                }

                if ($movTarjetas>0) {
                    $tarjetas = $request->movimientos_tarjetas;

                    if (count($tarjetas)<=0) {
                        throw new Exception('Se debe ingresar movimientos de tarjetas!!!');
                    }

                    $total_suma = 0;
                    foreach ($tarjetas as $key => $value) {
                        /*$rules = [
                            'id_tarjeta_credito' => 'required|not_in:0',
                            'id_tipo_comprobante' => 'required|not_in:0',
                            'sucursal' => 'required|not_in:0',
                            'numero' => 'required|not_in:0',
                            'lote' => 'required|not_in:0',
                            'cupon' => 'required|not_in:0',
                            'cuotas' => 'required|not_in:0',
                            'total'=>'numeric|required|not_in:0'
                        ];

                        $messages = [
                            'id_tarjeta_credito.not_in' => 'TARJETAS: El banco es obligatorio',
                            'id_tipo_comprobante.not_in' => 'TARJETAS: El comprobante es obligatorio',
                            'sucursal.not_in' => 'TARJETAS: La sucural es obligatorio',
                            'numero.not_in' => 'TARJETAS: La numero es obligatorio',
                            'lote.not_in' => 'TARJETAS: El lote es obligatorio',
                            'cupon.not_in' => 'TARJETAS: El cupon es obligatorio',
                            'cuotas.not_in' => 'TARJETAS: Las cuotas son obligatorias',
                            'total.not_in' => 'TARJETAS: El Total no puede ser CERO'
                        ];
                        $this->validate($request->movimientos_tarjetas, $rules, $messages);*/

                        $detalles_mc = new Tarjetas_Creditos_MovimientosModel;
                        $detalles_mc->id_user             = \Auth::user()->id;
                        $detalles_mc->id_empresa          = \Auth::user()->id_empresa;
                        $detalles_mc->id_tarjeta_credito  = $value['id_tarjeta_credito'];
                        $detalles_mc->fecha               = $request->fecha_turno;
                        $detalles_mc->fecha_caja          = $request->fecha_turno;
                        $detalles_mc->id_tipo_comprobante = $value['id_tipo_comprobante'];
                        $detalles_mc->sucursal            = $value['sucursal'];
                        $detalles_mc->numero              = $value['numero'];
                        $detalles_mc->lote                = $value['lote'];
                        $detalles_mc->cupon               = $value['cupon'];
                        $detalles_mc->cuotas              = $value['cuotas'];
                        $detalles_mc->total               = $value['total'];

                        if ($request->tipo_movimiento_caja == 1) {
                            $detalles_mc->id_movimiento_caja  = $movimiento_caja->id;
                        } else {
                            $detalles_mc->id_ventas = $venta->id;
                        }
                        
                        $detalles_mc->save();

                        $total_suma = $total_suma + $detalles_mc->total;
                    }

                    if ($movTarjetas != $total_suma) {
                        throw new Exception('El total de tarjetas ingresados no corresponde con el total de las cupones ingresados');
                    }
                }

                // Guardo los movimientos de bancos propios
                if ($request->tipo_movimiento_caja == 1) {
                    $movBancosPropios = $movimiento_caja->bancos;
                } else {
                    $movBancosPropios = $venta->bancos;
                }

                if ($movBancosPropios>0) {
                    $bancos_propios = $request->movimientos_bancos_propios;

                    if (count($bancos_propios)<=0) {
                        throw new Exception('Se debe ingresar movimientos de bancos propios!!!');
                    }

                    $total_suma = 0;
                    foreach ($bancos_propios as $key => $value) {
                        /*$rules = [
                            'id_banco_propio'.$key => 'required|not_in:0',
                            'id_tipo_comprobante'.$key => 'required|not_in:0',
                            'sucursal'.$key => 'required|not_in:0',
                            'numero'.$key => 'required|not_in:0',
                            'total'=>'numeric|required|not_in:0'
                        ];

                        $messages = [
                            'id_banco_propio'.$key.'.not_in' => 'BANCOS PROPIOS: El banco es obligatorio',
                            'id_tipo_comprobante'.$key.'.not_in' => 'BANCOS PROPIOS: El comprobante es obligatorio',
                            'sucursal'.$key.'.not_in' => 'BANCOS PROPIOS: La sucural es obligatorio',
                            'numero'.$key.'.not_in' => 'BANCOS PROPIOS: La numero es obligatorio',
                            'total'.$key.'.not_in' => 'BANCOS PROPIOS: El Total no puede ser CERO'
                        ];
                        $this->validate($request, $rules, $messages);*/

                        $detalles_mc = new Bancos_Propios_MovimientosModel;
                        $detalles_mc->id_user             = \Auth::user()->id;
                        $detalles_mc->id_empresa          = \Auth::user()->id_empresa;
                        $detalles_mc->id_banco_propio     = $value['id_banco_propio'];
                        $detalles_mc->fecha               = $request->fecha_turno;
                        $detalles_mc->fecha_caja          = $request->fecha_turno;
                        $detalles_mc->id_tipo_comprobante = $value['id_tipo_comprobante'];
                        $detalles_mc->sucursal            = $value['sucursal'];
                        $detalles_mc->numero              = $value['numero'];
                        $detalles_mc->total               = $value['total'];

                        if ($request->tipo_movimiento_caja == 1) {
                            $detalles_mc->id_movimiento_caja  = $movimiento_caja->id;
                        } else {
                            $detalles_mc->id_ventas = $venta->id;
                        }

                        $detalles_mc->save();

                        $total_suma = $total_suma + $detalles_mc->total;
                    }

                    if ($movBancosPropios != $total_suma) {
                        throw new Exception('El total de bancos ingresados no corresponde con el total de las movimientos ingresados');
                    }
                }

                // movimientos de cheques de terceros
                if ($request->tipo_movimiento_caja == 1) {
                    $movChequesTerceros = $movimiento_caja->cheques;
                } else {
                    $movChequesTerceros = $venta->cheques;
                }

                if ($movChequesTerceros>0) {
                    $cheques_terceros = $request->movimientos_cheques_terceros;

                    if (count($cheques_terceros)<=0) {
                        throw new Exception('Se debe ingresar movimientos de Cheques!!!');
                    }
                    
                    $total_suma = 0;
                    foreach ($cheques_terceros as $key => $value) {
                        /*$rules = [
                            'fecha'.$key => 'required',
                            'fecha_cobro'.$key => 'required',
                            'titular'.$key =>'required',
                            'cuit_titular'.$key =>'required',
                            'numero'.$key =>'required|numeric',
                            'numero_cuenta'.$key =>'required',
                            'total'.$key =>'numeric|required|not_in:0'
                        ];

                        $messages = [
                            'fecha'.$key.'.required'=>'CHEQUES: La Fecha de emision es obligatoria',
                            'fecha_cobro'.$key.'.required'=>'CHEQUES: La Fecha de cobro es obligatoria',
                            'titular'.$key.'.required'=>'CHEQUES: Es necesario que ingrese el titular del cheque',
                            'cuit_titular'.$key.'.required'=>'CHEQUES: Es necesario que ingrese el CUIT del titular del cheque',
                            'numero'.$key.'.required'=>'CHEQUES: El Nº de cheque es obligatorio',
                            'total'.$key.'.not_in' => 'CHEQUES: El Total no puede ser CERO'
                        ];
                        $this->validate($request, $rules, $messages);*/

                        $detalles_mc = new Cheques_TercerosModel;
                        $detalles_mc->id_user                     = \Auth::user()->id;
                        $detalles_mc->id_empresa                  = \Auth::user()->id_empresa;
                        $detalles_mc->id_banco_sucursal           = $value['id_banco_sucursal'];
                        $detalles_mc->fecha                       = $value['fecha'];
                        $detalles_mc->fecha_caja                  = $request->fecha_turno;
                        $detalles_mc->fecha_cobro                 = $value['fecha_cobro'];
                        $detalles_mc->echeq                       = $value['echeq'];
                        $detalles_mc->echeq_numero                = $this->if_null($value['echeq_numero']);
                        $detalles_mc->titular                     = $value['titular'];
                        $detalles_mc->cuit_titular                = $value['cuit_titular'];
                        $detalles_mc->numero                      = $value['numero'];
                        $detalles_mc->numero_cuenta               = $value['numero_cuenta'];
                        $detalles_mc->total                       = $value['total'];

                        if ($request->tipo_movimiento_caja == 1) {
                            $detalles_mc->ingreso_id_movimientos_caja = $movimiento_caja->id;
                        } else {
                            $detalles_mc->ingreso_id_ventas = $venta->id;
                        }
                        
                        $detalles_mc->save();

                        $total_suma = $total_suma + $detalles_mc->total;
                    }

                    if ($movChequesTerceros != $total_suma) {
                        throw new Exception('El total de cheques ingresados no corresponde con el total de las movimientos ingresados');
                    }
                }
            }

            /////////////////////
            // LOG DE USUARIOS //
            /////////////////////
            $log_users = new Users_Log_AccionesModel;
            $log_users->id_empresa = \Auth::user()->id_empresa;
            $log_users->id_user = \Auth::user()->id;
            $log_users->tabla = 'turnos_lineas';
            $log_users->id_tabla = $request->id_linea;


            if ($request->total_caja > 0 && $request->inasistencia_linea == 0) {
                if ($request->condicion_caja==1) {
                    if ($request->tipo_forma_pago == 1) {
                        if ($request->tipo_movimiento_caja == 1) {
                            $log_users->accion = 'FINALIZA TURNO ('.$request->especialidad_medico_linea.'), hora: '.$request->hora_linea.', Paciente: '.$request->paciente_linea.', MOVIMIENTO DE CAJA SUCURSAL Nro.: SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO $'.$request->total_caja.': EFECTIVO $'.$request->efectivo_efectivo_caja.' TARJETAS $'.$request->efectivo_tarjeta_caja.' BANCOS $'.$request->efectivo_bancos_caja.' CHEQUES $'.$request->efectivo_cheques_caja.' OTROS $'.$request->efectivo_otros_caja.')';
                        } else {
                            $log_users->accion = 'FINALIZA TURNO ('.$request->especialidad_medico_linea.'), hora: '.$request->hora_linea.', Paciente: '.$request->paciente_linea.', MOVIMIENTO DE VENTA Nro.: LETRA '.$request->letra_caja.' SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO $'.$request->total_caja.': EFECTIVO $'.$request->efectivo_efectivo_caja.' TARJETAS $'.$request->efectivo_tarjeta_caja.' BANCOS $'.$request->efectivo_bancos_caja.' CHEQUES $'.$request->efectivo_cheques_caja.' OTROS $'.$request->efectivo_otros_caja.')';
                        }
                    } else {
                        if ($request->tipo_movimiento_caja == 1) {
                            $log_users->accion = 'FINALIZA TURNO ('.$request->especialidad_medico_linea.'), hora: '.$request->hora_linea.', Paciente: '.$request->paciente_linea.', MOVIMIENTO DE CAJA SUCURSAL Nro.: SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO $'.$request->total_caja.': EFECTIVO $'.$request->efectivo_caja.' TARJETAS $'.$request->tarjetas_caja.' BANCOS $'.$request->bancos_caja.' CHEQUES $'.$request->cheques_caja.' OTROS $'.$request->otros_caja.')';
                        } else {
                            $log_users->accion = 'FINALIZA TURNO ('.$request->especialidad_medico_linea.'), hora: '.$request->hora_linea.', Paciente: '.$request->paciente_linea.', MOVIMIENTO DE VENTA SUCURSAL Nro.: LETRA '.$request->letra_caja.' SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO $'.$request->total_caja.': EFECTIVO $'.$request->efectivo_caja.' TARJETAS $'.$request->tarjetas_caja.' BANCOS $'.$request->bancos_caja.' CHEQUES $'.$request->cheques_caja.' OTROS $'.$request->otros_caja.')';
                        }
                    }
                } else {
                    if ($request->condicion_caja==2) {
                        if ($request->tipo_movimiento_caja == 1) {
                            $log_users->accion = 'FINALIZA TURNO ('.$request->especialidad_medico_linea.'), hora: '.$request->hora_linea.', Paciente: '.$request->paciente_linea.', MOVIMIENTO DE CAJA SUCURSAL Nro.: SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CUENTA CORRIENTE $'.$request->total_caja.')';
                        } else {
                            $log_users->accion = 'FINALIZA TURNO ('.$request->especialidad_medico_linea.'), hora: '.$request->hora_linea.', Paciente: '.$request->paciente_linea.', MOVIMIENTO DE CAJA VENTA Nro.: LETRA '.$request->letra_caja.' SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CUENTA CORRIENTE $'.$request->total_caja.')';
                        }
                    } else {
                        if ($request->tipo_forma_pago == 1) {
                            if ($request->tipo_movimiento_caja == 1) {
                                $log_users->accion = 'FINALIZA TURNO ('.$request->especialidad_medico_linea.'), hora: '.$request->hora_linea.', Paciente: '.$request->paciente_linea.', MOVIMIENTO DE CAJA SUCURSAL Nro.: SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO CON ENTREGA $'.$request->total_caja.': SALDO $'.$request->entrega_caja.': EFECTIVO $'.$request->efectivo_efectivo_caja.' TARJETAS $'.$request->efectivo_tarjeta_caja.' BANCOS $'.$request->efectivo_bancos_caja.' CHEQUES $'.$request->efectivo_cheques_caja.' OTROS $'.$request->efectivo_otros_caja.')';
                            } else {
                                $log_users->accion = 'FINALIZA TURNO ('.$request->especialidad_medico_linea.'), hora: '.$request->hora_linea.', Paciente: '.$request->paciente_linea.', MOVIMIENTO DE VENTA Nro.: LETRA '.$request->letra_caja.' SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO CON ENTREGA $'.$request->total_caja.': SALDO $'.$request->entrega_caja.': EFECTIVO $'.$request->efectivo_efectivo_caja.' TARJETAS $'.$request->efectivo_tarjeta_caja.' BANCOS $'.$request->efectivo_bancos_caja.' CHEQUES $'.$request->efectivo_cheques_caja.' OTROS $'.$request->efectivo_otros_caja.')';
                            }
                        } else {
                            if ($request->tipo_movimiento_caja == 1) {
                                $log_users->accion = 'FINALIZA TURNO ('.$request->especialidad_medico_linea.'), hora: '.$request->hora_linea.', Paciente: '.$request->paciente_linea.', MOVIMIENTO DE CAJA SUCURSAL Nro.: SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO CON ENTREGA $'.$request->total_caja.': SALDO $'.$request->entrega_caja.': EFECTIVO $'.$request->efectivo_caja.' TARJETAS $'.$request->tarjetas_caja.' BANCOS $'.$request->bancos_caja.' CHEQUES $'.$request->cheques_caja.' OTROS $'.$request->otros_caja.')';
                            } else {
                                $log_users->accion = 'FINALIZA TURNO ('.$request->especialidad_medico_linea.'), hora: '.$request->hora_linea.', Paciente: '.$request->paciente_linea.', MOVIMIENTO DE VENTA SUCURSAL Nro.: LETRA '.$request->letra_caja.' SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO CON ENTREGA $'.$request->total_caja.': SALDO $'.$request->entrega_caja.': EFECTIVO $'.$request->efectivo_caja.' TARJETAS $'.$request->tarjetas_caja.' BANCOS $'.$request->bancos_caja.' CHEQUES $'.$request->cheques_caja.' OTROS $'.$request->otros_caja.')';
                            }
                        }
                    }
                }
            } else {
                $log_users->accion = 'FINALIZA TURNO ('.$request->especialidad_medico_linea.'), hora: '.$request->hora_linea.', Paciente: '.$request->paciente_linea.', SIN MOVIMIENTOS DE CAJA';
            }
            $log_users->save();

            DB::commit();

            if ($request->tipo_movimiento_caja == 1){
                return ['id_venta' => 0];
            } else {
                return ['id_venta' => $venta->id];
            }
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function finalizar_turno_espera(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        // Update
        $table = Turnos_LineasModel::findOrFail($request->id);  
        $table->espera = 2;
        $table->save();
    }
    
    public function nuevas_prestaciones_turno_finalizado(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        try{
            //Inicio transaccion
            DB::beginTransaction();

            // Contro de un turno finalizado por un profesional
            if ($request->user_id_rol == 3 && $request->total_caja > 0 && $request->condicion_caja != 2) {
                throw new Exception('Los profesionales no pudes finalizar turnos que afecten cajas!!!');
            }

            // Guardo las prestaciones si es un turno NORMAL
            $total_coseguro = 0;
            // Guardo las prestaciones Nuevas
            $prestaciones = $request->prestataciones_linea; //Array de las lineas
            foreach ($prestaciones as $key => $value) {
                $detalles = new Turnos_Lineas_PrestacionesModel;

                $detalles->id_empresa = \Auth::user()->id_empresa;
                $detalles->id_turno_linea = $request->id_linea;
                $detalles->id_obra_social_prestaciones = $value['id'];
                $detalles->cantidad = $value['cantidad'];
                $detalles->coseguro = $value['coseguro'];
                $detalles->total_sin_descuento = $value['total_sin_descuento'];
                $detalles->tipo_descuento = $value['tipo_descuento'];
                $detalles->descuento = $value['descuento'];
                $detalles->total = $value['total'];
                $detalles->turnos_reservados = $value['turnos_reservados'];
                $detalles->observacion  = $this->if_null($value['observacion']);
                $detalles->original  = 1;
                $detalles->save();

                $total_coseguro = $total_coseguro + $value['total'];
            }

            if ($request->total_caja > 0) {
                if ($request->condicion_caja==1) {
                    $request->entrega_caja = 0;
                }

                if ($request->condicion_caja==2) {
                    $request->efectivo_caja = 0;
                    $request->bancos_caja = 0;
                    $request->cheques_caja = 0;
                    $request->tarjetas_caja = 0;
                    $request->otros_caja = 0;
                    $request->entrega_caja = 0;

                    $request->efectivo_efectivo_caja = 0;
                    $request->efectivo_tarjeta_caja = 0;
                    $request->efectivo_bancos_caja = 0;
                    $request->efectivo_cheques_caja = 0;
                    $request->efectivo_otros_caja = 0;

                    $request->saldo_caja = $request->total_caja;
                }

                if ($request->tipo_movimiento_caja == 1) {
                    $movimiento_caja = new Movimientos_CajaModel;
                    $movimiento_caja->id_empresa = \Auth::user()->id_empresa;
                    $movimiento_caja->id_user = \Auth::user()->id;
                    $movimiento_caja->fecha = $request->fecha_turno;
                    $movimiento_caja->id_tipo_comprobante = $request->id_tipo_comprobante_caja;
                    $movimiento_caja->sucursal = $request->sucursal_caja;
                    $movimiento_caja->numero = $request->numero_caja;
                    $movimiento_caja->condicion = $request->condicion_caja;
                    $movimiento_caja->total_sin_descuento = $request->coseguro_linea;
                    $movimiento_caja->descuento_recargo = $request->descuento_recargo_linea;
                    $movimiento_caja->tipo_descuento = $request->tipo_descuento_linea;
                    $movimiento_caja->descuento = $request->descuento_linea;
                    $movimiento_caja->total = $request->total_caja;
                    $movimiento_caja->saldo = $request->saldo_caja;
                    $movimiento_caja->efectivo = $request->efectivo_caja;
                    $movimiento_caja->bancos = $request->bancos_caja;
                    $movimiento_caja->cheques = $request->cheques_caja;
                    $movimiento_caja->tarjetas = $request->tarjetas_caja;
                    $movimiento_caja->otros = $request->otros_caja;
                    $movimiento_caja->entrega = $request->entrega_caja;
                    $movimiento_caja->efectivo_efectivo = $request->efectivo_efectivo_caja;
                    $movimiento_caja->efectivo_tarjeta = $request->efectivo_tarjeta_caja;
                    $movimiento_caja->efectivo_bancos = $request->efectivo_bancos_caja;
                    $movimiento_caja->efectivo_cheques = $request->efectivo_cheques_caja;
                    $movimiento_caja->efectivo_otros = $request->efectivo_otros_caja;
                    $movimiento_caja->id_turno_linea = $request->id_linea;
                    $movimiento_caja->id_paciente = $request->id_paciente_linea;
                    $movimiento_caja->observacion = $this->if_null($request->observacion_linea);
                    
                    $movimiento_caja->save();
                } else {
                    // OBTENGO LOS DATOS DEL PACIENTE PARA INGRESAR LOS DATOS QUE CORRESPONDEN
                    $pacientes = PacientesModel::where('id_empresa', '=', \Auth::user()->id_empresa)
                    ->where('id', '=', $request->id_paciente_linea)
                    ->get();

                    $venta = new VentasModel;
                    $venta->id_empresa = \Auth::user()->id_empresa;
                    $venta->id_empresa_facturacion = $request->id_empresa_facturacion_caja;
                    $venta->id_user = \Auth::user()->id;
                    $venta->id_turno_linea = $request->id_linea;
                    $venta->fecha = $request->fecha_turno;
                    $venta->vencimiento =$request->fecha_turno;
                    $venta->tipo = 1;
                    $venta->id_paciente = $request->id_paciente_linea;
                    $venta->id_medico = 0;
                    $venta->id_obra_social = 0;
                    $venta->id_condicion_iva_empresa = $pacientes[0]->id_condicion_iva_empresa;
                    $venta->nombre = $pacientes[0]->apellido_nombre;
                    $venta->domicilio = $this->if_null($pacientes[0]->domicilio);
                    $venta->tipo_documento_afip = $request->tipo_documento_afip_caja;
                    $venta->cuit = $this->if_null($request->cuit_caja);
                    $venta->id_localidad = $pacientes[0]->id_localidad;
                    $venta->id_tipo_comprobante = $request->id_tipo_comprobante_caja;
                    $venta->id_tipo_comprobante_afip = $request->id_tipo_comprobante_afip_caja;
                    $venta->letra = $request->letra_caja;
                    $venta->sucursal = $request->sucursal_caja;
                    $venta->numero = $request->numero_caja;
                    $venta->condicion = $request->condicion_caja;
                    $venta->total_sin_descuento = $request->coseguro_linea;
                    $venta->descuento_recargo = $request->descuento_recargo_linea;
                    $venta->tipo_descuento = $request->tipo_descuento_linea;
                    $venta->descuento = $request->descuento_linea;
                    $venta->iva = $request->iva_caja;
                    $venta->gravado = $request->gravado_caja;
                    $venta->exento = $request->exento_caja;
                    $venta->total = $request->total_caja;
                    $venta->saldo = $request->saldo_caja;
                    $venta->efectivo = $request->efectivo_caja;
                    $venta->bancos = $request->bancos_caja;
                    $venta->cheques = $request->cheques_caja;
                    $venta->tarjetas = $request->tarjetas_caja;
                    $venta->otros = $request->otros_caja;
                    $venta->efectivo_efectivo = $request->efectivo_efectivo_caja;
                    $venta->efectivo_tarjeta = $request->efectivo_tarjeta_caja;
                    $venta->efectivo_bancos = $request->efectivo_bancos_caja;
                    $venta->efectivo_cheques = $request->efectivo_cheques_caja;
                    $venta->efectivo_otros = $request->efectivo_otros_caja;
                    $venta->entrega = $request->entrega_caja;
                    $venta->observacion = '';

                    $venta->save();

                    // Ventas lineas
                    $detallesVentas = new Ventas_LineasModel;
                    $detallesVentas->id_empresa  = \Auth::user()->id_empresa;
                    $detallesVentas->id_ventas   = $venta->id;
                    $detallesVentas->descripcion = $request->descripcion_linea_caja;
                    $detallesVentas->tasa_iva    = $request->iva_tasa_caja;
                    $detallesVentas->cantidad    = 1;
                    $detallesVentas->precio      = $request->total_caja;
                    $detallesVentas->iva         = $request->iva_caja;
                    $detallesVentas->gravado     = $request->gravado_caja;
                    $detallesVentas->exento      = $request->exento_caja;
                    $detallesVentas->total       = $request->total_caja;
                    $detallesVentas->save();

                    if ($request->iva_caja>0 || $request->gravado_caja>0){
                        $detallesVentas = new Ventas_IVAModel;
                        $detallesVentas->id_empresa  = \Auth::user()->id_empresa;
                        $detallesVentas->id_ventas   = $venta->id;
                        $detallesVentas->tasa_iva    = $request->iva_tasa_caja;
                        $detallesVentas->descripcion = $request->iva_descripcion_caja;
                        $detallesVentas->iva         = $request->iva_caja;
                        $detallesVentas->gravado     = $request->gravado_caja;
                        $detallesVentas->save();
                    }
                }

                // Guardo los movimientos de tarjetas
                if ($request->tipo_movimiento_caja == 1) {
                    $movTarjetas = $movimiento_caja->tarjetas;
                } else {
                    $movTarjetas = $venta->tarjetas;
                }

                if ($movTarjetas>0) {
                    $tarjetas = $request->movimientos_tarjetas;

                    if (count($tarjetas)<=0) {
                        throw new Exception('Se debe ingresar movimientos de tarjetas!!!');
                    }

                    $total_suma = 0;
                    foreach ($tarjetas as $key => $value) {
                        /*$rules = [
                            'id_tarjeta_credito'.$key => 'required|not_in:0',
                            'id_tipo_comprobante'.$key => 'required|not_in:0',
                            'sucursal'.$key => 'required|not_in:0',
                            'numero'.$key => 'required|not_in:0',
                            'lote'.$key => 'required|not_in:0',
                            'cupon'.$key => 'required|not_in:0',
                            'cuotas'.$key => 'required|not_in:0',
                            'total'=>'numeric|required|not_in:0'
                        ];

                        $messages = [
                            'id_tarjeta_credito'.$key.'.not_in' => 'TARJETAS: El banco es obligatorio',
                            'id_tipo_comprobante'.$key.'.not_in' => 'TARJETAS: El comprobante es obligatorio',
                            'sucursal'.$key.'.not_in' => 'TARJETAS: La sucural es obligatorio',
                            'numero'.$key.'.not_in' => 'TARJETAS: La numero es obligatorio',
                            'lote'.$key.'.not_in' => 'TARJETAS: El lote es obligatorio',
                            'cupon'.$key.'.not_in' => 'TARJETAS: El cupon es obligatorio',
                            'cuotas'.$key.'.not_in' => 'TARJETAS: Las cuotas son obligatorias',
                            'total'.$key.'.not_in' => 'TARJETAS: El Total no puede ser CERO'
                        ];
                        $this->validate($request, $rules, $messages);*/

                        $detalles_mc = new Tarjetas_Creditos_MovimientosModel;
                        $detalles_mc->id_user             = \Auth::user()->id;
                        $detalles_mc->id_empresa          = \Auth::user()->id_empresa;
                        $detalles_mc->id_tarjeta_credito  = $value['id_tarjeta_credito'];
                        $detalles_mc->fecha               = $request->fecha_turno;
                        $detalles_mc->fecha_caja          = $request->fecha_turno;
                        $detalles_mc->id_tipo_comprobante = $value['id_tipo_comprobante'];
                        $detalles_mc->sucursal            = $value['sucursal'];
                        $detalles_mc->numero              = $value['numero'];
                        $detalles_mc->lote                = $value['lote'];
                        $detalles_mc->cupon               = $value['cupon'];
                        $detalles_mc->cuotas              = $value['cuotas'];
                        $detalles_mc->total               = $value['total'];

                        if ($request->tipo_movimiento_caja == 1) {
                            $detalles_mc->id_movimiento_caja  = $movimiento_caja->id;
                        } else {
                            $detalles_mc->id_ventas = $venta->id;
                        }

                        $detalles_mc->save();

                        $total_suma = $total_suma + $detalles_mc->total;
                    }

                    if ($movTarjetas != $total_suma) {
                        throw new Exception('El total de tarjetas ingresados no corresponde con el total de las cupones ingresados');
                    }
                }

                // Guardo los movimientos de bancos propios
                if ($request->tipo_movimiento_caja == 1) {
                    $movBancosPropios = $movimiento_caja->bancos;
                } else {
                    $movBancosPropios = $venta->bancos;
                }
                if ($movBancosPropios>0) {
                    $bancos_propios = $request->movimientos_bancos_propios;

                    if (count($bancos_propios)<=0) {
                        throw new Exception('Se debe ingresar movimientos de bancos propios!!!');
                    }

                    $total_suma = 0;
                    foreach ($bancos_propios as $key => $value) {
                        /*$rules = [
                            'id_banco_propio'.$key => 'required|not_in:0',
                            'id_tipo_comprobante'.$key => 'required|not_in:0',
                            'sucursal'.$key => 'required|not_in:0',
                            'numero'.$key => 'required|not_in:0',
                            'total'=>'numeric|required|not_in:0'
                        ];

                        $messages = [
                            'id_banco_propio'.$key.'.not_in' => 'BANCOS PROPIOS: El banco es obligatorio',
                            'id_tipo_comprobante'.$key.'.not_in' => 'BANCOS PROPIOS: El comprobante es obligatorio',
                            'sucursal'.$key.'.not_in' => 'BANCOS PROPIOS: La sucural es obligatorio',
                            'numero'.$key.'.not_in' => 'BANCOS PROPIOS: La numero es obligatorio',
                            'total'.$key.'.not_in' => 'BANCOS PROPIOS: El Total no puede ser CERO'
                        ];
                        $this->validate($request, $rules, $messages);*/

                        $detalles_mc = new Bancos_Propios_MovimientosModel;
                        $detalles_mc->id_user             = \Auth::user()->id;
                        $detalles_mc->id_empresa          = \Auth::user()->id_empresa;
                        $detalles_mc->id_banco_propio     = $value['id_banco_propio'];
                        $detalles_mc->fecha               = $request->fecha_turno;
                        $detalles_mc->fecha_caja          = $request->fecha_turno;
                        $detalles_mc->id_tipo_comprobante = $value['id_tipo_comprobante'];
                        $detalles_mc->sucursal            = $value['sucursal'];
                        $detalles_mc->numero              = $value['numero'];
                        $detalles_mc->total               = $value['total'];
                        
                        if ($request->tipo_movimiento_caja == 1) {
                            $detalles_mc->id_movimiento_caja  = $movimiento_caja->id;
                        } else {
                            $detalles_mc->id_ventas = $venta->id;
                        }

                        $detalles_mc->save();

                        $total_suma = $total_suma + $detalles_mc->total;
                    }

                    if ($movBancosPropios != $total_suma) {
                        throw new Exception('El total de bancos ingresados no corresponde con el total de las movimientos ingresados');
                    }
                }

                // movimientos de cheques de terceros
                if ($request->tipo_movimiento_caja == 1) {
                    $movChequesTerceros = $movimiento_caja->cheques;
                } else {
                    $movChequesTerceros = $venta->cheques;
                }
                if ($movChequesTerceros>0) {
                    $cheques_terceros = $request->movimientos_cheques_terceros;

                    if (count($cheques_terceros)<=0) {
                        throw new Exception('Se debe ingresar movimientos de Cheques!!!');
                    }
                    
                    $total_suma = 0;
                    foreach ($cheques_terceros as $key => $value) {
                        /*$rules = [
                            'fecha'.$key => 'required',
                            'fecha_cobro'.$key => 'required',
                            'titular'.$key =>'required',
                            'cuit_titular'.$key =>'required',
                            'numero'.$key =>'required|numeric',
                            'numero_cuenta'.$key =>'required',
                            'total'.$key =>'numeric|required|not_in:0'
                        ];

                        $messages = [
                            'fecha'.$key.'.required'=>'CHEQUES: La Fecha de emision es obligatoria',
                            'fecha_cobro'.$key.'.required'=>'CHEQUES: La Fecha de cobro es obligatoria',
                            'titular'.$key.'.required'=>'CHEQUES: Es necesario que ingrese el titular del cheque',
                            'cuit_titular'.$key.'.required'=>'CHEQUES: Es necesario que ingrese el CUIT del titular del cheque',
                            'numero'.$key.'.required'=>'CHEQUES: El Nº de cheque es obligatorio',
                            'total'.$key.'.not_in' => 'CHEQUES: El Total no puede ser CERO'
                        ];
                        $this->validate($request, $rules, $messages);*/

                        $detalles_mc = new Cheques_TercerosModel;
                        $detalles_mc->id_user                     = \Auth::user()->id;
                        $detalles_mc->id_empresa                  = \Auth::user()->id_empresa;
                        $detalles_mc->id_banco_sucursal           = $value['id_banco_sucursal'];
                        $detalles_mc->fecha                       = $value['fecha'];
                        $detalles_mc->fecha_caja                  = $request->fecha_turno;
                        $detalles_mc->fecha_cobro                 = $value['fecha_cobro'];
                        $detalles_mc->echeq                       = $value['echeq'];
                        $detalles_mc->echeq_numero                = $this->if_null($value['echeq_numero']);
                        $detalles_mc->titular                     = $value['titular'];
                        $detalles_mc->cuit_titular                = $value['cuit_titular'];
                        $detalles_mc->numero                      = $value['numero'];
                        $detalles_mc->numero_cuenta               = $value['numero_cuenta'];
                        $detalles_mc->total                       = $value['total'];
                        
                        if ($request->tipo_movimiento_caja == 1) {
                            $detalles_mc->ingreso_id_movimientos_caja = $movimiento_caja->id;
                        } else {
                            $detalles_mc->ingreso_id_ventas = $venta->id;
                        }

                        $detalles_mc->save();

                        $total_suma = $total_suma + $detalles_mc->total;
                    }

                    if ($movChequesTerceros != $total_suma) {
                        throw new Exception('El total de cheques ingresados no corresponde con el total de las movimientos ingresados');
                    }
                }
            }

            /////////////////////
            // LOG DE USUARIOS //
            /////////////////////
            $log_users = new Users_Log_AccionesModel;
            $log_users->id_empresa = \Auth::user()->id_empresa;
            $log_users->id_user = \Auth::user()->id;
            $log_users->tabla = 'turnos_lineas';
            $log_users->id_tabla = $request->id_linea;


            if ($request->total_caja > 0) {
                if ($request->condicion_caja==1) {
                    if ($request->tipo_forma_pago == 1) {
                        if ($request->tipo_movimiento_caja == 1) {
                            $log_users->accion = 'AGREGA NUEVAS PRESTACIONES A TURNO FINALIZADO ('.$request->especialidad_medico_linea.'), hora: '.$request->hora_linea.', Paciente: '.$request->paciente_linea.', MOVIMIENTO DE CAJA SUCURSAL Nro.: SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO $'.$request->total_caja.': EFECTIVO $'.$request->efectivo_efectivo_caja.' TARJETAS $'.$request->efectivo_tarjeta_caja.' BANCOS $'.$request->efectivo_bancos_caja.' CHEQUES $'.$request->efectivo_cheques_caja.' OTROS $'.$request->efectivo_otros_caja.')';
                        } else {
                            $log_users->accion = 'AGREGA NUEVAS PRESTACIONES A TURNO FINALIZADO ('.$request->especialidad_medico_linea.'), hora: '.$request->hora_linea.', Paciente: '.$request->paciente_linea.', MOVIMIENTO DE VENTA SUCURSAL Nro.: LETRA '.$request->letra_caja.' SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO $'.$request->total_caja.': EFECTIVO $'.$request->efectivo_efectivo_caja.' TARJETAS $'.$request->efectivo_tarjeta_caja.' BANCOS $'.$request->efectivo_bancos_caja.' CHEQUES $'.$request->efectivo_cheques_caja.' OTROS $'.$request->efectivo_otros_caja.')';
                        }
                    } else {
                        if ($request->tipo_movimiento_caja == 1) {
                            $log_users->accion = 'AGREGA NUEVAS PRESTACIONES A TURNO FINALIZADO ('.$request->especialidad_medico_linea.'), hora: '.$request->hora_linea.', Paciente: '.$request->paciente_linea.', MOVIMIENTO DE CAJA SUCURSAL Nro.: SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO $'.$request->total_caja.': EFECTIVO $'.$request->efectivo_caja.' TARJETAS $'.$request->tarjetas_caja.' BANCOS $'.$request->bancos_caja.' CHEQUES $'.$request->cheques_caja.' OTROS $'.$request->otros_caja.')';
                        } else {
                            $log_users->accion = 'AGREGA NUEVAS PRESTACIONES A TURNO FINALIZADO ('.$request->especialidad_medico_linea.'), hora: '.$request->hora_linea.', Paciente: '.$request->paciente_linea.', MOVIMIENTO DE VENTA SUCURSAL Nro.: LETRA '.$request->letra_caja.' SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO $'.$request->total_caja.': EFECTIVO $'.$request->efectivo_caja.' TARJETAS $'.$request->tarjetas_caja.' BANCOS $'.$request->bancos_caja.' CHEQUES $'.$request->cheques_caja.' OTROS $'.$request->otros_caja.')';
                        }
                    }
                } else {
                    if ($request->condicion_caja==2) {
                        if ($request->tipo_movimiento_caja == 1) {
                            $log_users->accion = 'AGREGA NUEVAS PRESTACIONES A TURNO FINALIZADO ('.$request->especialidad_medico_linea.'), hora: '.$request->hora_linea.', Paciente: '.$request->paciente_linea.', MOVIMIENTO DE CAJA SUCURSAL Nro.: SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CUENTA CORRIENTE $'.$request->total_caja.')';
                        } else {
                            $log_users->accion = 'AGREGA NUEVAS PRESTACIONES A TURNO FINALIZADO ('.$request->especialidad_medico_linea.'), hora: '.$request->hora_linea.', Paciente: '.$request->paciente_linea.', MOVIMIENTO DE LETRA SUCURSAL Nro.: LETRA '.$request->letra_caja.' SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CUENTA CORRIENTE $'.$request->total_caja.')';
                        }
                    } else {
                        if ($request->tipo_forma_pago == 1) {
                            if ($request->tipo_movimiento_caja == 1) {
                                $log_users->accion = 'AGREGA NUEVAS PRESTACIONES A TURNO FINALIZADO ('.$request->especialidad_medico_linea.'), hora: '.$request->hora_linea.', Paciente: '.$request->paciente_linea.', MOVIMIENTO DE CAJA SUCURSAL Nro.: SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO CON ENTREGA $'.$request->total_caja.': SALDO $'.$request->entrega_caja.': EFECTIVO $'.$request->efectivo_efectivo_caja.' TARJETAS $'.$request->efectivo_tarjeta_caja.' BANCOS $'.$request->efectivo_bancos_caja.' CHEQUES $'.$request->efectivo_cheques_caja.' OTROS $'.$request->efectivo_otros_caja.')';
                            } else {
                                $log_users->accion = 'AGREGA NUEVAS PRESTACIONES A TURNO FINALIZADO ('.$request->especialidad_medico_linea.'), hora: '.$request->hora_linea.', Paciente: '.$request->paciente_linea.', MOVIMIENTO DE VENTA SUCURSAL Nro.: LETRA '.$request->letra_caja.' SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO CON ENTREGA $'.$request->total_caja.': SALDO $'.$request->entrega_caja.': EFECTIVO $'.$request->efectivo_efectivo_caja.' TARJETAS $'.$request->efectivo_tarjeta_caja.' BANCOS $'.$request->efectivo_bancos_caja.' CHEQUES $'.$request->efectivo_cheques_caja.' OTROS $'.$request->efectivo_otros_caja.')';
                            }
                        } else {
                            if ($request->tipo_movimiento_caja == 1) {
                                $log_users->accion = 'AGREGA NUEVAS PRESTACIONES A TURNO FINALIZADO ('.$request->especialidad_medico_linea.'), hora: '.$request->hora_linea.', Paciente: '.$request->paciente_linea.', MOVIMIENTO DE CAJA SUCURSAL Nro.: SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO CON ENTREGA $'.$request->total_caja.': SALDO $'.$request->entrega_caja.': EFECTIVO $'.$request->efectivo_caja.' TARJETAS $'.$request->tarjetas_caja.' BANCOS $'.$request->bancos_caja.' CHEQUES $'.$request->cheques_caja.' OTROS $'.$request->otros_caja.')';
                            } else {
                                $log_users->accion = 'AGREGA NUEVAS PRESTACIONES A TURNO FINALIZADO ('.$request->especialidad_medico_linea.'), hora: '.$request->hora_linea.', Paciente: '.$request->paciente_linea.', MOVIMIENTO DE CAJA SUCURSAL Nro.: LETRA '.$request->letra_caja.' SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO CON ENTREGA $'.$request->total_caja.': SALDO $'.$request->entrega_caja.': EFECTIVO $'.$request->efectivo_caja.' TARJETAS $'.$request->tarjetas_caja.' BANCOS $'.$request->bancos_caja.' CHEQUES $'.$request->cheques_caja.' OTROS $'.$request->otros_caja.')';
                            }
                        }
                    }
                }
            } else {
                $log_users->accion = 'AGREGA NUEVAS PRESTACIONES A TURNO FINALIZADO ('.$request->especialidad_medico_linea.'), hora: '.$request->hora_linea.', Paciente: '.$request->paciente_linea.', SIN MOVIMIENTOS DE CAJA';
            }
            $log_users->save();

            DB::commit();

            if ($request->tipo_movimiento_caja == 1){
                return ['id_venta' => 0];
            } else {
                return ['id_venta' => $venta->id];
            }
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function cancelar_turno(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        try{
            //Inicio transaccion
            DB::beginTransaction();

            $consulta = "select * from turnos_cancela(".\Auth::user()->id_empresa."::integer, ".$request->id_linea."::integer, '".$request->hora_linea."'::character varying, ".\Auth::user()->id."::integer, ".$request->id_paciente_linea."::integer, 0::smallint, '".$request->comentario."'::character varying)";
            $turnos_lineas = DB::select($consulta);

            // ENVIA EMAIL SI CORRESPONDE
            $parametros_generales = Parametros_GeneralesModel::select('envia_email_cancela', 'asunto_email_cancela', 'mensaje_email_cancela')
                ->where('id_empresa', '=', \Auth::user()->id_empresa)
                ->get();

            if ($parametros_generales[0]->envia_email_cancela == 1) {
                $message_mail = $parametros_generales[0]->mensaje_email_cancela;
                $message_mail = str_replace('%FECHA%', $request->fecha_turno, $message_mail);
                $message_mail = str_replace('%HORA%', $request->hora_linea, $message_mail); 
                $message_mail = str_replace('%PACIENTE%', $request->apellido_paciente_linea.' '.$request->nombre_paciente_linea, $message_mail); 
                $message_mail = str_replace('%MEDICO%', $request->medico_turno, $message_mail);    
                
                $this->enviar_mail_turno(2, $request->e_mail, $message_mail, $parametros_generales[0]->asunto_email_cancela);
            }

            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function cancelar_turnos_check(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        try{
            //Inicio transaccion
            DB::beginTransaction();

            // ENVIA EMAIL SI CORRESPONDE
            $parametros_generales = Parametros_GeneralesModel::select('envia_email_cancela', 'asunto_email_cancela', 'mensaje_email_cancela')
                ->where('id_empresa', '=', \Auth::user()->id_empresa)
                ->get();

            $turnos = $request->turnos; //Array de las lineas
            foreach ($turnos as $key => $value) {
                if ($value['estado'] == 2 && $value['check_cancela'] == true) {
                    $consulta = "select * from turnos_cancela(".\Auth::user()->id_empresa."::integer, ".$value['id']."::integer, '".$value['hora']."'::character varying, ".\Auth::user()->id."::integer, ".$value['id_paciente']."::integer, 0::smallint, '".$request->comentario."'::character varying)";
                    $turnos_lineas = DB::select($consulta);

                    if ($parametros_generales[0]->envia_email_cancela == 1) {
                        $message_mail = $parametros_generales[0]->mensaje_email_cancela;
                        $message_mail = str_replace('%FECHA%', $request->fecha_turno, $message_mail);
                        $message_mail = str_replace('%HORA%', $value['hora'], $message_mail); 
                        $message_mail = str_replace('%PACIENTE%', $value['apellido'].' '.$value['nombre'], $message_mail); 
                        $message_mail = str_replace('%MEDICO%', $request->medico_turno, $message_mail);    
                        
                        $this->enviar_mail_turno(2, $value['e_mail'], $message_mail, $parametros_generales[0]->asunto_email_cancela);
                    }
                }
            }
            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function anular_turno(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $consulta = "select * from turnos_anula(".\Auth::user()->id_empresa."::integer, ".$request->id_linea."::integer, '".$request->hora_linea."'::character varying, ".\Auth::user()->id."::integer)";
        $turnos_lineas = DB::select($consulta);
    }

    public function anular_turnos(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $consulta = "select * from turnos_anula_general(".\Auth::user()->id_empresa."::integer, ".$request->id_turno."::integer, ".\Auth::user()->id."::integer, 0::smallint)";
        $turnos_lineas = DB::select($consulta);
    }

    public function anular_turnos_check(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        try{
            //Inicio transaccion
            DB::beginTransaction();

            $turnos = $request->turnos; //Array de las lineas
            foreach ($turnos as $key => $value) {
                if ($value['estado'] == 1 && $value['check_anula'] == true) {
                    $consulta = "select * from turnos_anula(".\Auth::user()->id_empresa."::integer, ".$value['id']."::integer, '".$value['hora']."'::character varying, ".\Auth::user()->id."::integer)";
                    $turnos_lineas = DB::select($consulta);
                }
            }
            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function sobreturno_turno(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $consulta = "select * from turnos_sobreturno(".\Auth::user()->id_empresa."::integer, ".$request->id_linea."::integer, '".$request->hora_linea."'::character varying, ".\Auth::user()->id."::integer)";
        $turnos_lineas = DB::select($consulta);
    }

    public function cancelar_turno_finalizado(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        try{
            //Inicio transaccion
            DB::beginTransaction();

            $consulta = "select * from turnos_finalizado_cancela(".\Auth::user()->id_empresa."::integer, ".$request->id_linea."::integer, '".$request->hora_linea."'::character varying, ".\Auth::user()->id."::integer, ".$request->id_paciente_linea."::integer)";
            $turnos_lineas = DB::select($consulta);

            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function copia_agenda_turnos(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $consulta = "select * from turnos_copia_agenda(".\Auth::user()->id_empresa."::integer, ".\Auth::user()->id."::integer, ".$request->tipo_copia."::smallint, ".$request->id_turno."::integer, '".$request->fecha_origen."'::date, '".$request->fecha_destino."'::date, ".$request->sobre_turno."::smallint, ".$request->horarios_manuales."::smallint)";
        $turnos_lineas = DB::select($consulta);
    }

    public function genera_agenda_calendario(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'id_especialidad'=>'required|not_in:0',
            'id_medico'=>'required|not_in:0'
        ];

        $messages = [
            'id_especialidad.required' => 'El tipo de clase es obligatoria',
            'id_especialidad.not_in' => 'El tipo de clase no puede ser CERO',
            'id_medico.required' => 'La Sucursal es obligatoria',
            'id_medico.not_in' => 'La Sucursal no puede ser CERO'
        ];
        $this->validate($request, $rules, $messages);

        if (!$request->ajax()) return redirect('/');

        $consulta = "select * from turnos_agenda_genera_calendario(".\Auth::user()->id_empresa."::integer, ".\Auth::user()->id."::integer, '".$request->desde_fecha."'::date, '".$request->hasta_fecha."'::date, ".$request->id_especialidad."::integer, ".$request->id_medico."::integer, ".$request->sobre_turno."::smallint, ".$request->tipo_copia."::smallint, ".$request->id_obra_social."::integer, ".$request->tipo_prestacion."::smallint, ".$request->id_obra_social_prestacion."::integer, ".$request->cantidad_turnos."::smallint, ".$request->tipo_abono."::smallint, ".$request->lunes."::smallint, ".$request->martes."::smallint, ".$request->miercoles."::smallint, ".$request->jueves."::smallint, ".$request->viernes."::smallint, ".$request->sabado."::smallint, ".$request->domingo."::smallint)";
        $turnos_lineas = DB::select($consulta);
    }

    public function reabrir_turno(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $consulta = "select * from turnos_reabre(".\Auth::user()->id_empresa."::integer, ".$request->id_linea."::integer, '".$request->hora_linea."'::character varying, ".\Auth::user()->id."::integer)";
        $turnos_lineas = DB::select($consulta);
    }

    public function reabrir_turnos(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $consulta = "select * from turnos_reabre_general(".\Auth::user()->id_empresa."::integer, ".$request->id_turno."::integer, ".\Auth::user()->id."::integer, 0::smallint)";
        $turnos_lineas = DB::select($consulta);
    }

    public function reabrir_turnos_check(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        try{
            //Inicio transaccion
            DB::beginTransaction();

            $turnos = $request->turnos; //Array de las lineas
            foreach ($turnos as $key => $value) {
                if ($value['estado'] == 5 && $value['check_reabre'] == true) {
                    $consulta = "select * from turnos_reabre(".\Auth::user()->id_empresa."::integer, ".$value['id']."::integer, '".$value['hora']."'::character varying, ".\Auth::user()->id."::integer)";
                    $turnos_lineas = DB::select($consulta);
                }
            }
            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function posponer_turnos(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        try{
            //Inicio transaccion
            DB::beginTransaction();

            $consulta = "select * from turnos_pospone(".\Auth::user()->id_empresa."::integer, ".\Auth::user()->id."::integer, ".$request->id_linea_origen."::integer, '".$request->hora_linea_origen."'::character varying, ".$request->id_linea_destino."::integer, '".$request->hora_linea_destino."'::character varying) as (apellido character varying(100), nombre character varying(100), celular character varying(50), e_mail character varying(50), fecha_origen date, hora_origen character varying(5), medico_origen character varying(200), fecha_destino date, hora_destino character varying(5), medico_destino character varying(200))";
            $pospone_lineas = DB::select($consulta);

            // ENVIA EMAIL SI CORRESPONDE 
            $parametros_generales = Parametros_GeneralesModel::select('envia_email_reserva', 'asunto_email_reserva', 'mensaje_email_reserva', 'envia_email_cancela', 'asunto_email_cancela', 'mensaje_email_cancela')
                ->where('id_empresa', '=', \Auth::user()->id_empresa)
                ->get();
            
            // E-MAIL DE CANCELA TURNO
            if ($parametros_generales[0]->envia_email_cancela == 1){
                $message_mail = $parametros_generales[0]->mensaje_email_cancela;
                $message_mail = str_replace('%FECHA%', $pospone_lineas[0]->fecha_origen, $message_mail);
                $message_mail = str_replace('%HORA%', $pospone_lineas[0]->hora_origen, $message_mail);
                $message_mail = str_replace('%PACIENTE%', $pospone_lineas[0]->apellido.' '.$pospone_lineas[0]->nombre, $message_mail);
                $message_mail = str_replace('%MEDICO%', $pospone_lineas[0]->medico_origen, $message_mail);
                
                $this->enviar_mail_turno(2, $pospone_lineas[0]->e_mail, $message_mail, $parametros_generales[0]->asunto_email_cancela);
            }

            // E-MAIL DE RESERVA TURNO
            if ($parametros_generales[0]->envia_email_reserva == 1){
                $message_mail = $parametros_generales[0]->mensaje_email_reserva;
                $message_mail = str_replace('%FECHA%', $pospone_lineas[0]->fecha_destino, $message_mail);
                $message_mail = str_replace('%HORA%', $pospone_lineas[0]->hora_destino, $message_mail);
                $message_mail = str_replace('%PACIENTE%', $pospone_lineas[0]->apellido.' '.$pospone_lineas[0]->nombre, $message_mail);
                $message_mail = str_replace('%MEDICO%', $pospone_lineas[0]->medico_destino, $message_mail);
                
                $this->enviar_mail_turno(1, $pospone_lineas[0]->e_mail, $message_mail, $parametros_generales[0]->asunto_email_reserva);
            }

            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function update_observacion_lineas(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        /*$rules = [
            'observacion'=>'required'
        ];

        $messages = [
            'observacion.required'=>'Debe cargar una observación'
        ];
        $this->validate($request, $rules, $messages);*/

        $turno = Turnos_LineasModel::findOrFail($request->id);  
        $turno->observacion = $this->if_null($request->observacion);
        $turno->save();
    }

    public function get_ultimo_turno_paciente(Request $request){
        // Si la peticion es diferente de AJAX redirije todo al raiz
        //if (!$request->ajax()) return redirect('/');

        $turno = TurnosModel::join('turnos_lineas', function($join){
                         $join->on('turnos.id','=','turnos_lineas.id_turno')
                         ->on('turnos.id_empresa','=','turnos_lineas.id_empresa');
                    })
            ->join('medicos', function($join){
                    $join->on('turnos.id_medico','=','medicos.id')
                        ->on('turnos.id_empresa','=','medicos.id_empresa');
            })
            ->join('especialidades', function($join){
                    $join->on('turnos.id_especialidad','=','especialidades.id')
                        ->on('turnos.id_empresa','=','especialidades.id_empresa');
            })
            ->selectraw("turnos.fecha, CONCAT('(', medicos.apellido, ', ', medicos.nombre, ' - ' , especialidades.descripcion, ')') as medico_especialidad, turnos_lineas.hora")
            ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('turnos_lineas.estado', '=', 4)
            ->where('turnos_lineas.id_paciente', '=', $request->id_paciente)
            ->where('turnos.fecha', '<', $request->fecha)
            ->orderBy('turnos.fecha', 'desc')
            ->orderBy('turnos_lineas.hora', 'desc')
            ->take(1)
            ->get();
        
        return [ 'turno' => $turno ];
    }

    public function get_movimiento_caja_venta(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $movimiento_caja = Movimientos_CajaModel::join('tipo_comprobantes',function($join){
            $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')
                    ->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
            })
            ->selectRaw("movimientos_caja.id, 1::smallint as origen, movimientos_caja.sucursal, movimientos_caja.fecha, movimientos_caja.total_sin_descuento, movimientos_caja.descuento_recargo, movimientos_caja.tipo_descuento, movimientos_caja.descuento, movimientos_caja.total, tipo_comprobantes.descripcion as tipo_comprobantes_descripcion, tipo_comprobantes.abreviatura as tipo_comprobantes_abreviatura, tipo_comprobantes.abreviatura || ' ' || lpad(movimientos_caja.sucursal::character varying, 4, '0') || '-' || lpad(movimientos_caja.numero::character varying, 8, '0') || ' (' || case movimientos_caja.condicion when 1 then 'CONTADO' when 2 then 'CUENTA CORRIENTE' when 3 then 'CONTADO CON ENTREGA' else '' end || ')' AS comprobante")
            ->where('movimientos_caja.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('movimientos_caja.id_turno_linea', '=', $request->id_linea);
        
        $ventas = VentasModel::join('tipo_comprobantes',function($join){
            $join->on('ventas.id_tipo_comprobante','=','tipo_comprobantes.id')
                    ->on('ventas.id_empresa','=','tipo_comprobantes.id_empresa');
            })
            ->selectRaw("ventas.id, 2::smallint as origen, ventas.sucursal, ventas.fecha, ventas.total_sin_descuento, ventas.descuento_recargo, ventas.tipo_descuento, ventas.descuento, ventas.total, tipo_comprobantes.descripcion as tipo_comprobantes_descripcion, tipo_comprobantes.abreviatura as tipo_comprobantes_abreviatura, tipo_comprobantes.abreviatura || ' ' || ventas.letra || ' ' || lpad(ventas.sucursal::character varying, 4, '0') || '-' || lpad(ventas.numero::character varying, 8, '0') || ' (' || case ventas.condicion when 1 then 'CONTADO' when 2 then 'CUENTA CORRIENTE' when 3 then 'CONTADO CON ENTREGA' else '' end || ')' AS comprobante")
            ->where('ventas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('ventas.id_turno_linea', '=', $request->id_linea);

        $movimiento = ($movimiento_caja)->unionAll($ventas)->get();

        return [ 'movimiento' => $movimiento ];
    }

    ////////////////////////////////////////////////
    /////////////// G R A F I C O S ///////////////
    ///////////////////////////////////////////////
    public function graficos(Request $request){
        // TOTAL DE PACIENTES ATENDIDOS
        $pacientes = TurnosModel::join('turnos_lineas',function($join){
                $join->on('turnos.id','=','turnos_lineas.id_turno')
                    ->on('turnos.id_empresa','=','turnos_lineas.id_empresa');
                })
            ->selectRaw("count(*) as pacientes")
            ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('turnos_lineas.estado', '=', 4)
            ->whereraw("turnos.id_especialidad=(case when ".$request->especialidades."=0 then turnos.id_especialidad else ".$request->especialidades." end) ")
            ->whereraw("turnos.id_medico=(case when ".$request->medicos."=0 then turnos.id_medico else ".$request->medicos." end) ")
            ->whereraw("turnos.fecha between '".$request->desde_fecha."'::date and '".$request->hasta_fecha."'::date")
            ->get();

        // PACIENTES NUEVOS
        $pacientes_nuevos = TurnosModel::join('turnos_lineas',function($join){
                $join->on('turnos.id','=','turnos_lineas.id_turno')
                    ->on('turnos.id_empresa','=','turnos_lineas.id_empresa');
                })
            ->selectRaw("count(*) as pacientes_nuevos")
            ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('turnos_lineas.primer_turno', '=', 1)
            ->where('turnos_lineas.estado', '=', 4)
            ->whereraw("turnos.fecha between '".$request->desde_fecha."'::date and '".$request->hasta_fecha."'::date")
            ->whereraw("turnos.id_especialidad=(case when ".$request->especialidades."=0 then turnos.id_especialidad else ".$request->especialidades." end) ")
            ->whereraw("turnos.id_medico=(case when ".$request->medicos."=0 then turnos.id_medico else ".$request->medicos." end) ")
            ->get();
        
        // PACIENTES EXISTENTES
        $pacientes_existentes = TurnosModel::join('turnos_lineas',function($join){
                $join->on('turnos.id','=','turnos_lineas.id_turno')
                    ->on('turnos.id_empresa','=','turnos_lineas.id_empresa');
                })
            ->selectRaw("count(*) as pacientes_existentes")
            ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('turnos_lineas.primer_turno', '=', 0)
            ->where('turnos_lineas.estado', '=', 4)
            ->whereraw("turnos.fecha between '".$request->desde_fecha."'::date and '".$request->hasta_fecha."'::date")
            ->whereraw("turnos.id_especialidad=(case when ".$request->especialidades."=0 then turnos.id_especialidad else ".$request->especialidades." end) ")
            ->whereraw("turnos.id_medico=(case when ".$request->medicos."=0 then turnos.id_medico else ".$request->medicos." end) ")
            ->get();

        // TOTAL DE TURNOS
        $turnos = TurnosModel::join('turnos_lineas',function($join){
                $join->on('turnos.id','=','turnos_lineas.id_turno')
                    ->on('turnos.id_empresa','=','turnos_lineas.id_empresa');
                })
            ->selectRaw("count(*) as turnos")
            ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
            ->whereraw("turnos.fecha between '".$request->desde_fecha."'::date and '".$request->hasta_fecha."'::date")
            ->whereraw("turnos.id_especialidad=(case when ".$request->especialidades."=0 then turnos.id_especialidad else ".$request->especialidades." end) ")
            ->whereraw("turnos.id_medico=(case when ".$request->medicos."=0 then turnos.id_medico else ".$request->medicos." end) ")
            ->get();

        // TURNOS DISPONIBLES
        $turnos_disponibles = TurnosModel::join('turnos_lineas',function($join){
                $join->on('turnos.id','=','turnos_lineas.id_turno')
                    ->on('turnos.id_empresa','=','turnos_lineas.id_empresa');
                })
            ->selectRaw("count(*) as turnos_disponibles")
            ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('turnos_lineas.estado', '=', 1)
            ->whereraw("turnos.fecha between '".$request->desde_fecha."'::date and '".$request->hasta_fecha."'::date")
            ->whereraw("turnos.id_especialidad=(case when ".$request->especialidades."=0 then turnos.id_especialidad else ".$request->especialidades." end) ")
            ->whereraw("turnos.id_medico=(case when ".$request->medicos."=0 then turnos.id_medico else ".$request->medicos." end) ")
            ->get();

        // TURNOS RESERVADOS
        $turnos_reservados = TurnosModel::join('turnos_lineas',function($join){
                $join->on('turnos.id','=','turnos_lineas.id_turno')
                    ->on('turnos.id_empresa','=','turnos_lineas.id_empresa');
                })
            ->selectRaw("count(*) as turnos_reservados")
            ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('turnos_lineas.estado', '=', 2)
            ->whereraw("turnos.fecha between '".$request->desde_fecha."'::date and '".$request->hasta_fecha."'::date")
            ->whereraw("turnos.id_especialidad=(case when ".$request->especialidades."=0 then turnos.id_especialidad else ".$request->especialidades." end) ")
            ->whereraw("turnos.id_medico=(case when ".$request->medicos."=0 then turnos.id_medico else ".$request->medicos." end) ")
            ->get();

        // TURNOS CONTINUACION
        $turnos_continuacion = TurnosModel::join('turnos_lineas',function($join){
                $join->on('turnos.id','=','turnos_lineas.id_turno')
                    ->on('turnos.id_empresa','=','turnos_lineas.id_empresa');
                })
            ->selectRaw("count(*) as turnos_continuacion")
            ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('turnos_lineas.estado', '=', 3)
            ->whereraw("turnos.fecha between '".$request->desde_fecha."'::date and '".$request->hasta_fecha."'::date")
            ->whereraw("turnos.id_especialidad=(case when ".$request->especialidades."=0 then turnos.id_especialidad else ".$request->especialidades." end) ")
            ->whereraw("turnos.id_medico=(case when ".$request->medicos."=0 then turnos.id_medico else ".$request->medicos." end) ")
            ->get();

        // TURNOS FINALIZADOS
        $turnos_finalizados = TurnosModel::join('turnos_lineas',function($join){
                $join->on('turnos.id','=','turnos_lineas.id_turno')
                    ->on('turnos.id_empresa','=','turnos_lineas.id_empresa');
                })
            ->selectRaw("count(*) as turnos_finalizados")
            ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('turnos_lineas.estado', '=', 4)
            ->where('turnos_lineas.inasistencia', '=', 0)
            ->whereraw('turnos.fecha between '.chr(39).$request->desde_fecha.chr(39).'::date and '.chr(39).$request->hasta_fecha.chr(39).'::date')
            ->whereraw('turnos.id_especialidad=(case when '.$request->especialidades.'=0 then turnos.id_especialidad else '.$request->especialidades.' end) ')
            ->whereraw('turnos.id_medico=(case when '.$request->medicos.'=0 then turnos.id_medico else '.$request->medicos.' end) ')
            ->get();

        // TURNOS FINALIZADOS CON INASISTENCIA
        $turnos_inasistencia = TurnosModel::join('turnos_lineas',function($join){
                $join->on('turnos.id','=','turnos_lineas.id_turno')
                    ->on('turnos.id_empresa','=','turnos_lineas.id_empresa');
                })
            ->selectRaw("count(*) as turnos_inasistencia")
            ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('turnos_lineas.estado', '=', 4)
            ->where('turnos_lineas.inasistencia', '=', 1)
            ->whereraw("turnos.fecha between '".$request->desde_fecha."'::date and '".$request->hasta_fecha."'::date")
            ->whereraw("turnos.id_especialidad=(case when ".$request->especialidades."=0 then turnos.id_especialidad else ".$request->especialidades." end) ")
            ->whereraw("turnos.id_medico=(case when ".$request->medicos."=0 then turnos.id_medico else ".$request->medicos." end) ")
            ->get();

        // TURNOS ANULADOS
        $turnos_anulados = TurnosModel::join('turnos_lineas',function($join){
                $join->on('turnos.id','=','turnos_lineas.id_turno')
                    ->on('turnos.id_empresa','=','turnos_lineas.id_empresa');
                })
            ->selectRaw("count(*) as turnos_anulados")
            ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('turnos_lineas.estado', '=', 5)
            ->whereraw("turnos.fecha between '".$request->desde_fecha."'::date and '".$request->hasta_fecha."'::date")
            ->whereraw("turnos.id_especialidad=(case when ".$request->especialidades."=0 then turnos.id_especialidad else ".$request->especialidades." end) ")
            ->whereraw("turnos.id_medico=(case when ".$request->medicos."=0 then turnos.id_medico else ".$request->medicos." end) ")
            ->get();

        if ($request->tipo_sistema == 1) {
            // PACIENTES PACIENTES NUEVOS QUE HICIERON ABONOS
            $pacientes_nuevos_abonos = TurnosModel::join('turnos_lineas',function($join){
                    $join->on('turnos.id','=','turnos_lineas.id_turno')
                        ->on('turnos.id_empresa','=','turnos_lineas.id_empresa');
                    })
                ->selectRaw("count(*) as pacientes_nuevos_abonos")
                ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('turnos_lineas.primer_turno', '=', 1)
                ->where('turnos_lineas.estado', '=', 4)
                ->whereraw("turnos.fecha between '".$request->desde_fecha."'::date and '".$request->hasta_fecha."'::date")
                ->whereraw("turnos.id_especialidad=(case when ".$request->especialidades."=0 then turnos.id_especialidad else ".$request->especialidades." end) ")
                ->whereraw("turnos.id_medico=(case when ".$request->medicos."=0 then turnos.id_medico else ".$request->medicos." end) ")
                ->whereraw("exists(select * 
                                    from pacientes_abonos
                                    join pacientes_abonos_lineas on pacientes_abonos.id=pacientes_abonos_lineas.id_pacientes_abonos and pacientes_abonos.id_empresa=pacientes_abonos_lineas.id_empresa
                                    where pacientes_abonos.id_empresa=turnos.id_empresa and 
                                        pacientes_abonos.id_paciente=turnos_lineas.id_paciente and 
                                        pacientes_abonos.fecha between turnos.fecha and '".$request->hasta_fecha."')")
                ->get();

            // PACIENTES PACIENTES NUEVOS QUE HICIERON ABONOS Y FUERON ATENDIDOS POR EL PROFESIONAL
            $pacientes_nuevos_abonos_medico = TurnosModel::join('turnos_lineas',function($join){
                $join->on('turnos.id','=','turnos_lineas.id_turno')
                    ->on('turnos.id_empresa','=','turnos_lineas.id_empresa');
                })
            ->selectRaw("count(*) as pacientes_nuevos_abonos_medico")
            ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('turnos_lineas.primer_turno', '=', 1)
            ->where('turnos_lineas.estado', '=', 4)
            ->whereraw("turnos.fecha between '".$request->desde_fecha."'::date and '".$request->hasta_fecha."'::date")
            ->whereraw("turnos.id_especialidad=(case when ".$request->especialidades."=0 then turnos.id_especialidad else ".$request->especialidades." end) ")
            ->whereraw("turnos.id_medico=(case when ".$request->medicos."=0 then turnos.id_medico else ".$request->medicos." end) ")
            ->whereraw("exists(select * 
                                from pacientes_abonos
                                join pacientes_abonos_lineas on pacientes_abonos.id=pacientes_abonos_lineas.id_pacientes_abonos and pacientes_abonos.id_empresa=pacientes_abonos_lineas.id_empresa
                                join turnos_lineas tl on pacientes_abonos_lineas.id=tl.id_pacientes_abonos_lineas and pacientes_abonos_lineas.id_empresa=tl.id_empresa
                                join turnos t on tl.id_turno=t.id and tl.id_empresa=t.id_empresa
                                where pacientes_abonos.id_empresa=turnos.id_empresa and 
                                    pacientes_abonos.id_paciente=turnos_lineas.id_paciente and 
                                    pacientes_abonos.fecha between turnos.fecha and '".$request->hasta_fecha."' and 
                                    t.id_medico=turnos.id_medico and
                                    t.id_especialidad=turnos.id_especialidad)")
            ->get();
        } else {
            $pacientes_nuevos_abonos = 0;
            $pacientes_nuevos_abonos_medico = 0;
        }

        return ['pacientes'=>$pacientes, 'pacientes_nuevos'=>$pacientes_nuevos, 'pacientes_existentes'=>$pacientes_existentes, 'turnos'=>$turnos, 'turnos_disponibles'=>$turnos_disponibles, 'turnos_reservados'=>$turnos_reservados, 'turnos_continuacion'=>$turnos_continuacion, 'turnos_finalizados'=>$turnos_finalizados, 'turnos_inasistencia'=>$turnos_inasistencia, 'turnos_anulados'=>$turnos_anulados, 'pacientes_nuevos_abonos'=>$pacientes_nuevos_abonos, 'pacientes_nuevos_abonos_medico'=>$pacientes_nuevos_abonos_medico];
    }

    ////////////
    // E-Mail //
    ////////////
    public function reservar_turno_email(Request $request){
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $this->enviar_mail_turno(1, $request->e_mail, $request->message, $request->asunto);
    }

    private function enviar_mail_turno($par_modo, $par_mail, $parMessageMail, $parAsuntoMail){
        // RESERVA TURNOS
        if ($par_modo == 1) {
            Mail::to($par_mail)->send(new NotificationsTurnos($parMessageMail, 'RESERVA DE TURNO', $parAsuntoMail));
        }

        // CANCELA TURNOS
        if ($par_modo == 2) {
            Mail::to($par_mail)->send(new NotificationsTurnos($parMessageMail, 'CANCELACIÓN DE TURNO', $parAsuntoMail));
        }
    }

    /////////////////
    // IMPRESIONES //
    /////////////////
    public function imprime_estados(Request $request, $id, $estado, $agenda_espera){
        $turnos= TurnosModel::join('medicos', function($join){
                    $join->on('turnos.id_medico','=','medicos.id')
                         ->on('turnos.id_empresa','=','medicos.id_empresa');
                    })
                    ->join('especialidades', function($join){
                        $join->on('turnos.id_especialidad','=','especialidades.id')
                         ->on('turnos.id_empresa','=','especialidades.id_empresa');
                    })
                ->select(DB::raw("turnos.*, (medicos.apellido || chr(32) || medicos.nombre) as medico, especialidades.descripcion as especialidad"))
                ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('turnos.id', '=', $id)
                ->take(1)
                ->get();
                
        if ($estado==0) {
            $turnos_lineas= Turnos_LineasModel::leftJoin('obra_social', function($join){
                $join->on('turnos_lineas.id_obra_social', '=', 'obra_social.id')
                        ->on('turnos_lineas.id_empresa','=','obra_social.id_empresa');
                })
                ->select(DB::raw("turnos_lineas.*, CONCAT(turnos_lineas.apellido, ' ', turnos_lineas.nombre) as paciente, (case estado when 1 then 'DISPONIBLE' when 2 then 'RESERVADO' when 3 then 'CONTINUACION' when 4 then (case when turnos_lineas.inasistencia=1 then 'INASISTENCIA' else (case when ".$agenda_espera."=1 then (case when turnos_lineas.espera=1 then 'EN ESPERA' else 'FINALIZADO' end) else 'FINALIZADO' end) end) when 5 then 'ANULADO' else '' end) as estado_descripcion,  obra_social.descripcion as obra_social"))
                ->where('turnos_lineas.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('turnos_lineas.id_turno', '=', $id)
                ->orderBy('hora', 'asc')   
                ->get();
    
            $contador = Turnos_LineasModel::where('id_empresa', '=', \Auth::user()->id_empresa)
                ->where('id_turno', '=', $id)
                ->count();
        } else {
            if ($estado == 1 || $estado == 2 || $estado == 3 || $estado == 5) {
                $turnos_lineas= Turnos_LineasModel::leftJoin('obra_social', function($join){
                    $join->on('turnos_lineas.id_obra_social', '=', 'obra_social.id')
                            ->on('turnos_lineas.id_empresa','=','obra_social.id_empresa');
                    })
                    ->select(DB::raw("turnos_lineas.*, CONCAT(turnos_lineas.apellido, ' ', turnos_lineas.nombre) as paciente, (case estado when 1 then 'DISPONIBLE' when 2 then 'RESERVADO' when 3 then 'CONTINUACION' when 4 then (case when turnos_lineas.inasistencia=1 then 'INASISTENCIA' else (case when ".$agenda_espera."=1 then (case when turnos_lineas.espera=1 then 'EN ESPERA' else 'FINALIZADO' end) else 'FINALIZADO' end) end) when 5 then 'ANULADO' else '' end) as estado_descripcion,  obra_social.descripcion as obra_social"))
                    ->where('turnos_lineas.id_empresa', '=', \Auth::user()->id_empresa)
                    ->where('turnos_lineas.id_turno', '=', $id)
                    ->where('turnos_lineas.estado', '=', $estado)
                    ->orderBy('hora', 'asc')   
                    ->get();

                $contador = Turnos_LineasModel::where('id_empresa', '=', \Auth::user()->id_empresa)
                    ->where('id_turno', '=', $id)
                    ->where('estado', '=', $estado)
                    ->count();
            } else {
                if ($estado == 4) {
                    // Turnos finalizados
                    if ($agenda_espera == 1) { 
                        $turnos_lineas= Turnos_LineasModel::leftJoin('obra_social', function($join){
                            $join->on('turnos_lineas.id_obra_social', '=', 'obra_social.id')
                                    ->on('turnos_lineas.id_empresa','=','obra_social.id_empresa');
                            })
                            ->select(DB::raw("turnos_lineas.*, CONCAT(turnos_lineas.apellido, ' ', turnos_lineas.nombre) as paciente, (case estado when 1 then 'DISPONIBLE' when 2 then 'RESERVADO' when 3 then 'CONTINUACION' when 4 then (case when turnos_lineas.inasistencia=1 then 'INASISTENCIA' else (case when ".$agenda_espera."=1 then (case when turnos_lineas.espera=1 then 'EN ESPERA' else 'FINALIZADO' end) else 'FINALIZADO' end) end) when 5 then 'ANULADO' else '' end) as estado_descripcion,  obra_social.descripcion as obra_social"))
                            ->where('turnos_lineas.id_empresa', '=', \Auth::user()->id_empresa)
                            ->where('turnos_lineas.id_turno', '=', $id)
                            ->where('turnos_lineas.estado', '=', 4)
                            ->where('turnos_lineas.inasistencia', '=', 0)
                            ->where('turnos_lineas.espera', '=', 2)
                            ->orderBy('hora', 'asc')   
                            ->get();

                        $contador = Turnos_LineasModel::where('id_empresa', '=', \Auth::user()->id_empresa)
                            ->where('id_turno', '=', $id)
                            ->where('estado', '=', 4)
                            ->where('inasistencia', '=', 0)
                            ->where('espera', '=', 2)
                            ->count();
                    } else {
                        $turnos_lineas= Turnos_LineasModel::leftJoin('obra_social', function($join){
                            $join->on('turnos_lineas.id_obra_social', '=', 'obra_social.id')
                                    ->on('turnos_lineas.id_empresa','=','obra_social.id_empresa');
                            })
                            ->select(DB::raw("turnos_lineas.*, CONCAT(turnos_lineas.apellido, ' ', turnos_lineas.nombre) as paciente, (case estado when 1 then 'DISPONIBLE' when 2 then 'RESERVADO' when 3 then 'CONTINUACION' when 4 then (case when turnos_lineas.inasistencia=1 then 'INASISTENCIA' else (case when ".$agenda_espera."=1 then (case when turnos_lineas.espera=1 then 'EN ESPERA' else 'FINALIZADO' end) else 'FINALIZADO' end) end) when 5 then 'ANULADO' else '' end) as estado_descripcion,  obra_social.descripcion as obra_social"))
                            ->where('turnos_lineas.id_empresa', '=', \Auth::user()->id_empresa)
                            ->where('turnos_lineas.id_turno', '=', $id)
                            ->where('turnos_lineas.estado', '=', 4)
                            ->where('turnos_lineas.inasistencia', '=', 0)
                            ->orderBy('hora', 'asc')   
                            ->get();

                        $contador = Turnos_LineasModel::where('id_empresa', '=', \Auth::user()->id_empresa)
                            ->where('id_turno', '=', $id)
                            ->where('estado', '=', 4)
                            ->where('inasistencia', '=', 0)
                            ->count();
                    }
                } else if ($estado == 6) {
                    $turnos_lineas= Turnos_LineasModel::leftJoin('obra_social', function($join){
                        $join->on('turnos_lineas.id_obra_social', '=', 'obra_social.id')
                                ->on('turnos_lineas.id_empresa','=','obra_social.id_empresa');
                        })
                        ->select(DB::raw("turnos_lineas.*, CONCAT(turnos_lineas.apellido, ' ', turnos_lineas.nombre) as paciente, (case estado when 1 then 'DISPONIBLE' when 2 then 'RESERVADO' when 3 then 'CONTINUACION' when 4 then (case when turnos_lineas.inasistencia=1 then 'INASISTENCIA' else (case when ".$agenda_espera."=1 then (case when turnos_lineas.espera=1 then 'EN ESPERA' else 'FINALIZADO' end) else 'FINALIZADO' end) end) when 5 then 'ANULADO' else '' end) as estado_descripcion,  obra_social.descripcion as obra_social"))
                        ->where('turnos_lineas.id_empresa', '=', \Auth::user()->id_empresa)
                        ->where('turnos_lineas.id_turno', '=', $id)
                        ->where('turnos_lineas.estado', '=', 4)
                        ->where('turnos_lineas.inasistencia', '=', 1)
                        ->orderBy('hora', 'asc')   
                        ->get();

                    $contador = Turnos_LineasModel::where('id_empresa', '=', \Auth::user()->id_empresa)
                        ->where('id_turno', '=', $id)
                        ->where('estado', '=', 4)
                        ->where('inasistencia', '=', 1)
                        ->count();
                } else {
                    $turnos_lineas= Turnos_LineasModel::leftJoin('obra_social', function($join){
                        $join->on('turnos_lineas.id_obra_social', '=', 'obra_social.id')
                                ->on('turnos_lineas.id_empresa','=','obra_social.id_empresa');
                        })
                        ->select(DB::raw("turnos_lineas.*, CONCAT(turnos_lineas.apellido, ' ', turnos_lineas.nombre) as paciente, (case estado when 1 then 'DISPONIBLE' when 2 then 'RESERVADO' when 3 then 'CONTINUACION' when 4 then (case when turnos_lineas.inasistencia=1 then 'INASISTENCIA' else (case when ".$agenda_espera."=1 then (case when turnos_lineas.espera=1 then 'EN ESPERA' else 'FINALIZADO' end) else 'FINALIZADO' end) end) when 5 then 'ANULADO' else '' end) as estado_descripcion,  obra_social.descripcion as obra_social"))
                        ->where('turnos_lineas.id_empresa', '=', \Auth::user()->id_empresa)
                        ->where('turnos_lineas.id_turno', '=', $id)
                        ->where('turnos_lineas.estado', '=', 4)
                        ->where('turnos_lineas.inasistencia', '=', 0)
                        ->where('turnos_lineas.espera', '=', 1)
                        ->orderBy('hora', 'asc')   
                        ->get();

                    $contador = Turnos_LineasModel::where('id_empresa', '=', \Auth::user()->id_empresa)
                        ->where('id_turno', '=', $id)
                        ->where('estado', '=', 4)
                        ->where('inasistencia', '=', 0)
                        ->where('espera', '=', 1)
                        ->count();
                }
            }
        }
        $pdf = \PDF::loadView('pdf.turnos_estado', ['turnos'=>$turnos, 'turnos_lineas'=>$turnos_lineas, 'contador'=>$contador]);
        //return $pdf->download($numVenta[0]->num_comprobante .'.pdf');
        return $pdf->stream();
    }

    public function turnos_listado_paciente(Request $request, $desde_fecha, $hasta_fecha, $dni, $especialdiad, $medico){
        $turnos= TurnosModel::join('turnos_lineas', function($join){
                         $join->on('turnos.id','=','turnos_lineas.id_turno')
                         ->on('turnos.id_empresa','=','turnos_lineas.id_empresa');
                    })
                ->join('medicos', function($join){
                        $join->on('turnos.id_medico','=','medicos.id')
                             ->on('turnos.id_empresa','=','medicos.id_empresa');
                    })
                ->join('especialidades', function($join){
                        $join->on('turnos.id_especialidad','=','especialidades.id')
                             ->on('turnos.id_empresa','=','especialidades.id_empresa');
                    })
                ->join('pacientes', function($join){
                    $join->on('turnos_lineas.id_paciente','=','pacientes.id')
                          ->on('turnos.id_empresa','=','pacientes.id_empresa');
                })
                ->leftjoin('obra_social', function($join){
                    $join->on('turnos_lineas.id_obra_social','=','obra_social.id')
                          ->on('turnos_lineas.id_empresa','=','obra_social.id_empresa');
                })
                ->selectraw("pacientes.ficha, pacientes.dni, pacientes.apellido_nombre as paciente, turnos.fecha, CONCAT(medicos.apellido, ', ', medicos.nombre, ' (' , especialidades.descripcion, ')') as medico, turnos_lineas.hora, obra_social.descripcion as obra_social, turnos_lineas.estado, (case turnos_lineas.estado when 1 then 'DISPONIBLE' when 2 then 'RESERVADO' when 3 then 'CONTINUACION' when 4 then (case when turnos_lineas.inasistencia=1 then 'INASISTENCIA' else 'FINALIZADO' end) when 5 then 'ANULADO' else '' end) as estado_descripcion, turnos_lineas.inasistencia, turnos_lineas.id_pacientes_abonos_lineas")
                ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('pacientes.dni', '=', $dni)
                ->whereraw('(turnos_lineas.estado=2 or turnos_lineas.estado=4) ')
                ->whereraw('(turnos.fecha between '.chr(39).$desde_fecha.chr(39).'::date and '.chr(39).$hasta_fecha.chr(39).'::date) ')
                ->whereraw('turnos.id_especialidad=(case when '.$especialdiad.'=0 then turnos.id_especialidad else '.$especialdiad.' end) ')
                ->whereraw('turnos.id_medico=(case when '.$medico.'=0 then turnos.id_medico else '.$medico.' end) ')
                ->orderbyraw('turnos.fecha, turnos_lineas.hora')
                ->get();
        
        $pdf = \PDF::loadView('pdf.turnos_listado_paciente', ['turnos'=>$turnos, 'desde_fecha'=>$desde_fecha, 'hasta_fecha'=>$hasta_fecha]);
        //return $pdf->download($numVenta[0]->num_comprobante .'.pdf');
        return $pdf->stream();
    }

    public function turnos_listado_pacientes_unica_primera_visita(Request $request, $desde_fecha, $hasta_fecha, $especialdiad, $medico){
        $turnos= TurnosModel::join('turnos_lineas', function($join){
                         $join->on('turnos.id','=','turnos_lineas.id_turno')
                         ->on('turnos.id_empresa','=','turnos_lineas.id_empresa');
                    })
                ->join('medicos', function($join){
                        $join->on('turnos.id_medico','=','medicos.id')
                             ->on('turnos.id_empresa','=','medicos.id_empresa');
                    })
                ->join('especialidades', function($join){
                        $join->on('turnos.id_especialidad','=','especialidades.id')
                             ->on('turnos.id_empresa','=','especialidades.id_empresa');
                    })
                ->join('pacientes', function($join){
                    $join->on('turnos_lineas.id_paciente','=','pacientes.id')
                          ->on('turnos.id_empresa','=','pacientes.id_empresa');
                })
                ->leftjoin('obra_social', function($join){
                    $join->on('turnos_lineas.id_obra_social','=','obra_social.id')
                          ->on('turnos_lineas.id_empresa','=','obra_social.id_empresa');
                })
                ->selectraw("pacientes.ficha, pacientes.dni, pacientes.apellido_nombre as paciente, turnos.fecha, CONCAT(medicos.apellido, ', ', medicos.nombre, ' (' , especialidades.descripcion, ')') as medico, turnos_lineas.hora, obra_social.descripcion as obra_social, turnos_lineas.estado, turnos_lineas.inasistencia")
                ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('turnos_lineas.estado', '=', 4)
                ->where('turnos_lineas.primer_turno', '=', 1)
                ->whereraw('(turnos.fecha between '.chr(39).$desde_fecha.chr(39).'::date and '.chr(39).$hasta_fecha.chr(39).'::date) ')
                ->whereraw('turnos.id_especialidad=(case when '.$especialdiad.'=0 then turnos.id_especialidad else '.$especialdiad.' end) ')
                ->whereraw('turnos.id_medico=(case when '.$medico.'=0 then turnos.id_medico else '.$medico.' end) ')
                ->whereraw('not exists(select * 
                                        from turnos t 
                                        inner join turnos_lineas tl on t.id_empresa=tl.id_empresa and t.id=tl.id_turno 
                                        where t.id_empresa=turnos.id_empresa and 
                                            t.fecha>turnos.fecha and 
                                            tl.id_paciente=turnos_lineas.id_paciente and
                                            t.id_especialidad=(case when '.$especialdiad.'=0 then t.id_especialidad else '.$especialdiad.' end) and
                                            t.id_medico=(case when '.$medico.'=0 then t.id_medico else '.$medico.' end))')
                ->orderbyraw('turnos.fecha, turnos_lineas.hora')
                ->get();
        
        $pdf = \PDF::loadView('pdf.turnos_listado_pacientes_unica_primera_visita', ['turnos'=>$turnos, 'desde_fecha'=>$desde_fecha, 'hasta_fecha'=>$hasta_fecha]);
        //return $pdf->download($numVenta[0]->num_comprobante .'.pdf');
        return $pdf->stream();
    }

    public function turnos_listado_prestaciones(Request $request, $desde_fecha, $hasta_fecha, $especialidades, $medicos, $obra_social, $prestacion, $tipo_estado, $tipo_prestaciones, $tipo_listado, $datos_monetarios)
    { 
        if ($tipo_listado==1) {
            $consulta = "select id_obra_social, obra_social, id_prestacion, codigo_prestacion, prestacion, id_especialidad, especialidad, id_medico, medico, sum(cantidad) as cantidad, sum(coseguro) as coseguro, sum(arancel) as arancel from turnos_listado_prestaciones(".\Auth::user()->id_empresa."::integer, '".$desde_fecha."'::date, '".$hasta_fecha."'::date, ".$especialidades."::integer, ".$medicos."::integer, ".$obra_social."::integer,  ".$prestacion."::integer, ".$tipo_estado."::smallint, ".$tipo_prestaciones."::smallint, ".$datos_monetarios."::smallint) as (id_obra_social integer, obra_social character varying(200), id_prestacion integer, codigo_prestacion character varying(50), prestacion character varying(200), id_especialidad integer, especialidad character varying(200), id_medico integer, medico character varying(200), fecha date, hora character varying(5), paciente character varying(200), dni integer, ficha integer, cantidad smallint, coseguro numeric(15,2), arancel numeric(15,2)) group by id_obra_social, obra_social, id_prestacion, codigo_prestacion, prestacion, id_especialidad, especialidad, id_medico, medico order by id_prestacion";
            //echo $consulta;
            $listado_resumido = DB::select($consulta);
            $pdf = \PDF::loadView('pdf.turnos_listado_prestaciones_resumido', ['listado_resumido'=>$listado_resumido, 'desde_fecha'=>$desde_fecha, 'hasta_fecha'=>$hasta_fecha, 'datos_monetarios'=>$datos_monetarios]);
        } else {
            $consulta = "select * from turnos_listado_prestaciones(".\Auth::user()->id_empresa."::integer, '".$desde_fecha."'::date, '".$hasta_fecha."'::date, ".$especialidades."::integer, ".$medicos."::integer, ".$obra_social."::integer,  ".$prestacion."::integer, ".$tipo_estado."::smallint, ".$tipo_prestaciones."::smallint, ".$datos_monetarios."::smallint) as (id_obra_social integer, obra_social character varying(200), id_prestacion integer, codigo_prestacion character varying(50), prestacion character varying(200), id_especialidad integer, especialidad character varying(200), id_medico integer, medico character varying(200), fecha date, hora character varying(5), paciente character varying(200), dni integer, ficha integer, cantidad smallint, coseguro numeric(15,2), arancel numeric(15,2))";
            //echo $consulta;
            $listado_detallado = DB::select($consulta);
            $pdf = \PDF::loadView('pdf.turnos_listado_prestaciones_detallado', ['listado_detallado'=>$listado_detallado, 'desde_fecha'=>$desde_fecha, 'hasta_fecha'=>$hasta_fecha, 'datos_monetarios'=>$datos_monetarios]);
        }
        set_time_limit(300); // Extends to 5 minutes.
        return $pdf->stream();
    }

    public function turnos_listado_esquema_terapeutico(Request $request, $tipo_esquema, $id, $descripcion, $id_especialidad, $id_medico, $periodo)
    { 
        if ($tipo_esquema == 1) {
            $consulta = "select * from turnos_esquema_terapeutico_paciente(".\Auth::user()->id_empresa."::integer, ".$id."::integer, ".$id_especialidad."::integer, ".$id_medico."::integer, '".$periodo."'::character varying) as (id smallint, id_paciente integer, nombre character varying(200), mes character varying(20), id_especialidad integer, especialidad character varying(200), id_medico integer, medico character varying(200), id_medico_especialidad character varying(50), medico_especialidad character varying(400), id_obra_social integer, obra_social character varying(200), dia character varying(20), hora character varying(1000))";
            $esquema_terapeutico = DB::select($consulta);

            $pdf = \PDF::loadView('pdf.turnos_listado_esquema_terapeutico_paciente', ['esquema_terapeutico'=>$esquema_terapeutico, 'periodo'=>$periodo, 'descripcion'=>$descripcion]);
        } else {
            $consulta = "select * from turnos_esquema_terapeutico_obra_social(".\Auth::user()->id_empresa."::integer, ".$id."::integer, ".$id_especialidad."::integer, ".$id_medico."::integer, '".$periodo."'::character varying) as (id_obra_social integer, descripcion character varying(200), mes character varying(20), id_especialidad integer, especialidad character varying(200), id_medico integer, medico character varying(200), medico_especialidad character varying(400), id_paciente integer, paciente character varying(200), fechas character varying(1000))";
            $esquema_terapeutico = DB::select($consulta);

            $pdf = \PDF::loadView('pdf.turnos_listado_esquema_terapeutico_obra_social', ['esquema_terapeutico'=>$esquema_terapeutico, 'periodo'=>$periodo, 'descripcion'=>$descripcion]);
        }
        
        set_time_limit(300); // Extends to 5 minutes.
        return $pdf->stream();
    }

    public function turnos_listado_medico(Request $request, $desde_fecha, $hasta_fecha, $especialidad, $medico, $monetizado){
        $consulta = "select * from turnos_listado_medico(".\Auth::user()->id_empresa."::integer, '".$desde_fecha."'::date, '".$hasta_fecha."'::date, ".$especialidad."::integer, ".$medico."::integer, ".$monetizado."::smallint) as (medico character varying(200), especialidad character varying(200), id integer, fecha date, hora character varying(5), paciente character varying(200), dni integer, obra_social character varying(200), estado smallint, estado_descripcion character varying(50), inasistencia smallint, abono integer, movimiento_caja character varying(100), total numeric(15,2), saldo numeric(15,2), efectivo numeric(15,2), bancos numeric(15,2), cheques numeric(15,2), tarjetas numeric(15,2), otros numeric(15,2), observacion text)";
        $turnos = DB::select($consulta);

        if ($monetizado == 1){
            $pdf = \PDF::loadView('pdf.turnos_listado_medico_monetizado', ['turnos'=>$turnos, 'desde_fecha'=>$desde_fecha, 'hasta_fecha'=>$hasta_fecha]);
            return $pdf->setPaper('a4', 'landscape')->stream();
        } else {
            $pdf = \PDF::loadView('pdf.turnos_listado_medico', ['turnos'=>$turnos, 'desde_fecha'=>$desde_fecha, 'hasta_fecha'=>$hasta_fecha]);
            return $pdf->stream();    
        }
    }

    public function turnos_finalizados_recibo(Request $request, $id)
    {   
        $consulta = "select * from turnos_finalizado_recibo(".\Auth::user()->id_empresa."::integer, ".$id."::integer) as 
        (descripcion_empresa character varying(100),
        domicilio_empresa character varying(100),
        cuit_empresa character varying(11),
        condicion_iva_empresa character varying(40),
        localidad_empresa character varying(200),
        medico character varying(200),
        especialidad character varying(200),
        obra_social character varying(200),
        hora character varying(5),
        nombre character varying(200),
        domicilio character varying(100),
        localidad character varying(500),
        telefono character varying(200),
        dni character varying(11),
        fecha date,
        comprobante character varying(50),
        condicion smallint,
        prestacion1 character varying(200),
        prestacion2 character varying(200),
        prestacion3 character varying(200),
        prestacion4 character varying(200),
        prestacion5 character varying(200),
        prestacion6 character varying(200),
        prestacion7 character varying(200),
        prestacion8 character varying(200),
        prestacion9 character varying(200),
        prestacion10 character varying(200),
        prestacion11 character varying(200),
        prestacion12 character varying(200),
        prestacion13 character varying(200),
        prestacion14 character varying(200),
        prestacion15 character varying(200),
        prestacion16 character varying(200),
        prestacion17 character varying(200),
        prestacion18 character varying(200),
        prestacion19 character varying(200),
        prestacion20 character varying(200),
        prestacion21 character varying(200),
        prestacion22 character varying(200),
        prestacion23 character varying(200),
        prestacion24 character varying(200),
        prestacion25 character varying(200),
        prestacion26 character varying(200),
        prestacion27 character varying(200),
        prestacion28 character varying(200),
        prestacion29 character varying(200),
        prestacion30 character varying(200),
        cheque1 character varying(100),
        cheque2 character varying(100),
        cheque3 character varying(100),
        cheque4 character varying(100),
        cheque5 character varying(100),
        cheque6 character varying(100),
        cheque7 character varying(100),
        cheque8 character varying(100),
        cheque9 character varying(100),
        cheque10 character varying(100),
        cheque11 character varying(100),
        cheque12 character varying(100),
        cheque13 character varying(100),
        cheque14 character varying(100),
        cheque15 character varying(100),
        cheque16 character varying(100),
        cheque17 character varying(100),
        cheque18 character varying(100),
        cheque19 character varying(100),
        cheque20 character varying(100),
        cheque21 character varying(100),
        cheque22 character varying(100),
        cheque23 character varying(100),
        cheque24 character varying(100),
        cheque25 character varying(100),
        cheque26 character varying(100),
        cheque27 character varying(100),
        cheque28 character varying(100),
        cheque29 character varying(100),
        cheque30 character varying(100),
        total numeric(15,2),
        pago_efectivo numeric(15,2),
        pago_cheques numeric(15,2),
        pago_bancos numeric(15,2),
        pago_tarjetas numeric(15,2),
        pago_otros numeric(15,2),
        tipo_forma_pago smallint)";
        $datos = DB::select($consulta);

        $pdf = \PDF::loadView('pdf.turnos_finalizados_recibo', ['consulta'=>$datos]);
        return $pdf->stream();
    }

    public function listado_retencion_profesional(Request $request, $desde_fecha, $hasta_fecha, $id_medico){
        // TURNOS
        $turnos = TurnosModel::join('turnos_lineas', function($join){
                            $join->on('turnos.id','=','turnos_lineas.id_turno')->on('turnos.id_empresa','=','turnos_lineas.id_empresa');
                    })
                ->join('medicos', function($join){
                        $join->on('turnos.id_medico','=','medicos.id')->on('turnos.id_empresa','=','medicos.id_empresa');
                    })
                ->join('especialidades', function($join){
                        $join->on('turnos.id_especialidad','=','especialidades.id')->on('turnos.id_empresa','=','especialidades.id_empresa');
                    })
                ->join('obra_social', function($join){
                    $join->on('turnos_lineas.id_obra_social','=','obra_social.id')->on('turnos_lineas.id_empresa','=','obra_social.id_empresa');
                })
                ->join('movimientos_caja', function($join){
                    $join->on('turnos_lineas.id','=','movimientos_caja.id_turno_linea')->on('turnos_lineas.id_empresa','=','movimientos_caja.id_empresa');
                })
                ->join('tipo_comprobantes', function($join){
                    $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
                })
                ->selectraw("'TURNO' as origen, medicos.apellido || ' ' || medicos.nombre as medico, turnos.fecha, especialidades.descripcion as especialidad, turnos_lineas.dni as dni_paciente, (turnos_lineas.apellido || ' ' || turnos_lineas.nombre) as paciente, obra_social.descripcion as obra_social, 0 as numero_abono, turnos_lineas.hora as hora_turno, (tipo_comprobantes.abreviatura || ' ' || lpad(movimientos_caja.sucursal::character varying, 4, '0') || '-' || lpad(movimientos_caja.numero::character varying, 8, '0'))::character varying AS comprobante, movimientos_caja.condicion, movimientos_caja.total, medicos.porcentaje, round(medicos.porcentaje*movimientos_caja.total/100,2) as importe_retencion, round((100-medicos.porcentaje)*movimientos_caja.total/100,2) as importe_liquidacion")
                ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('turnos.id_medico', '=', $id_medico)
                ->where('turnos_lineas.estado', '=', 4)
                ->whereraw('(turnos.fecha between '.chr(39).$desde_fecha.chr(39).'::date and '.chr(39).$hasta_fecha.chr(39).'::date)');
        
        // ABONOS
        $abonos = Pacientes_AbonosModel::join('pacientes_abonos_lineas', function($join){
                    $join->on('pacientes_abonos.id','=','pacientes_abonos_lineas.id_pacientes_abonos')->on('pacientes_abonos.id_empresa','=','pacientes_abonos_lineas.id_empresa');
                })
            ->join('pacientes', function($join){
                $join->on('pacientes_abonos.id_paciente','=','pacientes.id')->on('pacientes_abonos.id_empresa','=','pacientes.id_empresa');
            })
            ->join('medicos', function($join){
                    $join->on('pacientes_abonos_lineas.id_medico','=','medicos.id')->on('pacientes_abonos_lineas.id_empresa','=','medicos.id_empresa');
                })
            ->join('especialidades', function($join){
                    $join->on('pacientes_abonos_lineas.id_especialidad','=','especialidades.id')->on('pacientes_abonos_lineas.id_empresa','=','especialidades.id_empresa');
                })
            ->join('obra_social', function($join){
                $join->on('pacientes_abonos_lineas.id_obra_social','=','obra_social.id')->on('pacientes_abonos_lineas.id_empresa','=','obra_social.id_empresa');
            })
            ->join('movimientos_caja', function($join){
                $join->on('pacientes_abonos.id','=','movimientos_caja.id_pacientes_abonos')->on('pacientes_abonos.id_empresa','=','movimientos_caja.id_empresa');
            })
            ->join('tipo_comprobantes', function($join){
                $join->on('movimientos_caja.id_tipo_comprobante','=','tipo_comprobantes.id')->on('movimientos_caja.id_empresa','=','tipo_comprobantes.id_empresa');
            })
            ->selectraw("'ABONOS' as origen, medicos.apellido || ' ' || medicos.nombre as medico, pacientes_abonos.fecha, especialidades.descripcion as especialidad, pacientes.dni as dni_paciente, pacientes.apellido_nombre as paciente, obra_social.descripcion as obra_social, pacientes_abonos.numero as numero_abono, '' as hora_turno, (tipo_comprobantes.abreviatura || ' ' || lpad(movimientos_caja.sucursal::character varying, 4, '0') || '-' || lpad(movimientos_caja.numero::character varying, 8, '0'))::character varying AS comprobante, movimientos_caja.condicion, pacientes_abonos_lineas.total, medicos.porcentaje, round(medicos.porcentaje*pacientes_abonos_lineas.total/100,2) as importe_retencion, round((100-medicos.porcentaje)*pacientes_abonos_lineas.total/100,2) as importe_liquidacion")
            ->where('pacientes_abonos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('pacientes_abonos_lineas.id_medico', '=', $id_medico)
            ->whereraw('(pacientes_abonos.fecha between '.chr(39).$desde_fecha.chr(39).'::date and '.chr(39).$hasta_fecha.chr(39).'::date)');

        // Ejecuta la consulta
        $consulta = ($turnos)->unionAll($abonos)->orderbyraw('2, 1, 3')->get();
        
        $pdf = \PDF::loadView('pdf.listado_retencion_profesionales', ['consulta'=>$consulta, 'desde_fecha'=>$desde_fecha, 'hasta_fecha'=>$hasta_fecha]);
        //return $pdf->download($numVenta[0]->num_comprobante .'.pdf');

        return $pdf->setPaper('a4', 'landscape')->stream();
    }

    public function listado_profesional_pacientes_sin_abono(Request $request, $desde_fecha, $hasta_fecha, $id_espcialidad, $id_medico){
        $pacientes = TurnosModel::join('turnos_lineas', function($join){
                            $join->on('turnos.id','=','turnos_lineas.id_turno')->on('turnos.id_empresa','=','turnos_lineas.id_empresa');
                    })
                ->join('medicos', function($join){
                        $join->on('turnos.id_medico','=','medicos.id')->on('turnos.id_empresa','=','medicos.id_empresa');
                    })
                ->join('especialidades', function($join){
                        $join->on('turnos.id_especialidad','=','especialidades.id')->on('turnos.id_empresa','=','especialidades.id_empresa');
                    })
                ->join('pacientes', function($join){
                    $join->on('turnos_lineas.id_paciente','=','pacientes.id')->on('turnos_lineas.id_empresa','=','pacientes.id_empresa');
                })
                ->selectraw("distinct  CONCAT(medicos.apellido, ', ', medicos.nombre)::character varying(200) as medico, especialidades.descripcion as especialidad, turnos_lineas.id_paciente, pacientes.apellido_nombre, pacientes.dni, pacientes.celular, pacientes.e_mail")
                ->where('turnos.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('turnos.id_medico', '=', $id_medico)
                ->where('turnos.id_especialidad', '=', $id_espcialidad)
                ->where('turnos_lineas.estado', '=', 4)
                ->where('turnos_lineas.id_pacientes_abonos_lineas', '=', 0)
                ->whereraw("(turnos.fecha between '".$desde_fecha."'::date and '".$hasta_fecha."'::date)")
                ->whereraw("(not exists(select * 
                                        from turnos t 
                                        join turnos_lineas tl on t.id=tl.id_turno and t.id_empresa=tl.id_empresa 
                                        where tl.id_paciente=turnos_lineas.id_paciente and 
                                            t.fecha between turnos.fecha and '".$hasta_fecha."' and 
                                            t.id_especialidad=turnos.id_especialidad and 
                                            t.id_medico=turnos.id_medico and 
                                            tl.estado=4 and 
                                            tl.id_pacientes_abonos_lineas<>0))")
                ->get();
        
        $pdf = \PDF::loadView('pdf.listado_profesional_pacientes_sin_abono', ['pacientes'=>$pacientes, 'desde_fecha'=>$desde_fecha, 'hasta_fecha'=>$hasta_fecha]);
        //return $pdf->download($numVenta[0]->num_comprobante .'.pdf');

        return $pdf->stream();
    }

    private function if_null($valor) {
        $this->$valor = (is_null($valor) || empty($valor) || strlen($valor) < 1 ? '' : $valor);

        return $this->$valor;
    }
}

