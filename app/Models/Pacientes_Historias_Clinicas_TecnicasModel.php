<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Pacientes_Historias_Clinicas_TecnicasModel extends Model
{
    protected $table = 'pacientes_historias_clinicas_tecnicas';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_paciente_historia_clinica', 'id_historia_clinica_tecnica', 'lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo', 'nota', 'lunes_orden', 'martes_orden', 'miercoles_orden', 'jueves_orden', 'viernes_orden', 'sabado_orden', 'domingo_orden']; // Los nombre de los campos
    
    // Un Paciente tiene una sola Empresa
    public function pacientes_historias_clinicas_tecnicas_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Una Linea tiene un sola Historia Clinica
    public function pacientes_historias_clinicas_tecnicas_pacientes_historias_clinicas(){
    	return $this->belongsTo('app/Models/Pacientes_Historias_ClinicasModel');
    }

    // Una Linea tiene una sola tecnica
    public function pacientes_historias_clinicas_tecnicas_historias_clinicas_tecnicas(){
    	return $this->belongsTo('app/Models/Historias_Clinicas_TecnicasModel');
    }
}
