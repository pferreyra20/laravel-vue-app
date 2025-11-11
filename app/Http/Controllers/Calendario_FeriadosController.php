<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Calendario_FeriadosModel;
use sgt\Models\Calendario_Feriados_LineasModel;
use sgt\Models\Users_Log_AccionesModel;
use Illuminate\Support\Facades\DB;

class Calendario_FeriadosController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = Calendario_FeriadosModel::where('id_empresa', '=', \Auth::user()->id_empresa)
                ->orderBy('id', 'desc')
                ->paginate(15);    
        } else {
            $table = Calendario_FeriadosModel::where('id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw('UPPER(descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).')')
                ->orderBy('descripcion', 'asc', 'desde_fecha', 'asc')
                ->paginate(15);    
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

        try{
            //Inicio transaccion
            DB::beginTransaction();

            Calendario_FeriadosModel::destroy($request->id);

            /////////////////////
            // LOG DE USUARIOS //
            /////////////////////
            $log_users = new Users_Log_AccionesModel;
            $log_users->id_empresa = \Auth::user()->id_empresa;
            $log_users->id_user = \Auth::user()->id;
            $log_users->tabla = 'calendario_feriados';
            $log_users->id_tabla = $request->id;
            $log_users->accion = 'ELIMINA FERIADO ' . $request->descripcion . ' (' . $request->desde_fecha . ' - ' . $request->hasta_fecha . ')';
            $log_users->save();

            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    private function save($accion, $request){
        try{
            //Inicio transaccion
            DB::beginTransaction();

            // El nombre no es el de la base de datos sino del objeto en la vista
            $rules = [
                'descripcion'=>'required',
                'desde_fecha'=>'required',
                'hasta_fecha'=>'required'
            ];

            $messages = [
                'descripcioon.required'=>'La descripción del feriado es obligatoria',
                'desde_fecha.required' => 'Las fechas son obligatorias',
                'hasta_fecha.required' => 'Las fechas son obligatorias'
            ];
            $this->validate($request, $rules, $messages);

            if ($accion==1){
                // Insert
                $table = new Calendario_FeriadosModel;
                $table->id_empresa = \Auth::user()->id_empresa;
            } else {
                // Update
                $table = Calendario_FeriadosModel::findOrFail($request->id);

                // Elimina las lineas
                $linea_ant = Calendario_Feriados_LineasModel::where('id_empresa', '=', \Auth::user()->id_empresa)
                    ->where('id_calendario_feriado', '=', $request->id)
                    ->get();

                foreach ($linea_ant as $lineas_a) {
                    Calendario_Feriados_LineasModel::destroy($lineas_a->id);
                }
            }

            $table->id_user = \Auth::user()->id;
            $table->descripcion = $request->descripcion;
            $table->desde_fecha = $request->desde_fecha;
            $table->hasta_fecha = $request->hasta_fecha;
            $table->save();

            $lineas = $request->lineas; //Array de las lineas
            foreach ($lineas as $key => $value) {
                $detalles = new Calendario_Feriados_LineasModel;
                $detalles->id_empresa = \Auth::user()->id_empresa;
                $detalles->id_calendario_feriado = $table->id;
                $detalles->id_medico_especialidad = $value['id_medico_especialidad'];
                $detalles->save();        
            }

            /////////////////////
            // LOG DE USUARIOS //
            /////////////////////
            $log_users = new Users_Log_AccionesModel;
            $log_users->id_empresa = \Auth::user()->id_empresa;
            $log_users->id_user = \Auth::user()->id;
            $log_users->tabla = 'calendario_feriados';

            if ($accion==1){
                $log_users->id_tabla = $table->id;
                $log_users->accion = 'NUEVO FERIADO ' . $request->descripcion . ' (' . $request->desde_fecha . ' - ' . $request->hasta_fecha . ')';
            } else {
                $log_users->id_tabla = $request->id;
                $log_users->accion = 'ACTUALIZA FERIADO ' . $request->descripcion . ' (' . $request->desde_fecha . ' - ' . $request->hasta_fecha . ')';
            }
            $log_users->save();

            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function lineas(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $lineas = Calendario_Feriados_LineasModel::join('medicos_especialidades',function($join){
                $join->on('calendario_feriados_lineas.id_medico_especialidad','=','medicos_especialidades.id')
                    ->on('calendario_feriados_lineas.id_empresa','=','medicos_especialidades.id_empresa');
            })
            ->join('medicos',function($join){
                $join->on('medicos_especialidades.id_medico','=','medicos.id')
                    ->on('medicos_especialidades.id_empresa','=','medicos.id_empresa');
            })
            ->join('especialidades',function($join){
                $join->on('medicos_especialidades.id_especialidad','=','especialidades.id')
                    ->on('medicos_especialidades.id_empresa','=','especialidades.id_empresa');
            })
            ->selectraw("calendario_feriados_lineas.*, medicos.apellido || ' ' || medicos.nombre as medico, especialidades.descripcion as especialidad")
            ->where('calendario_feriados_lineas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('calendario_feriados_lineas.id_calendario_feriado', '=', $request->id_calendario_feriado)
            ->orderBy('calendario_feriados_lineas.id', 'asc')
            ->get();    
        
        return [ 'lineas' => $lineas ];
    }

    private function if_null($valor) {
    	$this->$valor = (is_null($valor) || empty($valor) || strlen($valor) < 1 ? '' : $valor);

    	return $this->$valor;
    }
}
