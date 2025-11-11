<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Parametros_GeneralesModel;

class Parametros_GeneralesController extends Controller
{
	public function select(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $select = Parametros_GeneralesModel::selectraw('*, current_date as fecha_actual')
                ->where('id_empresa', '=', \Auth::user()->id_empresa)
        		->get();    

        return [ 'select' => $select ];
    }

    public function update(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        // Update
        $table = Parametros_GeneralesModel::findOrFail($request->id);  

        $table->id_obra_social_particular = $request->id_obra_social_particular;
        $table->id_tipo_comprobantes_caja_turnos = $request->id_tipo_comprobantes_caja_turnos;
        $table->id_tipo_comprobantes_caja_abonos = $request->id_tipo_comprobantes_caja_abonos;
        $table->id_tipo_comprobantes_ventas_facturas = $request->id_tipo_comprobantes_ventas_facturas;
        $table->id_tipo_comprobantes_ventas_nota_credito = $request->id_tipo_comprobantes_ventas_nota_credito;
        $table->id_tipo_comprobantes_ventas_nota_debito = $request->id_tipo_comprobantes_ventas_nota_debito;
        $table->id_tipo_comprobantes_caja_egreso_medicos = $request->id_tipo_comprobantes_caja_egreso_medicos;
        $table->id_tipo_comprobantes_caja_ingreso_medicos = $request->id_tipo_comprobantes_caja_ingreso_medicos;
        $table->id_tipo_comprobantes_caja_egreso_pacientes = $request->id_tipo_comprobantes_caja_egreso_pacientes;
        $table->id_tipo_comprobantes_caja_ingreso_pacientes = $request->id_tipo_comprobantes_caja_ingreso_pacientes;
        $table->id_tipo_comprobantes_tarjetas_ingreso = $request->id_tipo_comprobantes_tarjetas_ingreso;
        $table->id_tipo_comprobantes_tarjetas_egreso = $request->id_tipo_comprobantes_tarjetas_egreso;
        $table->fecha_cierre_caja = $request->fecha_cierre_caja;
        $table->id_condicion_iva_empresa_cf = $request->id_condicion_iva_empresa_cf;
        $table->id_condicion_iva_empresa_ri = $request->id_condicion_iva_empresa_ri;
        $table->id_tipo_comprobantes_caja_egreso_obra_social = $request->id_tipo_comprobantes_caja_egreso_obra_social;
        $table->id_tipo_comprobantes_caja_ingreso_obra_social = $request->id_tipo_comprobantes_caja_ingreso_obra_social;
        $table->id_tipo_comprobantes_caja_recibo_cobranza = $request->id_tipo_comprobantes_caja_recibo_cobranza;
        $table->id_tipo_comprobantes_caja_orden_pago = $request->id_tipo_comprobantes_caja_orden_pago;
        $table->tipo_sistema = $request->tipo_sistema;
        $table->envia_sms = $request->envia_sms;
        $table->mensaje_sms = $this->if_null($request->mensaje_sms);
        $table->tipo_forma_pago = $request->tipo_forma_pago;
        $table->tiempo_sms = $request->tiempo_sms;
        $table->mensaje_whatsapp = $this->if_null($request->mensaje_whatsapp);
        $table->obra_social_agenda = $request->obra_social_agenda;
        $table->observacion_agenda = $request->observacion_agenda;
        $table->celular_agenda = $request->celular_agenda;
        $table->ficha_agenda = $request->ficha_agenda;
        $table->agenda_espera = $request->agenda_espera;
        $table->portal_pacientes = $request->portal_pacientes;
        $table->id_obra_social_prestacion_particular = $request->id_obra_social_prestacion_particular;
        $table->envia_email_reserva = $request->envia_email_reserva;
        $table->asunto_email_reserva = $this->if_null($request->asunto_email_reserva);
        $table->mensaje_email_reserva = $this->if_null($request->mensaje_email_reserva);
        $table->descuentos_prestaciones = $request->descuentos_prestaciones;
        $table->descuentos_generales = $request->descuentos_generales;
        $table->tipo_cierre_caja = $request->tipo_cierre_caja;
        $table->pacientes_email_unique = $request->pacientes_email_unique;
        $table->portal_pacientes_tipo = $request->portal_pacientes_tipo;
        $table->id_pais = $request->id_pais;
        $table->whatsapp = $request->whatsapp;
        $table->whatsapp_token = $this->if_null($request->whatsapp_token);
        $table->whatsapp_phoneid = $this->if_null($request->whatsapp_phoneid);
        $table->whatsapp_version = $this->if_null($request->whatsapp_version);
        $table->whatsapp_token_webhook = $this->if_null($request->whatsapp_token_webhook);
        $table->whatsapp_plantilla = $this->if_null($request->whatsapp_plantilla);
        $table->whatsapp_plantilla_turnos = $this->if_null($request->whatsapp_plantilla_turnos);
        $table->whatsapp_mensaje_turnos = $this->if_null($request->whatsapp_mensaje_turnos);
        $table->alerta_notas_cumpleanos = $request->alerta_notas_cumpleanos;
        $table->envia_email_cancela = $request->envia_email_cancela;
        $table->asunto_email_cancela = $this->if_null($request->asunto_email_cancela);
        $table->mensaje_email_cancela = $this->if_null($request->mensaje_email_cancela);
        $table->turnos_normal_obra_social_particular = $request->turnos_normal_obra_social_particular;
        $table->visualizar_saldo_sesiones = $request->visualizar_saldo_sesiones;
        $table->facturacion_electronica = $request->facturacion_electronica;
        $table->facturacion_electronica_limite_cf = $request->facturacion_electronica_limite_cf;
        $table->archivos_historias_clinicas = $request->archivos_historias_clinicas;
        $table->fecha_inicio_stock = $request->fecha_inicio_stock;
        $table->informacion_detallada_abonos_lineas = $request->informacion_detallada_abonos_lineas;
        $table->cancela_turnos_finalizados = $request->cancela_turnos_finalizados;
        
        $table->save();
    }

    private function if_null($valor) {
    	$this->$valor = (is_null($valor) || empty($valor) || strlen($valor) < 1 ? '' : $valor);

    	return $this->$valor;
    }
}
