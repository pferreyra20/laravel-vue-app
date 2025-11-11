<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Parametros_GeneralesModel extends Model
{
	protected $table = 'parametros_generales';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_obra_social_particular', 'id_tipo_comprobantes_caja_turnos', 'id_tipo_comprobantes_caja_abonos', 'id_tipo_comprobantes_ventas_facturas', 'id_tipo_comprobantes_ventas_nota_credito', 'id_tipo_comprobantes_ventas_nota_debito', 'id_tipo_comprobantes_caja_egreso_medicos', 'id_tipo_comprobantes_caja_ingreso_medicos', 'id_tipo_comprobantes_caja_egreso_pacientes', 'id_tipo_comprobantes_caja_ingreso_pacientes', 'id_tipo_comprobantes_tarjetas_ingreso', 'id_tipo_comprobantes_tarjetas_egreso', 'fecha_cierre_caja', 'id_condicion_iva_empresa_cf', 'id_condicion_iva_empresa_ri', 'id_tipo_comprobantes_caja_egreso_obra_social', 'id_tipo_comprobantes_caja_ingreso_obra_social', 'id_tipo_comprobantes_caja_recibo_cobranza', 'id_tipo_comprobantes_caja_orden_pago', 'tipo_sistema', 'envia_sms', 'mensaje_sms', 'tipo_forma_pago', 'tiempo_sms', 'licencia_medicos', 'mensaje_whatsapp', 'obra_social_agenda', 'observacion_agenda', 'celular_agenda', 'ficha_agenda', 'agenda_espera', 'portal_pacientes', 'id_obra_social_prestacion_particular', 'envia_email_reserva', 'asunto_email_reserva', 'mensaje_email_reserva', 'descuentos_prestaciones', 'descuentos_generales', 'tipo_cierre_caja', 'pacientes_email_unique', 'portal_pacientes_tipo', 'estado_licencia', 'fecha_licencia', 'licencia_medicos_fragmentados', 'tipo_licencias_medicos', 'id_pais', 'whatsapp', 'whatsapp_token', 'whatsapp_phoneid', 'whatsapp_version', 'whatsapp_token_webhook', 'whatsapp_plantilla', 'whatsapp_plantilla_turnos', 'whatsapp_mensaje_turnos', 'alerta_notas_cumpleanos', 'envia_email_cancela', 'asunto_email_cancela', 'mensaje_email_cancela', 'id_users_pronet', 'turnos_normal_obra_social_particular', 'visualizar_saldo_sesiones', 'facturacion_electronica', 'facturacion_electronica_limite_cf', 'archivos_historias_clinicas', 'fecha_inicio_stock', 'informacion_detallada_abonos_lineas', 'cancela_turnos_finalizados']; // Los nombre de los campos

    public $timestamps = false;



    // Una Obra Social tiene una sola Empresa
    public function parametros_generales_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }
}
