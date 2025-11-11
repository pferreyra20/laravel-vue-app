<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Movimientos_CajaModel extends Model
{
    protected $table = 'movimientos_caja';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'fecha', 'id_tipo_comprobante', 'sucursal', 'numero', 'condicion', 'total', 'saldo', 'efectivo', 'bancos', 'cheques', 'tarjetas', 'id_turno_linea', 'id_pacientes_abonos', 'id_medico', 'id_paciente', 'observacion', 'id_user', 'id_obra_social', 'otros', 'efectivo_efectivo', 'efectivo_tarjeta', 'efectivo_bancos', 'efectivo_cheques', 'efectivo_otros', 'entrega', 'total_sin_descuento', 'tipo_descuento', 'descuento', 'descuento_recargo', 'id_pacientes_abonos_lineas', 'saldo_cantidad_abonos_lineas', 'prestaciones_turnos_abonos']; // Los nombre de los campos

    // Un movimiento de caja tiene una sola Empresa
    public function movimientos_caja_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un movinetos de cka tiene un solo tipo de comprobante
    public function movimientos_caja_tipo_comprobantes(){
    	return $this->belongsTo('app/Models/Tipo_ComprobantesModel');
    }

    // Un turno tiene un solo usuarios
    public function movimientos_caja_users(){
        return $this->belongsTo('app/User');
    }
}
