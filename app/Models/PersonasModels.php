<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class PersonasModels extends Model
{
	protected $table = 'personas';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['nombre', 'tipo_documento', 'num_documento', 'direccion', 'telefono' ,'email']; // Los nombre de los campos


    // Una Persona puede ser un proveedor
    public function proveedores(){
    	return $this->hasOne('app/Models/ProveedoresModels');
    }

    // Una Persona puede ser un Usuario
    public function users(){
    	return $this->hasOne('app/User');
    }
}
