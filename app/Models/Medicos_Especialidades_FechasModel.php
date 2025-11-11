<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicos_Especialidades_FechasModel extends Model
{
    protected $table = 'medicos_especialidades_fechas';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_medico_especialidad', 'desde_fecha', 'hasta_fecha']; // Los nombre de los campos

    // Un Medico_Especialidad tiene un solo empresa
    public function  medicos_especialidades_fechas_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un Medico_Especialidad_fecha tiene una sola medico_especialidad
    public function medicos_especialidades_fechas_medicos_especialidades(){
    	return $this->belongsTo('app/Models/Medicos_EspecialidadesModel');
    }
}
