<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Pacientes_Historias_Clinicas_LineasModel extends Model
{
    protected $table = 'pacientes_historias_clinicas_lineas';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_paciente_historia_clinica', 'id_historia_clinica_concepto', 'nota']; // Los nombre de los campos
    
    // Un Paciente tiene una sola Empresa
    public function pacientes_historias_clinicas_lineas_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Una Linea tiene un sola Historia Clinica
    public function pacientes_historias_clinicas_lineas_pacientes_historias_clinicas(){
    	return $this->belongsTo('app/Models/Pacientes_Historias_ClinicasModel');
    }

    // Una Linea tiene un solo concepto
    public function pacientes_historias_clinicas_lineas_historias_clinicas_conceptos(){
    	return $this->belongsTo('app/Models/Historias_Clinicas_ConceptosModel');
    }
}
