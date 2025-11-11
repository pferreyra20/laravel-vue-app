<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class MedicosModel extends Model
{
    protected $table = 'medicos';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'apellido', 'nombre', 'matricula', 'cuit', 'domicilio', 'id_localidad', 'e_mail', 'telefono', 'porcentaje', 'activo', 'id_condicion_iva_empresa', 'id_pais', 'firma_digital']; // Los nombre de los campos

    // Una Medico puede estar en muchas Medicos_Especialidades
    public function medicos_medicos_especialidades(){
    	return $this->hasMany('app/Models/Medicos_EspecialidadesModel');
    }

    // Una Medico puede estar en muchos turnos
    public function medicos_turnos(){
    	return $this->hasMany('app/Models/TurnosModel');
    }

    // Un medico tiene un solo empresa
    public function medicos_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un medico tiene una sola condicion de IVA
    public function medicos_condicion_iva_empresas(){
        return $this->belongsTo('app/Models/Condicion_IVA_EmpresasModel');
    }

    // Un Medico tiene un solo Pais
    public function medicos_paises(){
    	return $this->belongsTo('app/Models/PaisesModel');
    }
}
