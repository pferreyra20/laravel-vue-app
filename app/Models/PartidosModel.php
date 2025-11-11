<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class PartidosModel extends Model
{
	protected $table = 'partidos';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_provincia', 'descripcion']; // Los nombre de los campos

    public $timestamps = false;

    // Un Partido tiene una sola Provinccia
    public function partidos_provincias(){
    	return $this->belongsTo('app/Models/ProvinciasModel');
    }

    // Un Partido puede estar en muchas Localidades
    public function partidos_localidades(){
    	return $this->hasMany('app/Models/LocalidadesModel');
    }
}
