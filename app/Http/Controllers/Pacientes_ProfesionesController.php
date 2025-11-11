<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Pacientes_ProfesionesModel;

class Pacientes_ProfesionesController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = Pacientes_ProfesionesModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->orderBy('descripcion', 'asc')
            ->paginate(14);    
        } else {
            $table = Pacientes_ProfesionesModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->whereraw('UPPER(descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).')')
            ->orderBy('descripcion','asc')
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

        Pacientes_ProfesionesModel::destroy($request->id);
    }

    public function select(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $select = Pacientes_ProfesionesModel::select('id', 'descripcion')
            ->where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('activo', '=', '1')
            ->orderBy('descripcion', 'asc')
            ->get();    

        return [ 'select' => $select ];
    }

    public function get(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $concepto = Pacientes_ProfesionesModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('id', '=', $request->id)
            ->get();    

        return [ 'concepto' => $concepto ];
    }

    private function save($accion, $request){
        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'descripcion'=>'required'
        ];

        $messages = [
            'descripcion.required'=>'La descripcion de la Obra Social es obligatoria'
        ];
        $this->validate($request, $rules, $messages);
        if ($accion==1){
            // Insert
            $table = new Pacientes_ProfesionesModel;
            $table->id_empresa = \Auth::user()->id_empresa;

        } else {
            // Update
            $table = Pacientes_ProfesionesModel::findOrFail($request->id);  
        }
        $table->descripcion = $request->descripcion;
        $table->activo = $request->activo;

        $table->save();
    }

    public function listado_pacientes(Request $request, $id){
        $pacientes= Pacientes_ProfesionesModel::join('pacientes', function($join){
                    $join->on('pacientes_profesiones.id','=','pacientes.id_paciente_profesion')
                         ->on('pacientes_profesiones.id_empresa','=','pacientes.id_empresa');
                })
                ->select('pacientes_profesiones.*', 'pacientes.dni', 'pacientes.apellido_nombre')
                ->where('pacientes_profesiones.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('pacientes_profesiones.id', '=', $id)
                ->orderBy('pacientes.dni')
                ->get();
        
        $pdf = \PDF::loadView('pdf.pacientes_profesiones_pacientes', ['pacientes'=>$pacientes]);
        return $pdf->stream();
    }

    private function if_null($valor) {
    	$this->$valor = (is_null($valor) || empty($valor) || strlen($valor) < 1 ? '' : $valor);

    	return $this->$valor;
    }
}
