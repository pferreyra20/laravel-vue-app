<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaisesModel extends Model
{
    protected $table = 'paises';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'descripcion', 'codigo_area']; // Los nombre de los campos

    public $timestamps = false;

    // Un Pais puede estar en muchas provincias
    public function paises_provincias(){
    	return $this->hasMany('app/Models/ProvinciasModel');
    }

    // Un Pais puede estar en muchos pacientes
    public function paises_pacientes(){
    	return $this->hasMany('app/Models/PacientesModel');
    }

    // Un Pais puede estar en muchos medicos
    public function paises_medicos(){
    	return $this->hasMany('app/Models/MedicosModel');
    }

    // Un Pais puede estar en muchos Empresa Facturacion
    public function paises_empresas_facturacion(){
    	return $this->hasMany('app/Models/Empresas_FacturacionModel');
    }
}
