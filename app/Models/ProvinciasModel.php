<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class ProvinciasModel extends Model
{
	protected $table = 'provincias';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'descripcion', 'id_pais']; // Los nombre de los campos

    public $timestamps = false;

    // Una provincia tiene un solo pais
    public function provincias_paises(){
    	return $this->belongsTo('app/Models/PaisesModel');
    }

    // Una Provincia puede estar en muchos Partidos
    public function provincias_partidos(){
    	return $this->hasMany('app/Models/PartidosModel');
    }
}
