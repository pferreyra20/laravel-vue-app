<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Ingresos_DetalleModels extends Model
{
	protected $table = 'ingresos_detalle';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['idingreso', 'idarticulo', 'cantidad', 'precio']; 

     public $timestamps = false;
}
