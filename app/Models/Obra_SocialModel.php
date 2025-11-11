<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Obra_SocialModel extends Model
{
	protected $table = 'obra_social';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'descripcion', 'cuit', 'activo', 'id_condicion_iva_empresa']; // Los nombre de los campos

    // Una Obra Social tiene una sola Empresa
    public function obra_social_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Una Obra Social tiene una sola condicion de IVA
    public function obra_social_condicion_iva_empresas(){
    	return $this->belongsTo('app/Models/Condicion_IVA_EmpresasModel');
    }

    // Una ObraSocial puede estar en muchos Pacientes
    public function obra_social_pacientes(){
    	return $this->hasMany('app/Models/PacientesModel');
    }

    // Una Obra Social puede estar en muchas Prestaciones
    public function obra_social_prestaciones(){
        return $this->hasMany('app/Models/Obra_Social_PrestacionesModel');
    }

    // Una Obra Social puede estar en pacientes_abonos_lineas
    public function obra_social_pacientes_abonos_lineas(){
        return $this->hasMany('app/Models/Pacientes_Abonos_LineasModel');
    }
}
