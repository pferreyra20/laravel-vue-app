<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Ventas_IVAModel extends Model
{
    protected $table = 'ventas_iva';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_ventas', 'tasa_iva', 'descripcion', 'iva', 'gravado']; // Los nombre de los campos

    // Una Linea tiene un solo empresa
    public function ventas_iva_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Una Linea tiene una sola venta
    public function ventas_iva_ventas(){
        return $this->belongsTo('app/Models/VentasModel');
    }
}
