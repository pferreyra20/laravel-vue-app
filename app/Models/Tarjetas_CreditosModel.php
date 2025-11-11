<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Tarjetas_CreditosModel extends Model
{
    protected $table = 'tarjetas_creditos';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'descripcion', 'cuit', 'activo', 'id_condicion_iva_empresa']; // Los nombre de los campos

    // Una Obra Social tiene una sola Empresa
    public function tarjetas_creditos_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Una Tarjeta de credito tiene una sola condicion de IVA
    public function tarjetas_creditos_condicion_iva_empresas(){
    	return $this->belongsTo('app/Models/Condicion_IVA_EmpresasModel');
    }

    // Una Tarjeta puede estar en muchos movimientos de tarjetas
    public function tarjetas_creditos_tarjetas_creditos_movimientos(){
        return $this->hasMany('app/Models/Tarjetas_Creditos_MovimientosModel');
    }
}
