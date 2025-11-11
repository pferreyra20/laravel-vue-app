<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Condicion_IVAModel extends Model
{
	protected $table = 'condicion_iva';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'descripcion']; // Los nombre de los campos

    public $timestamps = false;

    // Una Condicion de IVA  puede estar en muchos empresas
    public function condicion_iva_empresas(){
        return $this->hasMany('app/Models/EmpresasModel');
    }

    // Una Condicion de IVA  puede estar en muchos condicion de iva por empresa
    public function condicion_iva_condicion_iva_empresas(){
        return $this->hasMany('app/Models/Condicion_IVA_EmpresasModel');
    }
}
