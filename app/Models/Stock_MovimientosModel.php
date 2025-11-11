<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock_MovimientosModel extends Model
{
    protected $table = 'stock_movimientos';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_user', 'fecha', 'numero', 'operacion', 'observacion']; // Los nombre de los campos

    // Un Articulo tiene una sola Empresa
    public function stock_movimientos_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un turno tiene un solo usuarios
    public function stock_movimientos_users(){
    	return $this->belongsTo('app/User');
    }

    // Un movimiento de stock puede estar en muchos stock_movimientos_lineas
    public function stock_movimientos_stock_movimientos_lineas(){
        return $this->hasMany('app/Models/Stock_Movimientos_LineasModel');
    }
}
