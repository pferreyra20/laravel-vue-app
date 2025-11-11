<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Bancos_Propios_MovimientosModel extends Model
{
    protected $table = 'bancos_propios_movimientos';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_banco_propio', 'fecha', 'fecha_caja', 'id_tipo_comprobante', 'sucursal', 'numero', 'total', 'gravado', 'iva', 'exento', 'no_gravado', 'retenciones', 'id_ventas', 'id_compras', 'id_tarjetas_creditos_movimientos', 'id_movimiento_caja', 'efectivo', 'cheques', 'conciliado', 'observacion', 'id_user']; // Los nombre de los campos

    // Un movimiento de tarjeta tiene una sola Empresa
    public function bancos_propios_movimientos_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un movimiento de tarjeta tiene una sola banco propio
    public function bancos_propios_movimientos_bancos_propios(){
    	return $this->belongsTo('app/Models/Bancos_PropiosModel');
    }

    // Un Tipo de comprobante tiene un solo movimiento de Banco
    public function bancos_propios_movimientos_tipo_comprobantes(){
    	return $this->belongsTo('app/Models/Tipo_ComprobantesModel');
    }

    // Un movimiento de tarjeta tiene un solo usuario
    public function bancos_propios_movimientos_users(){
        return $this->belongsTo('app/User');
    }
}
