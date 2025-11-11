<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\PacientesModel;
use sgt\Models\Pacientes_Ficha_QuiropraxiaModel;
use sgt\Models\Users_Log_AccionesModel;
use Illuminate\Support\Facades\DB;
use App\Librerias\CustomFPDI;


class PacientesController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = PacientesModel::join('paises','pacientes.id_pais_codigo_area','=','paises.id')
                ->leftJoin('obra_social as os1',function($join){
                $join->on('pacientes.id_obra_social_1','=','os1.id')
                     ->on('pacientes.id_empresa','=','os1.id_empresa');
                })
                ->leftJoin('obra_social as os2',function($join){
                    $join->on('pacientes.id_obra_social_2', '=', 'os2.id')
                         ->on('pacientes.id_empresa','=','os2.id_empresa');
                    })
                ->select('pacientes.*', 'paises.codigo_area', 'os1.descripcion as obra_social_descripcion', 'os1.activo as obra_social_activo_1', 'os2.descripcion as obra_social_descripcion_2', 'os2.activo as obra_social_activo_2')
                ->where('pacientes.id_empresa', '=', \Auth::user()->id_empresa)
                ->orderBy('pacientes.id', 'asc')
                ->paginate(14);    
        } else {
            $table = PacientesModel::join('paises','pacientes.id_pais_codigo_area','=','paises.id')
                ->leftJoin('obra_social as os1',function($join){
                    $join->on('pacientes.id_obra_social_1','=','os1.id')
                          ->on('pacientes.id_empresa','=','os1.id_empresa');
                })
                ->leftJoin('obra_social as os2',function($join){
                    $join->on('pacientes.id_obra_social_2', '=', 'os2.id')
                         ->on('pacientes.id_empresa','=','os2.id_empresa');
                    })
                ->select('pacientes.*', 'paises.codigo_area', 'os1.descripcion as obra_social_descripcion', 'os1.activo as obra_social_activo_1', 'os2.descripcion as obra_social_descripcion_2', 'os2.activo as obra_social_activo_2')
                ->where('pacientes.id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw('(UPPER(pacientes.apellido_nombre) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR UPPER(pacientes.nombre_apellido) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR CAST(pacientes.dni AS varchar(8)) LIKE '.chr(39).'%'.$busqueda.'%'.chr(39).' OR CAST(pacientes.ficha AS varchar(8)) LIKE '.chr(39).'%'.$busqueda.'%'.chr(39).' OR pacientes.celular LIKE '.chr(39).'%'.$busqueda.'%'.chr(39).') ')
                ->orderBy('pacientes.id', 'asc')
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
        return $this->save(1, $request);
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
        
        try{
            //Inicio transaccion
            DB::beginTransaction();   

            PacientesModel::destroy($request->id);

            // LOG DE USUARIOS
            $log_users = new Users_Log_AccionesModel;
            $log_users->id_empresa = \Auth::user()->id_empresa;
            $log_users->id_user = \Auth::user()->id;
            $log_users->tabla = 'pacientes';
            $log_users->id_tabla = $request->id;
            $log_users->accion = 'ELIMINA PACIENTE: '.$request->apellido.' '.$request->nombre.' ('.$request->dni.')';

            $log_users->save();

            // Confirma Transaccion
            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    private function save($accion, $request){
        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'apellido'=>'required',
            'nombre'=>'required',
            'dni'=>'required|not_in:0',
            //'e_mail'=>'required|email:rfc,dns',
            'celular'=>'required',
            'id_obra_social_1'=>'required|not_in:0',
            'id_obra_social_2'=>'required|not_in:0',
            'id_condicion_iva_empresa'=>'required|not_in:0'
        ];

        $messages = [
            'apellido.required'=>'El APELLIDO del paciente es obligatorio',
            'nombre.required' => 'El NOMBRE del paciente es obligatorio',
            'dni.required' => 'El DNI del paciente es obligatorio',
            'dni.not_in' => 'El DNI del paciente no puede ser CERO',
            //'email.required'=>'El email es obligatorio',
            //'email.email'=>'El email es invalido',
            'celular.required'=>'El Nº de celular es obligatorio',
            'id_obra_social_1.not_in' => 'La Obra Social del paciente no puede ser CERO',
            'id_obra_social_2.not_in' => 'La Obra Social Alternativa del paciente no puede ser CERO',
            'id_condicion_iva_empresa.not_in' => 'La Condicion de IVA del paciente no puede ser CERO'
        ];
        $this->validate($request, $rules, $messages);

        try{
            //Inicio transaccion
            DB::beginTransaction();

            if ($accion==1){
                // Insert
                $paciente = new PacientesModel;
                $paciente->id_empresa = \Auth::user()->id_empresa;
                $paciente->importado = 2;
            } else {
                // Update
                $paciente = PacientesModel::findOrFail($request->id);  
            }
            $paciente->ficha = $request->ficha;
            $paciente->apellido = $request->apellido;
    		$paciente->nombre = $request->nombre;
    		$paciente->dni = $request->dni;
    		$paciente->id_localidad = $request->id_localidad;
    		$paciente->domicilio = $this->if_null($request->domicilio);
    		$paciente->fecha_nacimiento = $request->fecha_nacimiento;
    		$paciente->genero = $request->genero;
    		$paciente->fecha_alta = $request->fecha_alta;
            $paciente->e_mail = $this->if_null($request->e_mail);
    		$paciente->telefono = $this->if_null($request->telefono);
    		$paciente->celular = $request->celular;
    		$paciente->id_obra_social_1 = $request->id_obra_social_1;
    		$paciente->nro_afiliado_1 = $this->if_null($request->nro_afiliado_1);
            $paciente->nro_plan_1 = $this->if_null($request->nro_plan_1);
    		$paciente->id_obra_social_2 = $request->id_obra_social_2;
    		$paciente->nro_afiliado_2 = $this->if_null($request->nro_afiliado_2);
            $paciente->nro_plan_2 = $this->if_null($request->nro_plan_2);
            $paciente->cuit = $this->if_null($request->cuit);
            $paciente->id_condicion_iva_empresa = $request->id_condicion_iva_empresa;
            $paciente->id_paciente_profesion = $request->id_paciente_profesion;
            $paciente->id_paciente_recomendacion = $request->id_paciente_recomendacion;
            $paciente->id_paciente_suma = $request->id_paciente_suma;
            $paciente->activo = $request->activo;
            $paciente->activo_web = $request->activo_web;
            $paciente->id_pais = $request->id_pais;
            $paciente->id_medico_cabecera = $request->id_medico_cabecera;
            $paciente->id_pais_codigo_area = $request->id_pais_codigo_area;
            $paciente->whatsapp_titular = $request->whatsapp_titular;
            $paciente->observacion = $this->if_null($request->observacion);

            if ($accion==1){
                $paciente->password = bcrypt($request->dni);
            }
            
            if ($paciente->save()) {
                if ($accion==1){
                    $ficha_quiropraxia = new Pacientes_Ficha_QuiropraxiaModel;
                    $ficha_quiropraxia->id_empresa = \Auth::user()->id_empresa;
                    $ficha_quiropraxia->id_paciente = $paciente->id;
                    $ficha_quiropraxia->id_user = \Auth::user()->id;
                    $ficha_quiropraxia->save();
                }
            }

            /////////////////////
            // LOG DE USUARIOS //
            /////////////////////
            $log_users = new Users_Log_AccionesModel;
            $log_users->id_empresa = \Auth::user()->id_empresa;
            $log_users->id_user = \Auth::user()->id;
            $log_users->tabla = 'pacientes';
            if ($accion==1){
                // Insert
                $log_users->id_tabla = $paciente->id;
                $log_users->accion = 'NUEVO PACIENTE: '.$request->apellido.' '.$request->nombre.' ('.$request->dni.')';
            } else {
                // Update
                $log_users->id_tabla = $request->id;
                $log_users->accion = 'ACTUALIZA PACIENTE: '.$request->apellido.' '.$request->nombre.' ('.$request->dni.')';
            }
            $log_users->save();

            // Confirma Transaccion
            DB::commit();

            return ['id' => $paciente->id];
        } catch (Exception $e){
            DB::rollBack();

            return ['id' => 0];
        }
    }

    public function select(Request $request){
        if (!$request->ajax()) return redirect('/');

        $filtro = $request->filtro;
        $pacientes = PacientesModel::join('paises','pacientes.id_pais_codigo_area','=','paises.id')
            ->leftJoin('obra_social as os1',function($join){
                $join->on('pacientes.id_obra_social_1', '=', 'os1.id')
                     ->on('pacientes.id_empresa','=','os1.id_empresa');
                })
            ->leftJoin('obra_social as os2',function($join){
                $join->on('pacientes.id_obra_social_2', '=', 'os2.id')
                     ->on('pacientes.id_empresa','=','os2.id_empresa');
                })
            ->selectraw("pacientes.id, pacientes.nombre, pacientes.apellido, pacientes.nombre_apellido, pacientes.apellido_nombre, pacientes.dni, pacientes.ficha, pacientes.domicilio, pacientes.telefono, pacientes.celular, pacientes.e_mail, pacientes.id_obra_social_1, os1.descripcion as obra_social_descripcion_1, nro_afiliado_1, nro_plan_1, os1.activo as obra_social_activo_1, pacientes.id_obra_social_2,  os2.descripcion as obra_social_descripcion_2, nro_afiliado_2, nro_plan_2, os2.activo as obra_social_activo_2, CONCAT(pacientes.apellido_nombre, ' (', pacientes.dni, ' - ', pacientes.ficha, ')')  as paciente, pacientes.id_paciente_suma, pacientes.cuit, pacientes.id_condicion_iva_empresa, pacientes.id_medico_cabecera, pacientes.id_pais_codigo_area, paises.codigo_area, pacientes.whatsapp_titular, pacientes.observacion")
            ->where('pacientes.id_empresa', '=', \Auth::user()->id_empresa)
            ->whereraw("pacientes.activo=1 AND (UPPER(pacientes.apellido_nombre) LIKE UPPER('%".$filtro."%') OR UPPER(pacientes.nombre_apellido) LIKE UPPER('%".$filtro."%') OR CAST(pacientes.dni AS varchar(8)) LIKE '%".$filtro."%' OR CAST(pacientes.ficha AS varchar(8)) LIKE '%".$filtro."%' OR pacientes.celular LIKE '%".$filtro."%')")
            ->orderBy('pacientes.apellido', 'asc', 'pacientes.nombre', 'asc', 'pacientes.dni', 'asc')
            ->limit(50)
            ->get();

        return ['pacientes' => $pacientes];
    }

    public function get(Request $request){
        if (!$request->ajax()) return redirect('/');

        $paciente =  PacientesModel::leftJoin('obra_social as os1',function($join){
                $join->on('pacientes.id_obra_social_1', '=', 'os1.id')
                     ->on('pacientes.id_empresa','=','os1.id_empresa');
                })
            ->leftJoin('obra_social as os2',function($join){
                $join->on('pacientes.id_obra_social_2', '=', 'os2.id')
                     ->on('pacientes.id_empresa','=','os2.id_empresa');
                })
            ->select('pacientes.*', 'os1.descripcion as obra_social_descripcion_1', 'os1.activo as obra_social_activo_1', 'os2.descripcion as obra_social_descripcion_2', 'os2.activo as obra_social_activo_2')
            ->where('pacientes.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('pacientes.activo', '=', '1')
            ->where('pacientes.id', '=', $request->id)
            ->get();

        return ['paciente' => $paciente];
    }

    public function get_dni(Request $request){
        if (!$request->ajax()) return redirect('/');

        $paciente = PacientesModel::where('pacientes.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('pacientes.dni', '=', $request->dni)
            ->get();

        return ['paciente' => $paciente];
    }

    public function get_paciente_suma(Request $request){
        if (!$request->ajax()) return redirect('/');

        $paciente =  PacientesModel::selectraw("pacientes.id, CONCAT(pacientes.apellido_nombre, ' (', pacientes.dni, ' - ', pacientes.ficha, ')') as paciente")
            ->where('pacientes.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('pacientes.id', '=', $request->id_paciente)
            ->get();

        return ['paciente' => $paciente];
    }

    public function get_pacientes_a_cargo(Request $request){
        if (!$request->ajax()) return redirect('/');

        $paciente =  PacientesModel::select('pacientes.id', 'pacientes.apellido_nombre', 'pacientes.dni', 'pacientes.ficha')
            ->where('pacientes.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('pacientes.id_paciente_suma', '=', $request->id_paciente)
            ->get();

        return ['paciente' => $paciente];
    }

    public function ficha(Request $request){
        if (!$request->ajax()) return redirect('/');

        $ficha =  PacientesModel::where('pacientes.id_empresa', '=', \Auth::user()->id_empresa)
            ->max('ficha');

        return ['ficha' => $ficha];
    }
    
    public function ficha_fantante(Request $request){
        if (!$request->ajax()) return redirect('/');

        $consulta = "select pacientes_ficha from pacientes_ficha(".\Auth::user()->id_empresa."::integer)";
        $ficha = DB::select($consulta);

        return ['ficha' => $ficha];
    }

    ###############
    # IMPRESIONES #
    ###############
    public function listado_general(Request $request)
    {
        //ini_set('memory_limit', '1000M'); // Aumentar límite de memoria
        //ini_set('max_execution_time', '300'); // Extender tiempo de ejecución
        //set_time_limit(300);

        // Obtener los datos de los pacientes
        $pacientes = PacientesModel::join('paises', 'pacientes.id_pais_codigo_area', '=', 'paises.id')
            ->leftJoin('medicos', function ($join) {
                $join->on('pacientes.id_medico_cabecera', '=', 'medicos.id')
                     ->on('pacientes.id_empresa', '=', 'medicos.id_empresa');
            })
            ->selectRaw("pacientes.apellido_nombre, pacientes.dni, pacientes.ficha, pacientes.fecha_nacimiento, 
                         replace(replace(replace(replace(replace(replace(age(CURRENT_DATE, pacientes.fecha_nacimiento)::varchar, 'years', 'Años')::varchar, 'year', 'Año'), 'day', 'dia'), 'days', 'dias'), 'mons', 'meses'), 'mon', 'mes')::character varying(50) as edad, 
                         (paises.codigo_area || pacientes.celular)::character varying as celular, 
                         pacientes.e_mail, 
                         coalesce(medicos.apellido || ' ' || medicos.nombre, '')::character varying(200) as medico_cabecera")
            ->where('pacientes.id_empresa', '=', \Auth::user()->id_empresa)
            ->orderBy('pacientes.apellido_nombre', 'asc')
            
            ->get();

        // Crear una instancia de FPDF
        //$pdf = new Fpdi();

        $pdf = new CustomFPDI();


        // Encabezado de la tabla
        $pdf->addTableHeader = function ($pdf) {
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->SetFillColor(47, 60, 84);
            $pdf->SetTextColor(255, 255, 255);
    
            $pdf->Cell(50, 10, 'Paciente', 1, 0, 'C', true);
            $pdf->Cell(20, 10, 'DNI', 1, 0, 'C', true);
            $pdf->Cell(20, 10, 'Ficha', 1, 0, 'C', true);
            $pdf->Cell(20, 10, 'Fecha Nac.', 1, 0, 'C', true);
            $pdf->Cell(40, 10, 'Edad', 1, 0, 'C', true);
            $pdf->Cell(40, 10, 'Celular', 1, 0, 'C', true);
            $pdf->Cell(50, 10, 'E-Mail', 1, 0, 'C', true);
            $pdf->Cell(40, 10, 'Medico Cab.', 1, 1, 'C', true);
        };
    
        $pdf->AddPage('L', 'A4'); // Formato horizontal
    
        // Datos de la tabla
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetTextColor(0, 0, 0);
        
        foreach ($pacientes as $p) {
            $pdf->Cell(50, 10, utf8_decode($p->apellido_nombre), 1, 0, 'C');
            $pdf->Cell(20, 10, $p->dni, 1, 0, 'C');
            $pdf->Cell(20, 10, $p->ficha, 1, 0, 'C');
            $pdf->Cell(20, 10, $p->fecha_nacimiento, 1, 0, 'C');
            $pdf->Cell(40, 10,utf8_decode($p->edad), 1, 0, 'C');
            $pdf->Cell(40, 10, $p->celular, 1, 0, 'C');
            $pdf->Cell(50, 10, utf8_decode($p->e_mail), 1, 0, 'C');
            $pdf->Cell(40, 10, utf8_decode($p->medico_cabecera), 1, 1, 'C');
        }

        // Descargar el PDF
        $pdf->Output('D', 'Listado_Pacientes.pdf');
        exit;
    }

    public function listado_cumpleanos(Request $request, $desde_fecha, $hasta_fecha){
        // EJECUTO CONSULTA
        $consulta = "select * from pacientes_cumpleanos(".\Auth::user()->id_empresa."::integer, '".$desde_fecha."'::date, '".$hasta_fecha."'::date) as (apellido_nombre character varying(400), dni integer, fecha_nacimiento date, edad character varying(50), celular character varying, e_mail character varying(50), medico_cabecera character varying(200))";
        $cumpleanos = DB::select($consulta);
        
        $pdf = \PDF::loadView('pdf.pacientes_cumpleanos', ['cumpleanos'=>$cumpleanos, 'desde_fecha'=>$desde_fecha, 'hasta_fecha'=>$hasta_fecha]);
        return $pdf->setPaper('a4', 'landscape')->stream();
        //return $pdf->stream();
    }

    private function if_null($valor) {
    	$this->$valor = (is_null($valor) || empty($valor) || strlen($valor) < 1 ? '' : $valor);

    	return $this->$valor;  
    }
}
