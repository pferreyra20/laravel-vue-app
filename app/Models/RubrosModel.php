<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RubrosModel extends Model
{
    protected $table = 'rubros';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'descripcion']; // Los nombre de los campos


    // Un Paciente tiene una sola Empresa
    public function rubros_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un Rubro puede estar en muchos Articulos
    public function rubros_articulos(){
    	return $this->hasMany('app/Models/ArticulosModel');
    }
}
