<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pacientes_Historias_Clinicas_ArchivosModel extends Model
{
    protected $table = 'pacientes_historias_clinicas_archivos';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_paciente_historia_clinica', 'titulo', 'path', 'tipo_archivo']; // Los nombre de los campos
    
    // Un Paciente tiene una sola Empresa
    public function pacientes_historias_clinicas_archivos_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Una Linea tiene un sola Historia Clinica
    public function pacientes_historias_clinicas_archivos_pacientes_historias_clinicas(){
    	return $this->belongsTo('app/Models/Pacientes_Historias_ClinicasModel');
    }
}
