<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Pacientes_RecomendacionesModel extends Model
{
    protected $table = 'pacientes_recomendaciones';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'descripcion', 'activo']; // Los nombre de los campos

    // Una Obra Social tiene una sola Empresa
    public function pacientes_recomendaciones_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }
}
