<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class PacientesModel extends Model
{
	protected $table = 'pacientes';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'apellido', 'nombre', 'dni', 'id_localidad', 'domicilio', 'fecha_nacimiento', 'genero', 'fecha_alta', 'e_mail', 'telefono', 'celular', 'id_obra_social_1', 'nro_afiliado_1', 'nro_plan_1', 'id_obra_social_2', 'nro_afiliado_2', 'nro_plan_2', 'activo', 'ficha', 'id_paciente_recomendacion', 'id_paciente_profesion', 'id_paciente_suma', 'importado', 'nombre_apellido', 'apellido_nombre', 'activo_web', 'password', 'remember_token', 'id_pais', 'id_medico_cabecera', 'id_pais_codigo_area', 'whatsapp_titular', 'observacion']; // Los nombre de los campos


    // Un Paciente tiene una sola Empresa
    public function pacientes_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un Paciente tiene una sola ObraSocial
    public function pacientes_obra_social(){
    	return $this->belongsTo('app/Models/Obra_SocialModel');
    }

    // Un pacientes puede estar en muchas historias clinicas
    public function pacientes_pacientes_historias_clinicas(){
    	return $this->hasMany('app/Models/Pacientes_Historias_ClinicasModel');
    }

    // Un Paciente tiene una ficha de quiropraxia
    public function pacientes_pacientes_ficha_quiropraxia(){
        return $this->belongsTo('app/Models/Pacientes_Ficha_QuiropraxiaModel');
    }

    // Un pacientes puede estar en muchos abonos
    public function pacientes_pacientes_abonos(){
        return $this->hasMany('app/Models/Pacientes_AbonosModel');
    }

    // Un Paciente tiene un solo Pais
    public function pacientes_paises(){
    	return $this->belongsTo('app/Models/PaisesModel');
    }
}
