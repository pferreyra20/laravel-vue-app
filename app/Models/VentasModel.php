<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class VentasModel extends Model
{
    protected $table = 'ventas';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_empresa_facturacion', 'id_user', 'fecha', 'vencimiento', 'tipo', 'id_paciente', 'id_medico', 'id_obra_social', 'id_condicion_iva_empresa', 'nombre', 'domicilio', 'cuit', 'id_localidad', 'id_tipo_comprobante', 'letra', 'sucursal', 'numero',  'condicion', 'iva', 'gravado', 'exento', 'total', 'saldo', 'fe_cae', 'fe_vencimiento', 'efectivo', 'bancos', 'cheques', 'tarjetas',  'otros', 'efectivo_efectivo', 'efectivo_tarjeta', 'efectivo_bancos', 'efectivo_cheques', 'efectivo_otros', 'entrega', 'id_turno_linea',  'id_pacientes_abonos', 'observacion', 'total_sin_descuento', 'tipo_descuento', 'descuento', 'descuento_recargo', 'id_tipo_comprobante_afip', 'tipo_documento_afip', 'prestaciones_turnos_abonos']; // Los nombre de los campos

    // Una Ventas tiene un solo empresa
    public function ventas_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Una Ventas tiene un solo empresa facturacion
    public function ventas_empresas_facturacion(){
        return $this->belongsTo('app/Models/Empresas_FacturacionModel');
    }

    // Un turno tiene un solo usuarios
    public function ventas_users(){
    	return $this->belongsTo('app/User');
    }

    // Una venta puede estar en muchas lineas
    public function ventas_ventas_lineas(){
        return $this->hasMany('app/Models/Ventas_LineasModel');
    }

    // Una venta puede estar en muchas ventas iva
    public function ventas_ventas_iva(){
        return $this->hasMany('app/Models/Ventas_IVAModel');
    }
}
