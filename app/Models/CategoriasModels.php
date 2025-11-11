<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class CategoriasModels extends Model
{
    protected $table = 'categorias';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['nombre', 'descripcion', 'condicion']; // Los nombre de los campos

    // Una Categoria puede estar en muchos articulos
    public function articulos(){
    	return $this->hasMany('app/Models/ArticulosModels');
    }
}
