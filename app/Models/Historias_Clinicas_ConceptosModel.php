<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Historias_Clinicas_ConceptosModel extends Model
{
    protected $table = 'historias_clinicas_conceptos';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'descripcion', 'nota', 'activo', 'orden', 'tipo']; // Los nombre de los campos

    // Un Concepto tiene una sola Empresa
    public function historias_clinicas_conceptos_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un Concepto puede estar en muchos lineas de historias clinicas
    public function historias_clinicas_conceptos_pacientes_historias_clinicas_lineas(){
        return $this->hasMany('app/Models/Pacientes_Historias_Clinicas_LineasModel');
    }
}
