<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class EspecialidadesModel extends Model
{
    protected $table = 'especialidades';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'descripcion', 'activo']; // Los nombre de los campos

    // Una Especialidad puede estar en muchas Medicos_Especialidades
    public function especialidades_medicos_especialidades(){
    	return $this->hasMany('app/Models/Medicos_EspecialidadesModel');
    }

    // Una Especialidad puede estar en muchos Turnos
    public function especialidades_turnos(){
    	return $this->hasMany('app/Models/TurnosModel');
    }

    // Una especialidad tiene un solo empresa
    public function especialidades_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

}
