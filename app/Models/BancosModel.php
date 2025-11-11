<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class BancosModel extends Model
{
    protected $table = 'bancos';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'numero', 'descripcion', 'activo', 'id_condicion_iva_empresa']; // Los nombre de los campos

    // Un Banco tiene una sola Empresa
    public function bancos_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un Banco puede estar en muchas Sucursales
    public function bancos_bancos_sucursales(){
    	return $this->hasMany('app/Models/Bancos_SucursalesModel');
    }

    // Un banco tiene una sola condicion de IVA
    public function bancos_condicion_iva_empresas(){
        return $this->belongsTo('app/Models/Condicion_IVA_EmpresasModel');
    }
}
