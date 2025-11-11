<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Pacientes_Ficha_QuiropraxiaModel extends Model
{
    protected $table = 'pacientes_ficha_quiropraxia';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_paciente', 'id_user', 'nacimiento', 'nacimiento_descripcion', 'accidentes', 'accidentes_descripcion', 'estres', 'estres_descripcion', 'dormir', 'dormir_descripcion', 'cirugia', 'cirugia_descripcion', 'quiropraxia', 'quiropraxia_descripcion', 'dolor_hombros', 'restriccion_movimientos', 'dolor_cabeza', 'dolor_cuello', 'nauseas', 'ciatica', 'mal_humor', 'cancer', 'dolor_brazo', 'nerviosismo', 'dolor_pecho', 'enfermedad_cardiaca', 'debilidad_muscular', 'convulsiones', 'descanso_inadecuado', 'cansancio', 'accidente_cerebrovascular', 'difucultad_audicion', 'molestias_mestruales', 'dolor_lumbar', 'problemas_caminar', 'hormigueo_extremidades', 'mareo_vertigo', 'contractura_muscular', 'observacion']; // Los nombre de los campos
    
    // Un Paciente tiene una sola Empresa
    public function pacientes_ficha_quiropraxia_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Una Historia clinicas tiene un solo paciente
    public function pacientes_ficha_quiropraxia_pacientes(){
    	return $this->belongsTo('app/Models/PacientesModel');
    }

    // Una Histora Clinica tiene un solo usuarios
    public function pacientes_ficha_quiropraxia_users(){
    	return $this->belongsTo('app/User');
    }
}
