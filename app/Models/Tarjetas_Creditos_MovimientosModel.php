<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Tarjetas_Creditos_MovimientosModel extends Model
{
    protected $table = 'tarjetas_creditos_movimientos';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_tarjeta_credito', 'fecha', 'fecha_caja', 'id_tipo_comprobante', 'sucursal', 'numero', 'lote', 'cupon', 'cuotas', 'total', 'gravado', 'iva', 'exento', 'no_gravado', 'retenciones', 'id_ventas', 'id_movimiento_caja', 'liquidado', 'observacion', 'id_user']; // Los nombre de los campos

    // Un movimiento de tarjeta tiene una sola Empresa
    public function tarjetas_creditos_movimientos_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un movimiento de tarjeta tiene una sola tarjeta
    public function tarjetas_creditos_movimientos_tarjetas_creditos(){
    	return $this->belongsTo('app/Models/Tarjetas_CreditosModel');
    }

    // Un Tipo de comprobante tiene un solo movimiento de tarjeta
    public function tarjetas_creditos_movimientos_tipo_comprobantes(){
    	return $this->belongsTo('app/Models/Tipo_ComprobantesModel');
    }

    // Un movimiento de tarjeta tiene un solo usuario
    public function tarjetas_creditos_movimientos_users(){
        return $this->belongsTo('app/User');
    }

}
