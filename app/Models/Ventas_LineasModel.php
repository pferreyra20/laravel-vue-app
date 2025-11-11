<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Ventas_LineasModel extends Model
{
    protected $table = 'ventas_lineas';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_ventas', 'descripcion', 'tasa_iva', 'iva', 'gravado', 'exento', 'total', 'id_pacientes_abonos_lineas']; // Los nombre de los campos

    // Una Linea tiene un solo empresa
    public function ventas_lineas_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Una Linea tiene una sola venta
    public function ventas_lineas_ventas(){
        return $this->belongsTo('app/Models/VentasModel');
    }
}
