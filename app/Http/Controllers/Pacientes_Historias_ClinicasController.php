<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Pacientes_Historias_ClinicasModel;
use sgt\Models\Pacientes_Historias_Clinicas_LineasModel;
use sgt\Models\Pacientes_Historias_Clinicas_TecnicasModel;
use sgt\Models\Pacientes_Historias_Clinicas_ArchivosModel;
use sgt\Models\Users_Log_AccionesModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Pacientes_Historias_ClinicasController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $table = Pacientes_Historias_ClinicasModel::join('pacientes',function($join){
            $join->on('pacientes_historias_clinicas.id_paciente','=','pacientes.id')
                ->on('pacientes_historias_clinicas.id_empresa','=','pacientes.id_empresa');
        })
            ->leftjoin('turnos_lineas',function($join){
                $join->on('pacientes_historias_clinicas.id_turnos_lineas','=','turnos_lineas.id')
                    ->on('pacientes_historias_clinicas.id_empresa','=','turnos_lineas.id_empresa');
            })
            ->leftjoin('turnos',function($join){
                    $join->on('turnos_lineas.id_turno','=','turnos.id')
                         ->on('turnos_lineas.id_empresa','=','turnos.id_empresa');
                })
            ->leftjoin('medicos',function($join){
                    $join->on('turnos.id_medico','=','medicos.id')
                         ->on('turnos.id_empresa','=','medicos.id_empresa');
                })
            ->leftjoin('especialidades',function($join){
                    $join->on('turnos.id_especialidad','=','especialidades.id')
                         ->on('turnos.id_empresa','=','especialidades.id_empresa');
                })

             ->select(DB::raw("pacientes_historias_clinicas.*, (case when pacientes_historias_clinicas.id_turnos_lineas=0 then '' else (turnos.fecha || ' (' || turnos_lineas.hora || ') - ' || medicos.apellido || ' ' || medicos.nombre || ' (' || especialidades.descripcion || ')') end) as turno_descripcion, pacientes.observacion as observacion_paciente"))
            ->where('pacientes_historias_clinicas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('pacientes_historias_clinicas.id_paciente', '=', $request->id_paciente)
            ->orderBy('pacientes_historias_clinicas.fecha', 'desc', 'pacientes_historias_clinicas.id', 'desc')
            ->paginate(14);    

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

    public function index_general(Request $request)
    {
        $consulta = "select * from pacientes_historias_clinicas_lista(".\Auth::user()->id_empresa."::integer, ".$request->id_paciente."::integer, 0::integer, '".$request->desde_fecha."'::date, '".$request->hasta_fecha."'::date) as
        (dni integer, ficha integer, apellido_nombre character varying(400), fecha_nacimiento character varying(100), obra_social text, historia text, firma_digital character varying(100))";
        //echo $consulta;
        $historias = DB::select($consulta);

        return ['historias' =>$historias];
    }

    public function store(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'id_paciente'=>'required|not_in:0',
            'fecha'=>'required',
            'observacion'=>'required'
        ];

        $messages = [
            'id_paciente.not_in'=>'La historia clinica tiene que estar relacionada a un paciente',
            'fecha.required' => 'La FECHA es obligatoria',
            'observacion.required' => 'La historia debe tener alguna descripcion'
        ];
        $this->validate($request, $rules, $messages);

        try{
            //Inicio transaccion
            DB::beginTransaction();

            $table = new Pacientes_Historias_ClinicasModel;
            $table->id_empresa = \Auth::user()->id_empresa;
            $table->id_paciente = $request->id_paciente;
            $table->id_turnos_lineas = $request->id_turnos_lineas;
            $table->id_user = \Auth::user()->id;
            $table->fecha = $request->fecha;
            $table->descripcion = $this->if_null($request->descripcion);
            $table->observacion = $this->if_null($request->observacion);
            $table->leg_checks_pierna_derecha = $request->leg_checks_pierna_derecha;
            $table->leg_checks_pierna_izquierda = $request->leg_checks_pierna_izquierda;
            $table->portal_paciente = $request->portal_paciente;
            
            $table->save();

            // Lineas
            if ($request->archivos == false){
                $lineas = $request->conceptos_lineas; //Array de los conceptos
            } else {
                $lineas = json_decode($request->input('conceptos_lineas'), true);
            }
            foreach ($lineas as $key => $value) {
                $conceptos = new Pacientes_Historias_Clinicas_LineasModel;

                $conceptos->id_empresa = \Auth::user()->id_empresa;
                $conceptos->id_paciente_historia_clinica = $table->id;
                $conceptos->id_historia_clinica_concepto = $value['id_historia_clinica_concepto'];
                $conceptos->nota  = $this->if_null($value['nota']);

                $conceptos->save();        
            }
            
            // Tecnicas
            if ($request->archivos == false){
                $lineas = $request->tecnicas_lineas; //Array de los tecnicas
            } else {
                $lineas = json_decode($request->input('tecnicas_lineas'), true);
            }
            foreach ($lineas as $key => $value) {
                $tecnicas = new Pacientes_Historias_Clinicas_TecnicasModel;

                $tecnicas->id_empresa = \Auth::user()->id_empresa;
                $tecnicas->id_paciente_historia_clinica = $table->id;
                $tecnicas->id_historia_clinica_tecnica = $value['id_historia_clinica_tecnica'];
                $tecnicas->lunes = $value['lunes'];
                $tecnicas->martes = $value['martes'];
                $tecnicas->miercoles = $value['miercoles'];
                $tecnicas->jueves = $value['jueves'];
                $tecnicas->viernes = $value['viernes'];
                $tecnicas->sabado = $value['sabado'];
                $tecnicas->domingo = $value['domingo'];
                $tecnicas->nota = $this->if_null($value['nota']);
                $tecnicas->lunes_orden = $value['lunes_orden'];
                $tecnicas->martes_orden = $value['martes_orden'];
                $tecnicas->miercoles_orden = $value['miercoles_orden'];
                $tecnicas->jueves_orden = $value['jueves_orden'];
                $tecnicas->viernes_orden = $value['viernes_orden'];
                $tecnicas->sabado_orden = $value['sabado_orden'];
                $tecnicas->domingo_orden = $value['domingo_orden'];

                $tecnicas->save();        
            }

            // Archivos
            if ($request->archivos == true){
                if ($request->hasFile('archivos_archivo')){
                    if ($request->archivos_tipo_archivo == 1){
                        // Controla que solo suba una imagen
                        $rules = ['archivos_archivo'=>'image'];
                        $messages = ['archivos_archivo.image'=>'Solo se deben subir imagenes'];
                    } else {
                        // Controla que solo suba una imagen
                        $rules = ['archivos_archivo'=>'file|mimes:pdf'];
                        $messages = ['archivos_archivo.file'=>'Solo se permiten subir archivos PDF'];
                        $messages = ['archivos_archivo.mimes'=>'Solo se permiten subir archivos PDF'];
                    }
                    $this->validate($request, $rules, $messages);

                    $archivos = new Pacientes_Historias_Clinicas_ArchivosModel;
                    $archivos->id_empresa = \Auth::user()->id_empresa;
                    $archivos->id_paciente_historia_clinica = $table->id;
                    $archivos->titulo = $request->archivos_titulo;
                    $archivos->tipo_archivo = $request->archivos_tipo_archivo;
                    $archivos->path = $request->file('archivos_archivo')->store(\Auth::user()->id_empresa . '/hc/' . $request->id_paciente);

                    $archivos->save();
                }
            } 
            /*$lineas = $request->archivos_lineas_archivos; //Array de los archivos
            echo 'ACA ESTOY';
            foreach ($lineas as $key => $value) {
                $archivos = new Pacientes_Historias_Clinicas_ArchivosModel;
                echo 'ENTRO';
                $archivos->id_empresa = \Auth::user()->id_empresa;
                $archivos->id_paciente_historia_clinica = $table->id;
                $archivos->titulo = $value['titulo'];
                $archivos->tipo_archivo = $value['tipo_archivo'];

                $archivos->save();
            }
            echo 'SALIO';*/

            /////////////////////
            // LOG DE USUARIOS //
            /////////////////////
            $log_users = new Users_Log_AccionesModel;
            $log_users->id_empresa = \Auth::user()->id_empresa;
            $log_users->id_user = \Auth::user()->id;
            $log_users->tabla = 'pacientes_historias_clinicas';
            $log_users->id_tabla = $table->id;
            $log_users->accion = 'NUEVA HISTORIA CLINICA: '.$request->paciente;
            $log_users->save();

            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function update_portal_paciente(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $rules = [
            'portal_paciente'=>'required|not_in:0'
        ];

        $messages = [
            'portal_paciente.required'=>'Se debe indicar si es visible en el portal de paciente 1',
            'portal_paciente.not_in' => 'Se debe indicar si es visible en el portal de paciente 2'
        ];
        $this->validate($request, $rules, $messages);

        $table = Pacientes_Historias_ClinicasModel::findOrFail($request->id);  

        if ($request->portal_paciente == 1) {
            $table->portal_paciente = 2;
        } else {
            $table->portal_paciente = 1;
        }

        $table->save();
    }

    public function destroy(Request $request)
    {
    	// Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');
        
        Pacientes_Historias_ClinicasModel::destroy($request->id);
    }

    public function get_lineas(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $lineas = Pacientes_Historias_Clinicas_LineasModel::join('historias_clinicas_conceptos',function($join){
                    $join->on('pacientes_historias_clinicas_lineas.id_historia_clinica_concepto','=','historias_clinicas_conceptos.id')
                         ->on('pacientes_historias_clinicas_lineas.id_empresa','=','historias_clinicas_conceptos.id_empresa');
                })
            ->select('pacientes_historias_clinicas_lineas.id', 'pacientes_historias_clinicas_lineas.id_historia_clinica_concepto',  'historias_clinicas_conceptos.descripcion as descripcion_historia_clinica_concepto', 'pacientes_historias_clinicas_lineas.nota', 'historias_clinicas_conceptos.tipo as tipo_historia_clinica_concepto')
            ->where('pacientes_historias_clinicas_lineas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('pacientes_historias_clinicas_lineas.id_paciente_historia_clinica', '=', $request->id_historia)
            ->get();    

        return [ 'lineas' => $lineas ];
    }

    public function get_tecnicas(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $tecnicas = Pacientes_Historias_Clinicas_TecnicasModel::join('historias_clinicas_tecnicas',function($join){
                    $join->on('pacientes_historias_clinicas_tecnicas.id_historia_clinica_tecnica','=','historias_clinicas_tecnicas.id')
                        ->on('pacientes_historias_clinicas_tecnicas.id_empresa','=','historias_clinicas_tecnicas.id_empresa');
                })
            ->leftjoin('historias_clinicas_tecnicas_etapas',function($join){
                    $join->on('historias_clinicas_tecnicas.id_historia_clinica_tecnica_etapa','=','historias_clinicas_tecnicas_etapas.id')
                        ->on('historias_clinicas_tecnicas.id_empresa','=','historias_clinicas_tecnicas_etapas.id_empresa');
                })
            ->select('pacientes_historias_clinicas_tecnicas.*', 'historias_clinicas_tecnicas.descripcion as descripcion_historia_clinica_tecnica',  'historias_clinicas_tecnicas.tipo_archivo as tipo_archivo', 'historias_clinicas_tecnicas_etapas.descripcion as descripcion_historia_clinica_tecnica_etapa')
            ->where('pacientes_historias_clinicas_tecnicas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('pacientes_historias_clinicas_tecnicas.id_paciente_historia_clinica', '=', $request->id_historia)
            ->orderbyraw("coalesce(historias_clinicas_tecnicas_etapas.orden, 0), pacientes_historias_clinicas_tecnicas.id")
            ->get();    

        return [ 'tecnicas' => $tecnicas ];
    }

    public function get_archivos(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $archivos = Pacientes_Historias_Clinicas_ArchivosModel::where('pacientes_historias_clinicas_archivos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('pacientes_historias_clinicas_archivos.id_paciente_historia_clinica', '=', $request->id_historia)
            ->get();    

        return [ 'archivos' => $archivos ];
    }

    ///////////////////
    /// IMPRESIONES ///
    ///////////////////
    public function listado_individual(Request $request, $paciente, $id){
        $consulta = "select * from pacientes_historias_clinicas_lista(".\Auth::user()->id_empresa."::integer, ".$paciente."::integer, ".$id."::integer, '01/01/1900'::date, '01/01/1900'::date) as
        (dni integer, ficha integer, apellido_nombre character varying(400), fecha_nacimiento character varying(100), obra_social text, historia text, firma_digital character varying(100))";
        //echo $consulta;
        $historia = DB::select($consulta);
        
        $pdf = \PDF::loadView('pdf.historias_clinicas_listado_individual', ['historia'=>$historia]);
        return $pdf->stream();
    }

    public function listado_general(Request $request, $paciente, $desde_fecha, $hasta_fecha){
        $consulta = "select * from pacientes_historias_clinicas_lista(".\Auth::user()->id_empresa."::integer, ".$paciente."::integer, 0::integer, '".$desde_fecha."'::date, '".$hasta_fecha."'::date) as
        (dni integer, ficha integer, apellido_nombre character varying(400), fecha_nacimiento character varying(100), obra_social text, historia text, firma_digital character varying(100))";
        //echo $consulta;
        $historia = DB::select($consulta);
        
        $pdf = \PDF::loadView('pdf.historias_clinicas_listado_general', ['historia'=>$historia]);
        return $pdf->stream();
    }

    public function listado_pacientes_historias_clinicas_tecnicas_rutina(Request $request, $id_historia_clinica){
        $consulta = "select * from pacientes_historias_clinicas_tecnicas_rutinas(".\Auth::user()->id_empresa."::integer, ".$id_historia_clinica."::integer) as 
                    (dni_paciente integer, paciente character varying(400), fecha date, descripcion_historias_clinicas character varying(50), observacion_historia_clinica text, dia smallint, dia_descripcion character varying(20), id_etapa integer, etapa_descripcion character varying(200), etapa_orden smallint, orden_rutina smallint, rutina character varying(50), nota_rutina text)";
        //echo $consulta;
        $rutina = DB::select($consulta);
        
        $pdf = \PDF::loadView('pdf.pacientes_historias_clinicas_tecnicas_rutina', ['rutina'=>$rutina]);
        return $pdf->stream();
    }

    public function listado_pacientes_historias_clinicas_tecnicas_rutina_previsualizacion(Request $request){
        ///////////////////////
        // CODIGO SI EL POST //
        ///////////////////////
        /*$validatedData = $request->validate([
            'arrayRutina' => 'required|array',
            'arrayRutina.*' => 'required|array'  // Asegurarse de que cada fila también sea un array
        ]);

         // Capturar la matriz desde el request
         $matrix = $validatedData['arrayRutina'];

        // Formatear la matriz como una cadena en formato PostgreSQL
        $matrixString = '{' . implode(',', array_map(function ($row) {
            return '{' . implode(',', array_map(function($value) {
                // Formatear valores como texto (en PostgreSQL, los strings se envuelven en comillas dobles)
                return is_numeric($value) ? $value : '"' . $value . '"';
            }, $row)) . '}';
        }, $matrix)) . '}';

        // Ejecutar la función PostgreSQL con la matriz formateada
        $rutina = DB::select("SELECT pacientes_historias_clinicas_tecnicas_rutinas(:par_array_rutina)", ['par_array_rutina' => $matrixString]);*/

        ///////////////////////
        // CODIGO SI EL GET //
        ///////////////////////
        $matrixString = $request->query('arrayRutina'); // La matriz será enviada como un string

        if (!$matrixString) {
            return response()->json(['error' => 'Matriz no proporcionada'], 400);
        }

        // Convertir el string serializado de vuelta a una matriz
        $matrix = json_decode($matrixString, true);

        if (!$matrix || !is_array($matrix)) {
            return response()->json(['error' => 'Formato inválido de la matriz'], 400);
        }

        // Formatear la matriz como text[][] para PostgreSQL
        $formattedMatrix = '{' . implode(',', array_map(function ($row) {
            return '{' . implode(',', array_map(function ($value) {
                return is_numeric($value) ? $value : '"' . $value . '"';
            }, $row)) . '}';
        }, $matrix)) . '}';

        // Ejecutar la función en PostgreSQL
        $rutina = DB::select("SELECT pacientes_historias_clinicas_tecnicas_rutinas(".\Auth::user()->id_empresa."::integer, ".$request->id_paciente."::integer , '".$request->fecha."'::date, '".$request->descripcion."'::character varying, '".$request->observacion."'::text, :par_array_rutina) as (dni_paciente integer, paciente character varying(400), fecha date, descripcion_historias_clinicas character varying(50), observacion_historia_clinica text, dia smallint, dia_descripcion character varying(20), etapa smallint, etapa_descripcion character varying(80), orden smallint, rutina character varying(50), nota_rutina text)", ['par_array_rutina' => $formattedMatrix]);
        
        //$pdf = \PDF::loadView('pdf.pacientes_historias_clinicas_tecnicas_rutina', ['rutina'=>$rutina]);
        //return $pdf->stream();
        return $rutina;
    }

    private function if_null($valor) {
    	$this->$valor = (is_null($valor) || empty($valor) || strlen($valor) < 1 ? '' : $valor);

    	return $this->$valor;
    }
}
