<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class TurnosModel extends Model
{
	protected $table = 'turnos';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'fecha', 'id_medico', 'id_especialidad', 'turnos_total', 'turnos_disponibles', 'anulado', 'turnos_reservados', 'turnos_continuacion', 'turnos_finalizados', 'turnos_anulados', 'turnos_finalizados_en_espera', 'turnos_finalizados_inasistencia', 'minutos', 'atencion', 'feriado', 'turno_manual']; // Los nombre de los campos

    // Un turno tiene un solo medico
    public function turnos_medicos(){
    	return $this->belongsTo('app/Models/MedicosModel');
    }

    // Un turno tiene una solo especialidad
    public function turnos_especialidades(){
    	return $this->belongsTo('app/Models/EspecialidadesModel');
    }

    // Una turno puede estar en muchos turnos_lineas
    public function turnos_turnos_lineas(){
    	return $this->hasMany('app/Models/Turnos_LineasModel');
    }

    // Un turno tiene un solo empresa
    public function turnos_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }
}
