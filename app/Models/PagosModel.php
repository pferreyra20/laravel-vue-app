<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class PagosModel extends Model
{
    protected $table = 'pagos';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_movimientos_caja_pago', 'id_movimientos_caja', 'id_ventas', 'id_compras', 'cancela']; // Los nombre de los campos


    // Un Pago tiene una sola Empresa
    public function pagos_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un Pago tiene un solo movimiento de caja origen
    public function pagos_movimientos_caja(){
        return $this->belongsTo('app/Models/Movimientos_CajaModel');
    }
}
