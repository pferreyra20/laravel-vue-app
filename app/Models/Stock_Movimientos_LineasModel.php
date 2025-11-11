<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock_Movimientos_LineasModel extends Model
{
    protected $table = 'stock_movimientos_lineas';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_stock_movimiento', 'id_articulo', 'cantidad']; // Los nombre de los campos

    // Una linea tiene una sola Empresa
    public function stock_movimientos_lineas_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Una linea tiene un solo momiviento de stock
    public function stock_movimientos_lineas_stock_movimientos(){
    	return $this->belongsTo('app/Models/Stock_MovimientosModel');
    }
}
