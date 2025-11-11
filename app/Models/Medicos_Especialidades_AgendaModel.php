<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicos_Especialidades_AgendaModel extends Model
{
    protected $table = 'medicos_especialidades_agenda';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_medicos_especialidades', 'dia', 'hora', 'id_paciente']; // Los nombre de los campos

    // Un Medico_Especialidad Agenda tiene un solo empresa
    public function  medicos_especialidades_agenda_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un Medico_Especialidad Agenda tiene un Medico Especialidad
    public function  medicos_especialidades_agenda_medicos_especialidades(){
        return $this->belongsTo('app/Models/Medicos_EspecialidadesModel');
    }
}
