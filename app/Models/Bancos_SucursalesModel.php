<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Bancos_SucursalesModel extends Model
{
    protected $table = 'bancos_sucursales';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_banco', 'numero', 'descripcion', 'cuit', 'activo']; // Los nombre de los campos

    // Un Banco Sucursal tiene una sola Empresa
    public function bancos_sucursales_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    //Una Sucursal tiene un solo banco
    public function bancos_sucursales_bancos(){
    	return $this->belongsTo('app/Models/BancosModel');
    }

    // Una Sucursal puede estar en muchos bancos propios
    public function bancos_sucursales_bancos_propios(){
    	return $this->hasMany('app/Models/Bancos_PropiosModel');
    }

    // Una Sucursal puede estar en muchos cheques
    public function bancos_sucursales_cheques_terceros(){
        return $this->hasMany('app/Models/Cheques_TercerosModel');
    }
}
