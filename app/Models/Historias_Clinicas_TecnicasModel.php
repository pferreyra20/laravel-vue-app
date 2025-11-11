<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Historias_Clinicas_TecnicasModel extends Model
{
    protected $table = 'historias_clinicas_tecnicas';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'descripcion', 'activo', 'path', 'tipo_archivo', 'id_historia_clinica_tecnica_etapa']; // Los nombre de los campos

    // Un Concepto tiene una sola Empresa
    public function historias_clinicas_tecnicas_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Una tecnica puede estar en muchas tecnicas de historias clinicas
    public function historias_clinicas_tecnicas_pacientes_historias_clinicas_tecnicas(){
        return $this->hasMany('app/Models/Pacientes_Historias_Clinicas_TecnicasModel');
    }
}
