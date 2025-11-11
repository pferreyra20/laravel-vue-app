<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Historias_Clinicas_Tecnicas_EtapasModel extends Model
{
    protected $table = 'historias_clinicas_tecnicas_etapas';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'descripcion', 'orden']; // Los nombre de los campos

    // Un historia_clinicas_tecnicas_etapas tiene una sola Empresa
    public function historias_clinicas_tecnicas_etapas_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }
}
