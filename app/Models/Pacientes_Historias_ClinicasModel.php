<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Pacientes_Historias_ClinicasModel extends Model
{
    protected $table = 'pacientes_historias_clinicas';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_paciente', 'id_user', 'id_turnos_lineas', 'fecha', 'descripcion', 'observacion', 'leg_checks_pierna_derecha', 'leg_checks_pierna_izquierda', 'portal_paciente']; // Los nombre de los campos

    // Un Historia Clinica tiene una sola Empresa
    public function pacientes_historias_clinicas_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Una Historia clinicas tiene un solo paciente
    public function pacientes_historias_clinicas_pacientes(){
    	return $this->belongsTo('app/Models/PacientesModel');
    }

    // Una Histora Clinica tiene un solo usuarios
    public function pacientes_historias_clinicas_users(){
    	return $this->belongsTo('app/User');
    }

    // Una Historia Clinica puede estar en muchos lineas de historias clinicas
    public function pacientes_historias_clinicas_pacientes_historias_clinicas_lineas(){
        return $this->hasMany('app/Models/Pacientes_Historias_Clinicas_LineasModel');
    }

    // Una Historia Clinica puede estar en muchos tecnicas de historias clinicas
    public function pacientes_historias_clinicas_pacientes_historias_clinicas_tecnicas(){
        return $this->hasMany('app/Models/Pacientes_Historias_Clinicas_TecnicasModel');
    }

    // Una Historia Clinica puede estar en muchos archivos de historias clinicas
    public function pacientes_historias_clinicas_pacientes_historias_clinicas_archivos(){
        return $this->hasMany('app/Models/Pacientes_Historias_Clinicas_ArchivosModel');
    }
}
