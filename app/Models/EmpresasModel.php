<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class EmpresasModel extends Model
{
    protected $table = 'empresas';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'descripcion', 'cuit']; // Los nombre de los campos


    // Una Empresa puede estar en muchos pacientes
    public function empresas_pacientes(){
        return $this->hasMany('app/Models/PacientesModel');
    }

    // Una Empresa puede estar en muchos abonos
    public function empresas_pacientes_abonos(){
        return $this->hasMany('app/Models/Pacientes_AbonosModel');
    }

    // Una Empresa puede estar en muchos lineas de abonos
    public function empresas_pacientes_abonos_lineas(){
        return $this->hasMany('app/Models/Pacientes_Abonos_LineasModel');
    }

    // Una Empresa puede estar en muchas Historias clinicas
    public function empresas_pacientes_historias_clinicas(){
        return $this->hasMany('app/Models/Pacientes_Historias_ClinicasModel');
    }

    // Una Empresa puede estar en muchas Fichas de quiropraxia
    public function empresas_pacientes_ficha_quiropraxia(){
        return $this->hasMany('app/Models/Pacientes_Ficha_QuiropraxiaModel');
    }

    // Una Empresa puede estar en muchas obras sociales
    public function empresas_obra_social(){
        return $this->hasMany('app/Models/Obra_SocialModel');
    }

    // Una Empresa puede estar en muchas prestaciones
    public function empresas_obra_social_prestaciones(){
        return $this->hasMany('app/Models/Obra_Social_PrestacionesModel');
    }

    // Una Empresa puede estar en muchas prestacioens historiales
    public function empresas_obra_social_prestaciones_historial(){
        return $this->hasMany('app/Models/Obra_Social_Prestaciones_HistorialModel');
    }

    // Una Empresa puede estar en muchas prestacioens historiales
    public function empresas_parametros_generales(){
        return $this->hasMany('app/Models/Parametros_GeneralesModel');
    }

    // Una Empresa puede estar en muchos conceptos de historias clinicas
    public function empresas_historias_clinicas_conceptos(){
        return $this->hasMany('app/Models/Historias_Clinicas_ConceptosModel');
    }

    // Una Empresa puede estar en muchos lineas de historias clinicas
    public function empresas_pacientes_historias_clinicas_lineas(){
        return $this->hasMany('app/Models/Pacientes_Historias_Clinicas_LineasModel');
    }

    // Una Empresa puede estar en muchos tipos de turnos
    public function empresas_turnos_tipo(){
        return $this->hasMany('app/Models/Turnos_TipoModel');
    }

    // Una Empresa puede estar en muchos turnos
    public function empresas_turnos(){
        return $this->hasMany('app/Models/TurnosModel');
    }

    // Una Empresa puede estar en muchos turnos lineas
    public function empresas_turnos_lineas(){
        return $this->hasMany('app/Models/Turnos_LineasModel');
    }

    // Una Empresa puede estar en muchos turnos lineas prestaciones
    public function empresas_turnos_lineas_prestaciones(){
        return $this->hasMany('app/Models/Turnos_Lineas_PrestacionesModel');
    }

    // Una Empresa puede estar en muchos medicos
    public function empresas_medicos(){
        return $this->hasMany('app/Models/MedicosModel');
    }

    // Una Empresa puede estar en muchos especialidades
    public function empresas_especialidades(){
        return $this->hasMany('app/Models/EspecialidadesModel');
    }

    // Una Empresa puede estar en muchos medicos_especialidades
    public function empresas_medicos_especialidades(){
        return $this->hasMany('app/Models/Medicos_EspecialidadesModel');
    }

    // Una Empresa puede estar en muchos tipos de comprobantes
    public function empresas_tipo_comprobantes(){
        return $this->hasMany('app/Models/Tipo_ComprobantesModel');
    }

    // Una Empresa puede estar en muchas sucursales
    public function empresas_sucursales(){
        return $this->hasMany('app/Models/SucursalesModel');
    }

    // Una Empresa puede estar en muchas tarjetas de creditos
    public function empresas_tarjetas_creditos(){
        return $this->hasMany('app/Models/Tarjetas_CreditosModel');
    }

    // Una Empresa puede estar en muchas movimientos tarjetas de creditos
    public function empresas_tarjetas_creditos_movimientos(){
        return $this->hasMany('app/Models/Tarjetas_Creditos_MovimientosModel');
    }

    // Una Empresa puede estar en muchas bancos
    public function empresas_bancos(){
        return $this->hasMany('app/Models/BancosModel');
    }

    // Una Empresa puede estar en muchas bancos sucursales
    public function empresas_bancos_sucursales(){
        return $this->hasMany('app/Models/Bancos_SucursalesModel');
    }

    // Una Empresa puede estar en muchas bancos propios
    public function empresas_bancos_propios(){
        return $this->hasMany('app/Models/Bancos_PropiosModel');
    }

    // Una Empresa puede estar en muchos movimientos de caja
    public function empresas_movimientos_caja(){
        return $this->hasMany('app/Models/Movimientos_CajaModel');
    }

    // Una Empresa puede estar en muchos condicion de iva
    public function empresas_condicion_iva_empresas(){
        return $this->hasMany('app/Models/Condicion_IVA_EmpresasModel');
    }

    // Una Empresa puede estar en muchos condicion de iva
    public function empresas_bancos_propios_movimientos(){
        return $this->hasMany('app/Models/Bancos_Propios_MovimientosModel');
    }

    // Una Empresa puede estar en muchos cheques
    public function empresas_cheques_terceros(){
        return $this->hasMany('app/Models/Cheques_TercerosModel');
    }

    // Una Empresa puede estar en pagos
    public function empresas_pagos(){
        return $this->hasMany('app/Models/PagosModel');
    }

    // Una Empresa puede estar en profesiones
    public function empresas_pacientes_profesiones(){
        return $this->hasMany('app/Models/Pacientes_ProfesionesModel');
    }

    // Una Empresa puede estar en recomendaciones
    public function empresas_pacientes_recomendaciones(){
        return $this->hasMany('app/Models/Pacientes_RecomendacionesModel');
    }

    // Una Empresa puede estar en muchas notas
    public function empresas_notas(){
        return $this->hasMany('app/Models/NotasModel');
    }

    // Una Empresa puede estar en muchas abonos intenas
    public function empresas_pacientes_abonos_lineas_internas(){
        return $this->hasMany('app/Models/Pacientes_Abonos_Lineas_InternasModel');
    }

    // Una Empresa puede estar en muchas tasa de iva
    public function empresas_tasas_iva(){
        return $this->hasMany('app/Models/Tasas_IVAModel');
    }

    // Una Empresa puede estar en muchas empresas de facturacion
    public function empresas_empresas_facturacion(){
        return $this->hasMany('app/Models/Empresas_FacturacionModel');
    }

    // Una Empresa puede estar en muchas ventas
    public function empresas_ventas(){
        return $this->hasMany('app/Models/VentasModel');
    }

    // Una Empresa puede estar en muchas ventas lineas
    public function empresas_ventas_lineas(){
        return $this->hasMany('app/Models/Ventas_LineasModel');
    }

    // Una Empresa puede estar en muchas ventas iva
    public function empresas_ventas_iva(){
        return $this->hasMany('app/Models/Ventas_IVAModel');
    }

    // Una Empresa puede estar en muchas historias clinicas tecnicas
    public function empresas_historias_clinicas_tecnicas(){
        return $this->hasMany('app/Models/Historias_Clinicas_TecnicasModel');
    }

    // Una Empresa puede estar en muchas pacientes historias clinicas tecnicas
    public function empresas_pacientes_historias_clinicas_tecnicas(){
        return $this->hasMany('app/Models/Pacientes_Historias_Clinicas_TecnicasModel');
    }

    // Una Empresa puede estar en muchos log de ususarios
    public function empresas_users_log(){
        return $this->hasMany('app/Models/users_logModel');
    }

    // Una Empresa puede estar en muchos log de ususarios acciones
    public function empresas_users_log_acciones(){
        return $this->hasMany('app/Models/Users_Log_AccionesModel');
    }

    // Una Empresa puede estar en muchos log de medicos_especialidades_fecha
    public function empresas_medicos_especialidades_fechas(){
        return $this->hasMany('app/Models/Medicos_Especialidades_FechasModel');
    }

    // Una Empresa puede estar en muchos whatsapp
    public function empresas_whatsapp(){
        return $this->hasMany('app/Models/WhatsAppModel');
    }

    // Una Empresa puede estar en muchos calendarios
    public function empresas_calendario_feriado(){
        return $this->hasMany('app/Models/Calendario_FeriadosModel');
    }

    // Una Empresa puede estar en muchos calendarios lineas
    public function empresas_calendario_feriado_lineas(){
        return $this->hasMany('app/Models/Calendario_Feriados_LineasModel');
    }

    // Una Empresa puede estar en muchos empresas_facturacion ws
    public function empresas_empresas_facturacion_ws(){
        return $this->hasMany('app/Models/Empresas_Facturacion_WSModel');
    }

    // Una Empresa puede estar en muchos historias clinicas archivos
    public function empresas_pacientes_historias_clinicas_archivos(){
        return $this->hasMany('app/Models/Pacientes_Historias_Clinicas_ArchivosModel');
    }

     // Una Empresa puede estar en muchos medico_especialidad_agenda
     public function empresas_medicos_especialidades_agenda(){
        return $this->hasMany('app/Models/Medicos_Especialidades_AgendaModel');
    }

    // Una Empresa puede estar en muchos rubros
    public function empresas_rubros(){
        return $this->hasMany('app/Models/RubrosModel');
    }

    // Una Empresa puede estar en muchos articulos
    public function empresas_articulos(){
        return $this->hasMany('app/Models/ArticulosModel');
    }

    // Una Empresa puede estar en muchos stock_movimientos
    public function empresas_stock_movimientos(){
        return $this->hasMany('app/Models/Stock_MovimientosModel');
    }

    // Una Empresa puede estar en muchos stock_movimientos_lineas
    public function empresas_stock_movimientos_lineas(){
        return $this->hasMany('app/Models/Stock_Movimientos_LineasModel');
    }

    // Una Empresa puede estar en muchos historias_clinicas_tecnicas_etapas
    public function empresas_historias_clinicas_tecnicas_etapas(){
        return $this->hasMany('app/Models/Historias_Clinicas_Tecnicas_EtapasModel');
    }
}
