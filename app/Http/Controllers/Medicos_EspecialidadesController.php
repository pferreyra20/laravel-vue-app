<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Medicos_EspecialidadesModel;
use sgt\Models\Medicos_Especialidades_FechasModel;
use sgt\Models\Medicos_Especialidades_AgendaModel;
use sgt\Models\Users_Log_AccionesModel;
use Illuminate\Support\Facades\DB;

class Medicos_EspecialidadesController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = Medicos_EspecialidadesModel::join('medicos',function($join){
                $join->on('medicos_especialidades.id_medico','=','medicos.id')
                     ->on('medicos_especialidades.id_empresa','=','medicos.id_empresa');
                })
                ->join('especialidades',function($join){
                    $join->on('medicos_especialidades.id_especialidad','=','especialidades.id')
                         ->on('medicos_especialidades.id_empresa','=','especialidades.id_empresa');
                })
                ->selectraw("medicos_especialidades.*, (medicos.apellido || ' ' || medicos.nombre) as medico, especialidades.descripcion as especialidad, current_date as fecha_actual")
                ->where('medicos_especialidades.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('medicos.activo', '=', 1)
                ->where('especialidades.activo', '=', 1)
                ->orderBy('medicos_especialidades.id', 'asc')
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
                ->selectraw("medicos_especialidades.*, (medicos.apellido || ' ' || medicos.nombre) as medico, especialidades.descripcion as especialidad, current_date as fecha_actual")
                ->where('medicos_especialidades.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('medicos.activo', '=', 1)
                ->where('especialidades.activo', '=', 1)
                ->whereraw('(UPPER(medicos.apellido) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR UPPER(medicos.nombre) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR UPPER(especialidades.descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).'))')
                ->orderBy('medicos_especialidades.id', 'asc')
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
        
        Medicos_EspecialidadesModel::destroy($request->id);
    }

    public function reorganiza(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');
        
        try{
            //Inicio transaccion
            DB::beginTransaction();
            
            $consulta = "select * from turnos_reoganiza_agenda(".\Auth::user()->id_empresa."::integer, '".$request->desde_fecha."'::date, '".$request->id_medico_especialidad."'::integer, ".\Auth::user()->id."::integer)";
            $reorganiza = DB::select($consulta);

            /////////////////////
            // LOG DE USUARIOS //
            /////////////////////
            $log_users = new Users_Log_AccionesModel;
            $log_users->id_empresa = \Auth::user()->id_empresa;
            $log_users->id_user = \Auth::user()->id;
            $log_users->tabla = 'medicos_especialidades';
            $log_users->id_tabla = $request->id_medico_especialidad;
            $log_users->accion = 'REORGANIZA AGENDA';
            $log_users->save();
            DB::commit();

        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function select(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $select = Medicos_EspecialidadesModel::join('medicos',function($join){
            $join->on('medicos_especialidades.id_medico','=','medicos.id')
                    ->on('medicos_especialidades.id_empresa','=','medicos.id_empresa');
            })
            ->join('especialidades',function($join){
                $join->on('medicos_especialidades.id_especialidad','=','especialidades.id')
                        ->on('medicos_especialidades.id_empresa','=','especialidades.id_empresa');
            })
            ->selectraw("medicos_especialidades.id, medicos.apellido || ' ' || medicos.nombre as medico, especialidades.descripcion as especialidad, medicos.apellido || ' ' || medicos.nombre || ' - ' || especialidades.descripcion as descripcion")
            ->where('medicos_especialidades.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('medicos_especialidades.activo', '=', 1)
            ->where('medicos.activo', '=', 1)
            ->where('especialidades.activo', '=', 1)
            ->orderBy('medicos.apellido', 'asc', 'medicos.nombre', 'asc', 'especialidades.descripcion', 'asc')
            ->get();    
        
        return [ 'select' => $select ];
    }

    public function selectFechas(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $select = Medicos_Especialidades_FechasModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('id_medico_especialidad', '=', $request->id_medico_especialidad)
            ->selectraw('*, 0::smallint as eliminado')
            ->orderBy('desde_fecha', 'desc')
            ->get();    

        return [ 'select' => $select ];
    }

    public function agenda_dia(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $select = Medicos_Especialidades_AgendaModel::Leftjoin('pacientes',function($join){
            $join->on('medicos_especialidades_agenda.id_paciente','=','pacientes.id')
                 ->on('medicos_especialidades_agenda.id_empresa','=','pacientes.id_empresa');
            })
            ->select('medicos_especialidades_agenda.*', 'pacientes.apellido_nombre as paciente')
            ->where('medicos_especialidades_agenda.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('medicos_especialidades_agenda.id_medicos_especialidades', '=', $request->id_medicos_especialidades)
            ->where('medicos_especialidades_agenda.dia', '=', $request->dia)
            ->orderBy('medicos_especialidades_agenda.hora', 'asc', 'medicos_especialidades_agenda.id', 'asc')
            ->get();    

        return [ 'select' => $select ];
        
    }

    public function agenda_semanal(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $consulta = "select * from medicos_especialidades_agenda(".\Auth::user()->id_empresa."::integer, ".$request->id."::integer) as  
        (id integer, id_empresa integer, hora character varying(5), estado_1 smallint, id_agenda_1 integer, id_paciente_1 integer, dni_1 integer, apellido_nombre_1 character varying(100),
                                                                    estado_2 smallint, id_agenda_2 integer, id_paciente_2 integer, dni_2 integer, apellido_nombre_2 character varying(100),
                                                                    estado_3 smallint, id_agenda_3 integer, id_paciente_3 integer, dni_3 integer, apellido_nombre_3 character varying(100),
                                                                    estado_4 smallint, id_agenda_4 integer, id_paciente_4 integer, dni_4 integer, apellido_nombre_4 character varying(100),
                                                                    estado_5 smallint, id_agenda_5 integer, id_paciente_5 integer, dni_5 integer, apellido_nombre_5 character varying(100),
                                                                    estado_6 smallint, id_agenda_6 integer, id_paciente_6 integer, dni_6 integer, apellido_nombre_6 character varying(100),
                                                                    estado_7 smallint, id_agenda_7 integer, id_paciente_7 integer, dni_7 integer, apellido_nombre_7 character varying(100))";
        $turnos_lineas = DB::select($consulta);

        return ['turnos_lineas' =>$turnos_lineas];
        
    }

    public function updateAgenda(Request $request){
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $rules = [
            'id'=>'required|not_in:0',
        ];

        $messages = [
            'id.not_in'=>'Debe indicar que registro hacer referencia',
        ];
        // Actualiza
        $table = Medicos_Especialidades_AgendaModel::findOrFail($request->id);  
        $table->id_paciente = $request->id_paciente;
        
        $table->save();

    }

    private function save($accion, $request){
        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'id_medico'=>'required|not_in:0',
            'id_especialidad'=>'required|not_in:0'
        ];

        $messages = [
            'id_medico.not_in'=>'El MEDICO es obligatorio',
            'id_especialidad.not_in' => 'La ESPECIALIDAD es obligatorio'
        ];
        $this->validate($request, $rules, $messages);

        try{
            //Inicio transaccion
            DB::beginTransaction();

            if ($accion==1){
                // Insert
                $table = new Medicos_EspecialidadesModel;
                $table->id_empresa = \Auth::user()->id_empresa;
            } else {
                // Update
                $table = Medicos_EspecialidadesModel::findOrFail($request->id);  
            }

            $table->id_medico = $request->id_medico;
            $table->id_especialidad = $request->id_especialidad;
            $table->lunes = $request->lunes;
            $table->lunes_id_turnos_tipo = $request->lunes_id_turnos_tipo;
            $table->lunes_desde_m = $this->if_null($request->lunes_desde_m);
            $table->lunes_hasta_m = $this->if_null($request->lunes_hasta_m);
            $table->lunes_desde_t = $this->if_null($request->lunes_desde_t);
            $table->lunes_hasta_t = $this->if_null($request->lunes_hasta_t);
            $table->lunes_turnos = $request->lunes_turnos;
            $table->martes = $request->martes;
            $table->martes_id_turnos_tipo = $request->martes_id_turnos_tipo;
            $table->martes_desde_m = $this->if_null($request->martes_desde_m);
            $table->martes_hasta_m = $this->if_null($request->martes_hasta_m);
            $table->martes_desde_t = $this->if_null($request->martes_desde_t);
            $table->martes_hasta_t = $this->if_null($request->martes_hasta_t);
            $table->martes_turnos = $request->martes_turnos;
            $table->miercoles = $request->miercoles;
            $table->miercoles_id_turnos_tipo = $request->miercoles_id_turnos_tipo;
            $table->miercoles_desde_m = $this->if_null($request->miercoles_desde_m);
            $table->miercoles_hasta_m = $this->if_null($request->miercoles_hasta_m);
            $table->miercoles_desde_t = $this->if_null($request->miercoles_desde_t);
            $table->miercoles_hasta_t = $this->if_null($request->miercoles_hasta_t);
            $table->miercoles_turnos = $request->miercoles_turnos;
            $table->jueves = $request->jueves;
            $table->jueves_id_turnos_tipo = $request->jueves_id_turnos_tipo;
            $table->jueves_desde_m = $this->if_null($request->jueves_desde_m);
            $table->jueves_hasta_m = $this->if_null($request->jueves_hasta_m);
            $table->jueves_desde_t = $this->if_null($request->jueves_desde_t);
            $table->jueves_hasta_t = $this->if_null($request->jueves_hasta_t);
            $table->jueves_turnos = $request->jueves_turnos;
            $table->viernes = $request->viernes;
            $table->viernes_id_turnos_tipo = $request->viernes_id_turnos_tipo;
            $table->viernes_desde_m = $this->if_null($request->viernes_desde_m);
            $table->viernes_hasta_m = $this->if_null($request->viernes_hasta_m);
            $table->viernes_desde_t = $this->if_null($request->viernes_desde_t);
            $table->viernes_hasta_t = $this->if_null($request->viernes_hasta_t);
            $table->viernes_turnos = $request->viernes_turnos;
            $table->sabado = $request->sabado;
            $table->sabado_id_turnos_tipo = $request->sabado_id_turnos_tipo;
            $table->sabado_desde_m = $this->if_null($request->sabado_desde_m);
            $table->sabado_hasta_m = $this->if_null($request->sabado_hasta_m);
            $table->sabado_desde_t = $this->if_null($request->sabado_desde_t);
            $table->sabado_hasta_t = $this->if_null($request->sabado_hasta_t);
            $table->sabado_turnos = $request->sabado_turnos;
            $table->domingo = $request->domingo;
            $table->domingo_id_turnos_tipo = $request->domingo_id_turnos_tipo;
            $table->domingo_desde_m = $this->if_null($request->domingo_desde_m);
            $table->domingo_hasta_m = $this->if_null($request->domingo_hasta_m);
            $table->domingo_desde_t = $this->if_null($request->domingo_desde_t);
            $table->domingo_hasta_t = $this->if_null($request->domingo_hasta_t);
            $table->domingo_turnos = $request->domingo_turnos;
            $table->activo = $request->activo;
            $table->lunes_web = $request->lunes_web;
            $table->martes_web = $request->martes_web;
            $table->miercoles_web = $request->miercoles_web;
            $table->jueves_web = $request->jueves_web;
            $table->viernes_web = $request->viernes_web;
            $table->sabado_web = $request->sabado_web;
            $table->domingo_web = $request->domingo_web;
            $table->fecha_limite_agenda = $request->fecha_limite_agenda;
            $table->tipo_agenda = $request->tipo_agenda;
            $table->lunes_id_turnos_tipo_t = $request->lunes_id_turnos_tipo_t;
            $table->martes_id_turnos_tipo_t = $request->martes_id_turnos_tipo_t;
            $table->miercoles_id_turnos_tipo_t = $request->miercoles_id_turnos_tipo_t;
            $table->jueves_id_turnos_tipo_t = $request->jueves_id_turnos_tipo_t;
            $table->viernes_id_turnos_tipo_t = $request->viernes_id_turnos_tipo_t;
            $table->sabado_id_turnos_tipo_t = $request->sabado_id_turnos_tipo_t;
            $table->domingo_id_turnos_tipo_t = $request->domingo_id_turnos_tipo_t;
            
            $table->save();

            // Fechas
            if ($request->tipo_agenda == 2) {
                foreach ($request->fechas as $key => $value) {
                    // Agrega nuevo registro
                    if ($value['id'] == 0) {
                        $fechas = new Medicos_Especialidades_FechasModel;
                        $fechas->id_empresa = \Auth::user()->id_empresa;
                        if ($accion==1){
                            $fechas->id_medico_especialidad = $table->id;
                        } else {
                            $fechas->id_medico_especialidad = $request->id;  
                        }
                        $fechas->desde_fecha = $value['desde_fecha'];
                        $fechas->hasta_fecha = $value['hasta_fecha'];

                        $fechas->save();
                    }

                    // Elimina registro
                    if ($value['id'] != 0 && $value['eliminado'] == 1) {
                        Medicos_Especialidades_FechasModel::destroy($value['id']);
                    }
                }
            }

            // REORGANIZA LA AGENDA
            if ($accion==1) {
                $genera_agenda = "select * from medicos_especialidades_agenda_genera(".\Auth::user()->id_empresa."::integer, ".$table->id."::integer)";
            } else {
                $genera_agenda = "select * from medicos_especialidades_agenda_genera(".\Auth::user()->id_empresa."::integer, ".$request->id."::integer)";
            }
            $genera_agenda = DB::select($genera_agenda);
            
            DB::commit();

        } catch (Exception $e){
            DB::rollBack();

            return ['id' => 0];
        }
    }

    private function if_null($valor) {
    	$this->$valor = (is_null($valor) || empty($valor) || strlen($valor) < 1 ? '' : $valor);

    	return $this->$valor;
    }
}
