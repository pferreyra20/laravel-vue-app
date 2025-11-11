<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class LocalidadesModel extends Model
{
	protected $table = 'localidades';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_partido', 'descripcion', 'codigo_postal']; // Los nombre de los campos

    public $timestamps = false;

    // Un Localidad tiene una solo Partido
    public function localidades_partidos(){
    	return $this->belongsTo('app/Models/PartidosModel');
    }
}
