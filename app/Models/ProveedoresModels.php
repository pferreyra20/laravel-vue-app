<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class ProveedoresModels extends Model
{
    protected $table = 'proveedores';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'contacto', 'telefono_contacto']; // Los nombre de los campos

    public $timestamps = false;

    // Un Provedor tiene una sola personal
    public function categorias(){
    	return $this->belongsTo('app/Models/PersonasModels');
    }
}
