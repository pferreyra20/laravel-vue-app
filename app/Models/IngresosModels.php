<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class IngresosModels extends Model
{
    protected $table = 'ingresos';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['idproveedor', 'idusuario', 'tipo_comprobante', 'serie_comprobante', 'num_comprobante', 'fecha_hora', 'impuesto', 'total', 'estado']; 

    // Un ingreso tiene una solo usuario
    public function usuarios(){
    	return $this->belongsTo('app/User');
    }

    // Un ingreso tiene una solo proveedor
    public function proveedores(){
    	return $this->belongsTo('app/Models/ProveedoresModels');
    }
}
