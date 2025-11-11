<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Medicos_EspecialidadesModel extends Model
{
	protected $table = 'medicos_especialidades';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_medico', 'id_especialidad', 'id_turnos_tipo', 'lunes', 'lunes_id_turnos_tipo', 'lunes_desde_m', 'lunes_hasta_m', 'lunes_desde_t', 'lunes_hasta_t', 'martes', 'lunes_turnos', 'martes_id_turnos_tipo', 'martes_desde_m', 'martes_hasta_m', 'martes_desde_t', 'martes_hasta_t', 'martes_turnos', 'miercoles', 'miercoles_id_turnos_tipo', 'miercoles_desde_m', 'miercoles_hasta_m', 'miercoles_desde_t', 'miercoles_hasta_t', 'miercoles_turnos', 'jueves', 'jueves_id_turnos_tipo', 'jueves_desde_m', 'jueves_hasta_m', 'jueves_desde_t', 'jueves_hasta_t', 'jueves_turnos', 'viernes', 'viernes_id_turnos_tipo', 'viernes_desde_m', 'viernes_hasta_m', 'viernes_desde_t', 'viernes_hasta_t', 'viernes_turnos', 'sabado', 'sabado_id_turnos_tipo', 'sabado_desde_m', 'sabado_hasta_m', 'sabado_desde_t', 'sabado_hasta_t', 'sabado_turnos', 'domingo', 'domingo_id_turnos_tipo', 'domingo_desde_m', 'domingo_hasta_m', 'domingo_desde_t', 'domingo_hasta_t', 'domingo_turnos', 'activo', 'lunes_web', 'martes_web', 'miercoles_web', 'jueves_web', 'viernes_web', 'sabado_web', 'domingo_web', 'fecha_limite_agenda', 'tipo_agenda', 'lunes_id_turnos_tipo_t', 'martes_id_turnos_tipo_t', 'miercoles_id_turnos_tipo_t', 'jueves_id_turnos_tipo_t', 'viernes_id_turnos_tipo_t', 'sabado_id_turnos_tipo_t', 'domingo_id_turnos_tipo_t']; // Los nombre de los campos

    // Un Medico_Especialidad tiene un solo medico
    public function medicos_especialidades_medicos(){
    	return $this->belongsTo('app/Models/MedicosModel');
    }

    // Un Medico_Especialidad tiene una sola especialidad
    public function medicos_especialidades_especialidades(){
    	return $this->belongsTo('app/Models/EspecialidadesModel');
    }

    // Un Medico_Especialidad tiene un solo empresa
    public function  medicos_especialidades_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un Medico_Especialidad puede estar en muchos Medico_Especialidad_Fechas
    public function medicos_especialidades_medicos_especialidades_fechas(){
        return $this->hasMany('app/Models/Medicos_Especialidades_FechasModel');
    }

    // Un Medico_Especialidad puede estar en muchos Lineas de Calendario
    public function medicos_especialidades_calendario_feriados_lineas(){
        return $this->hasMany('app/Models/Calendario_Feriados_LineasModel');
    }

    // Un Medico_Especialidad puede estar en muchos Medico_Especialidad_Agenda
    public function medicos_especialidades_medicos_especialidades_agenda(){
        return $this->hasMany('app/Models/Medicos_Especialidades_AgendaModel');
    }
}
