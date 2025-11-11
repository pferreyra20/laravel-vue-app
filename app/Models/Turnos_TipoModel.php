<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Turnos_TipoModel extends Model
{
    //
    protected $table = 'turnos_tipo';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'descripcion', 'minutos', 'activo']; // Los nombre de los campos

    public $timestamps = false;

    // Una Obra Social tiene una sola Empresa
    public function turnos_tipo_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }
}
