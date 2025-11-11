<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Cheques_TercerosModel extends Model
{
    protected $table = 'cheques_terceros';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_user', 'id_banco_sucursal', 'fecha', 'fecha_caja', 'fecha_cobro', 'fecha_baja', 'echeq', 'echeq_numero', 'titular', 'cuit_titular', 'numero', 'numero_cuenta', 'total', 'ingreso_id_ventas', 'ingreso_id_compras', 'ingreso_id_movimientos_caja', 'ingreso_id_bancos_propios_movimientos', 'ingreso_id_tarjetas_creditos_movimientos', 'baja_id_ventas', 'baja_id_compras', 'baja_id_movimientos_caja', 'baja_id_bancos_propios_movimientos', 'baja_id_tarjetas_creditos_movimientos', 'observacion']; // Los nombre de los campos

    // Un cheque tiene una sola Empresa
    public function cheques_terceros_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un cheque tiene un solo usuarios
    public function cheques_terceros_users(){
        return $this->belongsTo('app/User');
    }

    // Un cheque tiene un sola sucursal
    public function cheques_terceros_bancos_sucursales(){
        return $this->belongsTo('app/Models/Bancos_SucursalesModel');
    }

}
