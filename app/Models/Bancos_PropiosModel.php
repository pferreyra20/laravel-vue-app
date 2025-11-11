<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Bancos_PropiosModel extends Model
{
    protected $table = 'bancos_propios';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_banco_sucursal', 'descripcion', 'numero', 'cbu', 'alias', 'activo']; // Los nombre de los campos

    // Un banco propio tiene una sola Empresa
    public function bancos_propios_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    //Una banco propio tiene un sola sucursal
    public function bancos_propios_bancos_sucursales(){
    	return $this->belongsTo('app/Models/Bancos_SucursalesModel');
    }

    // Una banco puede estar en muchos movimientos de bancos propios
    public function bancos_propios_bancos_propios_movimientos(){
        return $this->hasMany('app/Models/Bancos_Propios_MovimientosModel');
    }
}
