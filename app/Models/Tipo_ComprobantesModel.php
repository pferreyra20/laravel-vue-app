<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Tipo_ComprobantesModel extends Model
{
    protected $table = 'tipo_comprobantes';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'descripcion', 'abreviatura', 'origen', 'imputacion_iva', 'imputacion_caja', 'imputacion_ctacte', 'observacion', 'activo', 'tipo_condicion']; // Los nombre de los campos

    // Un tipo de comprobante tiene una sola Empresa
    public function tipo_comprobantes_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Una Tipo de comprobante puede estar en muchas sucursales
    public function tipo_comprobantes_sucursales(){
    	return $this->hasMany('app/Models/SucursalesModel');
    }

    // Una Tipo de comprobante puede estar en muchos movimientos de caja
    public function tipo_comprobantes_movimientos_caja(){
    	return $this->hasMany('app/Models/Movimientos_CajaModel');
    }

    // Una Tipo de comprobante puede estar en muchos movimientos de tarjeta
    public function tipo_comprobantes_tarjetas_creditos_movimientos(){
        return $this->hasMany('app/Models/Tarjetas_Creditos_MovimientosModel');
    }

    // Una Tipo de comprobante puede estar en muchos movimientos de bancos propios
    public function tipo_comprobantes_bancos_propios_movimientos(){
        return $this->hasMany('app/Models/Bancos_Propios_MovimientosModel');
    }
}
