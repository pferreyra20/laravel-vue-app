<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Pacientes_Ficha_QuiropraxiaModel;

class Pacientes_Ficha_QuiropraxiaController extends Controller
{
    public function get(Request $request){
        if (!$request->ajax()) return redirect('/');

        $datos =  $table = Pacientes_Ficha_QuiropraxiaModel::where('id_empresa', '=', \Auth::user()->id_empresa)
        	->where('id_paciente', '=',  $request->id_paciente)
            ->get();

        return ['ficha_quiropraxia' => $datos];
    }

    public function update(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $table = Pacientes_Ficha_QuiropraxiaModel::findOrFail($request->id); 
        $table->id_user = \Auth::user()->id;
	    $table->nacimiento = $request->nacimiento;
	    $table->nacimiento_descripcion = $this->if_null($request->nacimiento_descripcion);
	    $table->accidentes = $request->accidentes;
	    $table->accidentes_descripcion = $this->if_null($request->accidentes_descripcion);
	    $table->estres = $request->estres;
	    $table->estres_descripcion = $this->if_null($request->estres_descripcion);
	    $table->dormir = $request->dormir;
	    $table->dormir_descripcion = $this->if_null($request->dormir_descripcion);
	    $table->cirugia = $request->cirugia;
	    $table->cirugia_descripcion = $this->if_null($request->cirugia_descripcion);
	    $table->quiropraxia = $request->quiropraxia;
	    $table->quiropraxia_descripcion = $this->if_null($request->quiropraxia_descripcion);
	    $table->dolor_hombros = $request->dolor_hombros;
	    $table->restriccion_movimientos = $request->restriccion_movimientos;
	    $table->dolor_cabeza = $request->dolor_cabeza;
	    $table->dolor_cuello = $request->dolor_cuello;
	    $table->nauseas = $request->nauseas;
	    $table->ciatica = $request->ciatica;
	    $table->mal_humor = $request->mal_humor;
	    $table->cancer = $request->cancer;
	    $table->dolor_brazo = $request->dolor_brazo;
	    $table->nerviosismo = $request->nerviosismo;
	    $table->dolor_pecho = $request->dolor_pecho;
	    $table->enfermedad_cardiaca = $request->enfermedad_cardiaca;
	    $table->debilidad_muscular = $request->debilidad_muscular;
	    $table->convulsiones = $request->convulsiones;
	    $table->descanso_inadecuado = $request->descanso_inadecuado;
	    $table->cansancio = $request->cansancio;
	    $table->accidente_cerebrovascular = $request->accidente_cerebrovascular;
	    $table->difucultad_audicion = $request->difucultad_audicion;
	    $table->molestias_mestruales = $request->molestias_mestruales;
	    $table->dolor_lumbar = $request->dolor_lumbar;
	    $table->problemas_caminar = $request->problemas_caminar;
	    $table->hormigueo_extremidades = $request->hormigueo_extremidades;
	    $table->mareo_vertigo = $request->mareo_vertigo;
	    $table->contractura_muscular = $request->contractura_muscular;
	    $table->observacion = $this->if_null($request->observacion);

        $table->save();
    }

    private function if_null($valor) {
    	$this->$valor = (is_null($valor) || empty($valor) || strlen($valor) < 1 ? '' : $valor);

    	return $this->$valor;
    }
}
