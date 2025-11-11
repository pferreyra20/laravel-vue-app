<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Usuarios que no estan autenticado
Route::group(['middleware'=>['guest']],function(){
	Route::get('/','Auth\LoginController@showLoginForm');
	Route::post('/login','Auth\LoginController@login')->name('login');
	Route::get('/user/recuperar_password','UsersController@recuperar_password');

	Route::get('/verify_webhook', 'WhatsAppController@verifyWebhook');	
	Route::post('/verify_webhook', 'WhatsAppController@processWebhook');
});

// Usuarios Autenticados
Route::group(['middleware'=>['auth']],function(){
	Route::post('/logout', 'Auth\LoginController@logout')->name('logout');
	//Route::get('/dashboard', 'GraficosController');	

	//Notificaciones
	Route::post('/notification/get','NotificationsController@get');
	Route::get('notification','NotificationsController@index');
	Route::post('/notification/read_at','NotificationsController@read_at');

	Route::get('/main', function () {
	    return view('dashboard.homepage');
		//return view('contenido.contenido');
	})->name('main');

	Route::group(['middleware'=>['Almacenero']],function(){});
	Route::group(['middleware'=>['Vendedor']],function(){});

	Route::group(['middleware'=>['Administrador']],function(){
		// Generales
		Route::get('/general/day_next','GeneralController@day_next');
		Route::get('/general/day_previus','GeneralController@day_previus');

		// Usuarios
		Route::get('user','UsersController@index');
		Route::post('/user/store','UsersController@store');
		Route::post('/user/update','UsersController@update');
		Route::post('/user/update_usuario','UsersController@update_usuario');
		Route::put('/user/desactivar','UsersController@desactivar');
		Route::put('/user/activar','UsersController@activar');
		Route::put('/Auth/update_password','UsersController@updatePassword');
		Route::get('/user/select_rol_medico','UsersController@select_rol_medico');
		Route::get('/user/get','UsersController@get');
		Route::get('/user/select','UsersController@select');
		Route::get('/user/select_no_actual','UsersController@select_no_actual');

		// Usuarios Log
		Route::get('user_log','Users_LogController@index');

		// Usuarion Log Acciones
		Route::get('user_log_acciones','Users_Log_AccionesController@index');
		
		// Parametros Generales
		Route::get('/parametros_generales/select','Parametros_GeneralesController@select');
		Route::put('/parametros_generales/update','Parametros_GeneralesController@update');

		// Provincias
		Route::get('provincias','ProvinciasController@index');
		Route::get('/provincias/select','ProvinciasController@select');

		// Partidos
		Route::get('/partidos','PartidosController@index');
		Route::post('/partidos/store','PartidosController@store');
		Route::put('/partidos/update','PartidosController@update');
		Route::put('/partidos/destroy','PartidosController@destroy');
		Route::get('/partidos/select','PartidosController@select');

		// Localidades
		Route::get('/localidades','LocalidadesController@index');
		Route::post('/localidades/store','LocalidadesController@store');
		Route::put('/localidades/update','LocalidadesController@update');
		Route::put('/localidades/destroy','LocalidadesController@destroy');
		Route::get('/localidades/select','LocalidadesController@select');
		Route::get('/localidades/get','LocalidadesController@get');

		// Condicion de IVA
		Route::get('condicion_iva','Condicion_IVAController@index');
		Route::post('/condicion_iva/store','Condicion_IVAController@store');
		Route::put('/condicion_iva/update','Condicion_IVAController@update');
		Route::put('/condicion_iva/destroy','Condicion_IVAController@destroy');
		Route::get('/condicion_iva/select','Condicion_IVAController@select');
		Route::get('/condicion_iva/select_general','Condicion_IVAController@select_general');

		// Obra Social
		Route::get('obra_social','Obra_SocialController@index');
		Route::post('/obra_social/store','Obra_SocialController@store');
		Route::put('/obra_social/update','Obra_SocialController@update');
		Route::put('/obra_social/destroy','Obra_SocialController@destroy');
		Route::get('/obra_social/select','Obra_SocialController@select');
		Route::get('/obra_social/get','Obra_SocialController@get');

		// Obra Social Prestaciones
		Route::get('obra_social_prestaciones','Obra_Social_PrestacionesController@index');
		Route::post('/obra_social_prestaciones/store','Obra_Social_PrestacionesController@store');
		Route::put('/obra_social_prestaciones/update','Obra_Social_PrestacionesController@update');
		Route::put('/obra_social_prestaciones/destroy','Obra_Social_PrestacionesController@destroy');
		Route::get('/obra_social_prestaciones/select','Obra_Social_PrestacionesController@select');
		Route::get('/obra_social_prestaciones/codigo','Obra_Social_PrestacionesController@codigo');
		Route::put('/obra_social_prestaciones/copia','Obra_Social_PrestacionesController@copia');
		Route::get('/obra_social_prestaciones/select_actualiza_costos','Obra_Social_PrestacionesController@select_actualiza_costos');
		Route::put('/obra_social_prestaciones/update_costos','Obra_Social_PrestacionesController@update_costos');
		Route::get('/obra_social_prestaciones/select_historial','Obra_Social_PrestacionesController@select_historial');
		Route::put('/obra_social_prestaciones/update_coseguro_abonos','Obra_Social_PrestacionesController@update_coseguro_abonos');

		// Conceptos (Historia Clinica)
		Route::get('historias_clinicas_conceptos','Historias_Clinicas_ConceptosController@index');
		Route::post('/historias_clinicas_conceptos/store','Historias_Clinicas_ConceptosController@store');
		Route::put('/historias_clinicas_conceptos/update','Historias_Clinicas_ConceptosController@update');
		Route::put('/historias_clinicas_conceptos/destroy','Historias_Clinicas_ConceptosController@destroy');
		Route::get('/historias_clinicas_conceptos/select','Historias_Clinicas_ConceptosController@select');

		// Pacientes
		Route::get('pacientes','PacientesController@index');
		Route::post('/pacientes/store','PacientesController@store');
		Route::put('/pacientes/update','PacientesController@update');
		Route::put('/pacientes/destroy','PacientesController@destroy');
		Route::get('/pacientes/select','PacientesController@select');
		Route::get('/pacientes/get','PacientesController@get');
		Route::get('/pacientes/get_dni','PacientesController@get_dni');
		Route::get('/pacientes/get_paciente_suma','PacientesController@get_paciente_suma');
		Route::get('/pacientes/ficha','PacientesController@ficha');
		Route::get('/pacientes/ficha_faltante','PacientesController@ficha_fantante');
		Route::get('/pacientes/get_pacientes_a_cargo','PacientesController@get_pacientes_a_cargo');
		Route::get('/pacientes/listado_general','PacientesController@listado_general')->name('listado_general_pdf');
		Route::get('/pacientes/listado_cumpleanos/{desde_fecha}/{hasta_fecha}','PacientesController@listado_cumpleanos')->name('listado_cumpleanos_pdf');

		// Historias Clinicas
		Route::get('historias_clinicas','Pacientes_Historias_ClinicasController@index');
		Route::get('/historias_clinicas/index_general','Pacientes_Historias_ClinicasController@index_general');
		Route::post('/historias_clinicas/store','Pacientes_Historias_ClinicasController@store');
		Route::put('/historias_clinicas/destroy','Pacientes_Historias_ClinicasController@destroy');
		Route::get('/historias_clinicas/get_lineas','Pacientes_Historias_ClinicasController@get_lineas');
		Route::get('/historias_clinicas/get_tecnicas','Pacientes_Historias_ClinicasController@get_tecnicas');
		Route::get('/historias_clinicas/get_archivos','Pacientes_Historias_ClinicasController@get_archivos');
		Route::put('/historias_clinicas/update_portal_paciente','Pacientes_Historias_ClinicasController@update_portal_paciente');
		Route::get('/historias_clinicas/listado_individual/{paciente}/{id}','Pacientes_Historias_ClinicasController@listado_individual')->name('historias_clinicas_listado_individual_pdf');
		Route::get('/historias_clinicas/listado_general/{paciente}/{desde_fecha}/{hasta_fecha}','Pacientes_Historias_ClinicasController@listado_general')->name('historias_clinicas_listado_general_pdf');
		Route::get('/historias_clinicas/listado_pacientes_historias_clinicas_tecnicas_rutina/{id_historia_clinica}','Pacientes_Historias_ClinicasController@listado_pacientes_historias_clinicas_tecnicas_rutina')->name('historias_clinicas_listado_pacientes_historias_clinicas_tecnicas_rutina_pdf');
		Route::get('/historias_clinicas/listado_pacientes_historias_clinicas_tecnicas_rutina_previsualizacion','Pacientes_Historias_ClinicasController@listado_pacientes_historias_clinicas_tecnicas_rutina_previsualizacion')->name('historias_clinicas_listado_pacientes_historias_clinicas_tecnicas_rutina_pdf');

		// Tecnicas (Historia Clinica)
		Route::get('historias_clinicas_tecnicas','Historias_Clinicas_TecnicasController@index');
		Route::post('/historias_clinicas_tecnicas/store','Historias_Clinicas_TecnicasController@store');
		Route::put('/historias_clinicas_tecnicas/update','Historias_Clinicas_TecnicasController@update');
		Route::put('/historias_clinicas_tecnicas/destroy','Historias_Clinicas_TecnicasController@destroy');
		Route::get('/historias_clinicas_tecnicas/select','Historias_Clinicas_TecnicasController@select');

		// Tecnicas Etapas (Historia Clinica)
		Route::get('historias_clinicas_tecnicas_etapas','Historias_Clinicas_Tecnicas_EtapasController@index');
		Route::post('/historias_clinicas_tecnicas_etapas/store','Historias_Clinicas_Tecnicas_EtapasController@store');
		Route::put('/historias_clinicas_tecnicas_etapas/update','Historias_Clinicas_Tecnicas_EtapasController@update');
		Route::put('/historias_clinicas_tecnicas_etapas/destroy','Historias_Clinicas_Tecnicas_EtapasController@destroy');
		Route::get('/historias_clinicas_tecnicas_etapas/select','Historias_Clinicas_Tecnicas_EtapasController@select');

		// Ficha Quiropractica
		Route::get('/ficha_quiropraxia/get','Pacientes_Ficha_QuiropraxiaController@get');
		Route::put('/ficha_quiropraxia/update','Pacientes_Ficha_QuiropraxiaController@update');

		// Abonos
		Route::get('abonos','Pacientes_AbonosController@index');
		Route::post('/abonos/store','Pacientes_AbonosController@store');
		Route::put('/abonos/update','Pacientes_AbonosController@update');
		Route::put('/abonos/destroy','Pacientes_AbonosController@destroy');
		Route::get('/abonos/numero','Pacientes_AbonosController@numero');
		Route::get('/abonos/lineas','Pacientes_AbonosController@lineas');
		Route::get('/abonos/select','Pacientes_AbonosController@select');
		Route::get('/abonos/select_lineas_no_facturados','Pacientes_AbonosController@select_lineas_no_facturados');
		Route::get('/abonos/get_abono','Pacientes_AbonosController@get_abono');
		Route::get('/abonos/get_abono_linea','Pacientes_AbonosController@get_abono_linea');
		Route::post('/abonos/edita_sesiones','Pacientes_AbonosController@edita_sesiones');
		Route::post('/abonos/edita_lineas','Pacientes_AbonosController@edita_lineas');
		Route::put('/abonos/entrega_orden_medica','Pacientes_AbonosController@entrega_orden_medica');
		Route::put('/abonos/confirma_autorizacion','Pacientes_AbonosController@confirma_autorizacion');
		Route::put('/abonos/edita_tipo_facturacion','Pacientes_AbonosController@edita_tipo_facturacion');
		Route::put('/abonos/confirma_pago','Pacientes_AbonosController@confirma_pago');
		Route::get('/abonos/get_abono_copia','Pacientes_AbonosController@get_abono_copia');
		Route::post('/abonos/store_abono_copia','Pacientes_AbonosController@store_abono_copia');
		Route::get('/abonos/listado_sesiones/{paciente}/{paciente_suma}/{abono_linea}','Pacientes_AbonosController@listado_sesiones')->name('abono_sesiones_listado_pdf');
		Route::get('/abonos/imprime_recibo/{id}','Pacientes_AbonosController@imprime_recibo')->name('abonos_recibo');
		Route::get('/abonos/listado_abonos/{desde_fecha}/{hasta_fecha}/{tipo_listado}/{porcentaje_uso}/{porcentaje}','Pacientes_AbonosController@listado_abonos')->name('abonos_listado');
		Route::get('/abonos/listado_ordenes_medicas/{desde_fecha}/{hasta_fecha}/{tipo_listado}','Pacientes_AbonosController@listado_ordenes_medicas')->name('listado_ordenes_medicas');
		Route::get('/abonos/listado_autorizaciones/{desde_fecha}/{hasta_fecha}/{tipo_listado}','Pacientes_AbonosController@listado_autorizaciones')->name('listado_autorizaciones');
		Route::get('/abonos/listado_ordenes_medicas_pagos/{desde_fecha}/{hasta_fecha}/{tipo_listado}','Pacientes_AbonosController@listado_ordenes_medicas_pagos')->name('listado_ordenes_medicas_pagos');
		Route::get('/abonos/listado_abonos_sin_turnos/{desde_fecha}/{hasta_fecha}','Pacientes_AbonosController@listado_abonos_sin_turnos')->name('listado_abonos_sin_turnos');

		// Medicos
		Route::get('medicos','MedicosController@index');
		Route::post('/medicos/store','MedicosController@store');
		Route::post('/medicos/update','MedicosController@update');
		Route::put('/medicos/destroy','MedicosController@destroy');
		Route::get('/medicos/select','MedicosController@select');
		Route::get('/medicos/select_e','MedicosController@select_e');
		Route::get('/medicos/select_all','MedicosController@select_all');

		// Especialidades
		Route::get('especialidades','EspecialidadesController@index');
		Route::post('/especialidades/store','EspecialidadesController@store');
		Route::put('/especialidades/update','EspecialidadesController@update');
		Route::put('/especialidades/destroy','EspecialidadesController@destroy');
		Route::get('/especialidades/select','EspecialidadesController@select');

		// Turnos Tipo
		Route::get('turnos_tipo','Turnos_TipoController@index');
		Route::post('/turnos_tipo/store','Turnos_TipoController@store');
		Route::put('/turnos_tipo/update','Turnos_TipoController@update');
		Route::put('/turnos_tipo/destroy','Turnos_TipoController@destroy');
		Route::get('/turnos_tipo/select','Turnos_TipoController@select');

		// Medicos Especialidades
		Route::get('medicos_especialidades','Medicos_EspecialidadesController@index');
		Route::post('/medicos_especialidades/store','Medicos_EspecialidadesController@store');
		Route::put('/medicos_especialidades/update','Medicos_EspecialidadesController@update');
		Route::put('/medicos_especialidades/destroy','Medicos_EspecialidadesController@destroy');
		Route::put('/medicos_especialidades/reorganiza','Medicos_EspecialidadesController@reorganiza');
		Route::put('/medicos_especialidades/update_agenda','Medicos_EspecialidadesController@updateAgenda');
		Route::get('/medicos_especialidades/select','Medicos_EspecialidadesController@select');
		Route::get('/medicos_especialidades/selectFechas','Medicos_EspecialidadesController@selectFechas');
		Route::get('/medicos_especialidades/agenda_dia','Medicos_EspecialidadesController@agenda_dia');
		Route::get('/medicos_especialidades/agenda_semanal','Medicos_EspecialidadesController@agenda_semanal');
		
		// Turnos
		Route::get('turnos_1','TurnosController@index_1');
		Route::get('turnos_2','TurnosController@index_2');
		Route::put('/turnos/genera_turnos','TurnosController@turnos_genera');
		Route::put('/turnos/genera_turnos_manuales','TurnosController@turnos_genera_manuales');
		Route::get('/turnos/lineas','TurnosController@turnos_lineas');
		Route::get('/turnos/lineas_semanal','TurnosController@turnos_lineas_semanal');
		Route::get('/turnos/prestaciones','TurnosController@prestaciones');
		Route::get('/turnos/prestaciones_consulta','TurnosController@prestaciones_consulta');
		Route::put('/turnos/reservar_turno','TurnosController@reservar_turno');
		Route::get('/turnos/reservar_turno_email','TurnosController@reservar_turno_email');
		Route::put('/turnos/finalizar_turno','TurnosController@finalizar_turno');
		Route::put('/turnos/finalizar_turno_espera','TurnosController@finalizar_turno_espera');
		Route::put('/turnos/nuevas_prestaciones_turno_finalizado','TurnosController@nuevas_prestaciones_turno_finalizado');
		Route::put('/turnos/cancelar_turno','TurnosController@cancelar_turno');
		Route::put('/turnos/cancelar_turnos_check','TurnosController@cancelar_turnos_check');
		Route::put('/turnos/cancelar_turno_finalizado','TurnosController@cancelar_turno_finalizado');
		Route::put('/turnos/anular_turno','TurnosController@anular_turno');
		Route::put('/turnos/anular_turnos','TurnosController@anular_turnos');
		Route::put('/turnos/anular_turnos_check','TurnosController@anular_turnos_check');
		Route::put('/turnos/reabrir_turno','TurnosController@reabrir_turno');
		Route::put('/turnos/reabrir_turnos','TurnosController@reabrir_turnos');
		Route::put('/turnos/reabrir_turnos_check','TurnosController@reabrir_turnos_check');
		Route::put('/turnos/sobreturno_turno','TurnosController@sobreturno_turno');
		Route::put('/turnos/copia_agenda_turnos','TurnosController@copia_agenda_turnos');
		Route::put('/turnos/genera_agenda_calendario','TurnosController@genera_agenda_calendario');
		Route::put('/turnos/posponer_turno','TurnosController@posponer_turnos');
		Route::put('/turnos/reservar_turno_fijos','TurnosController@reservar_turno_fijos');
		Route::put('/turnos/cancela_turno_fijos','TurnosController@cancela_turno_fijos');
		Route::put('/turnos/update_observacion_lineas','TurnosController@update_observacion_lineas');
		Route::get('/turnos/cancela_turno_fijos_select','TurnosController@cancela_turno_fijos_select');
		Route::get('/turnos/get_turno_linea','TurnosController@get_turno_Linea');
		Route::get('/turnos/get_turno_recordatorios','TurnosController@get_turno_recordatorios');
		Route::get('/turnos/get_turnos_agenda_individual','TurnosController@turnos_agenda_individual');
		Route::get('turnos/get_ultimo_turno_paciente','TurnosController@get_ultimo_turno_paciente');
		Route::get('/turnos/asigna_turnos_abono_select','TurnosController@asigna_turnos_abono_select');
		Route::put('/turnos/asigna_turnos_abono','TurnosController@asigna_turnos_abono');
		Route::get('/turnos/get_movimiento_caja_venta','TurnosController@get_movimiento_caja_venta');
		Route::get('/turnos/graficos','TurnosController@graficos');
		Route::get('/turnos/imprime_estados/{id}/{estado}/{agenda_espera}','TurnosController@imprime_estados')->name('turnos_estados_pdf');
		Route::get('/turnos/turnos_listado_paciente/{desde_fecha}/{hasta_fecha}/{dni}/{especialdiad}/{medico}','TurnosController@turnos_listado_paciente')->name('turnos_listado_paciente_pdf');
		Route::get('/turnos/turnos_listado_prestaciones/{desde_fecha}/{hasta_fecha}/{especialidades}/{medicos}/{obra_social}/{prestacion}/{tipo_estado}/{tipo_prestaciones}/{tipo_listado}/{datos_monetarios}','TurnosController@turnos_listado_prestaciones')->name('turnos_listado_prestaciones_pdf');
		Route::get('/turnos/turnos_listado_esquema_terapeutico/{tipo_esquema}/{id}/{descripcion}/{id_especialidad}/{id_medico}/{periodo}','TurnosController@turnos_listado_esquema_terapeutico')->name('turnos_listado_esquema_terapeutico_pdf');
		Route::get('/turnos/turnos_listado_medico/{desde_fecha}/{hasta_fecha}/{especialdiad}/{medico}/{monetizado}','TurnosController@turnos_listado_medico')->name('turnos_listado_medico_pdf');
		Route::get('/turnos/turnos_finalizados_recibo/{id}','TurnosController@turnos_finalizados_recibo')->name('turnos_recibo');
		Route::get('/turnos/listado_retencion_profesional/{desde_fecha}/{hasta_fecha}/{medico}','TurnosController@listado_retencion_profesional')->name('listado_retencion_profesional');
		Route::get('/turnos/turnos_listado_pacientes_unica_primera_visita/{desde_fecha}/{hasta_fecha}/{especialdiad}/{medico}','TurnosController@turnos_listado_pacientes_unica_primera_visita')->name('turnos_listado_pacientes_unica_primera_visita_pdf');
		Route::get('/turnos/listado_profesional_pacientes_sin_abono/{desde_fecha}/{hasta_fecha}/{especialdiad}/{medico}','TurnosController@listado_profesional_pacientes_sin_abono')->name('listado_profesional_pacientes_sin_abono_pdf');

		//Tipo Comprobantes
		Route::get('tipo_comprobantes','Tipo_ComprobantesController@index');
		Route::post('/tipo_comprobantes/store','Tipo_ComprobantesController@store');
		Route::put('/tipo_comprobantes/update','Tipo_ComprobantesController@update');
		Route::put('/tipo_comprobantes/destroy','Tipo_ComprobantesController@destroy');
		Route::get('/tipo_comprobantes/select','Tipo_ComprobantesController@select');
		Route::get('/tipo_comprobantes/get','Tipo_ComprobantesController@get');
		Route::get('/tipo_comprobantes/select_caja','Tipo_ComprobantesController@select_caja');
		Route::get('/tipo_comprobantes/select_pagos','Tipo_ComprobantesController@select_pagos');
		Route::get('/tipo_comprobantes/select_bancos','Tipo_ComprobantesController@select_bancos');
		Route::get('/tipo_comprobantes/select_caja_general','Tipo_ComprobantesController@select_caja_general');
		Route::get('/tipo_comprobantes/select_tarjetas_general','Tipo_ComprobantesController@select_tarjetas_general');
		Route::get('/tipo_comprobantes/select_ventas_general','Tipo_ComprobantesController@select_ventas_general');
		Route::get('/tipo_comprobantes/select_ventas','Tipo_ComprobantesController@select_ventas');
		Route::get('/tipo_comprobantes/select_afip','Tipo_ComprobantesController@select_afip');

		//Sucursales
		Route::get('sucursales','SucursalesController@index');
		Route::post('/sucursales/store','SucursalesController@store');
		Route::put('/sucursales/update','SucursalesController@update');
		Route::put('/sucursales/destroy','SucursalesController@destroy');
		Route::get('sucursales/get','SucursalesController@get');
		Route::get('sucursales/get_empresa','SucursalesController@get_empresa');

		//Movimientos de caja
		Route::get('movimientos_caja_general','Movimientos_CajaController@index_general');
		Route::get('movimientos_caja_pagos','Movimientos_CajaController@index_pagos');
		Route::post('/movimientos_caja/store','Movimientos_CajaController@store');
		Route::put('/movimientos_caja/destroy','Movimientos_CajaController@destroy');
		Route::get('/movimientos_caja/get_movimiento','Movimientos_CajaController@get_movimiento');
		Route::get('/movimientos_caja/get_movimiento_abono','Movimientos_CajaController@get_movimiento_abono');
		Route::get('/movimientos_caja/get_movimiento_abono_lineas','Movimientos_CajaController@get_movimiento_abono_lineas');
		Route::get('/movimientos_caja/get_pagos','Movimientos_CajaController@get_pagos');
		Route::get('/movimientos_caja/imprime_rc/{id}','Movimientos_CajaController@imprime_rc')->name('movimientos_caja_rc');
		Route::get('/movimientos_caja/imprime_gral/{id}','Movimientos_CajaController@imprime_gral')->name('movimientos_caja_general');

		// Tarjetas de creditos
		Route::get('tarjetas_creditos','Tarjetas_CreditosController@index');
		Route::post('/tarjetas_creditos/store','Tarjetas_CreditosController@store');
		Route::put('/tarjetas_creditos/update','Tarjetas_CreditosController@update');
		Route::put('/tarjetas_creditos/destroy','Tarjetas_CreditosController@destroy');
		Route::get('/tarjetas_creditos/select','Tarjetas_CreditosController@select');

		// Movimientos Tarjetas de creditos
		Route::get('movimientos_tarjetas_creditos/consulta','Tarjetas_Creditos_MovimientosController@index_consulta');
		Route::post('/movimientos_tarjetas_creditos/store','Tarjetas_Creditos_MovimientosController@store');
		Route::put('/movimientos_tarjetas_creditos/update','Tarjetas_Creditos_MovimientosController@update');
		Route::put('/movimientos_tarjetas_creditos/destroy','Tarjetas_Creditos_MovimientosController@destroy');
		Route::get('/movimientos_tarjetas_creditos/consulta_movimiento_caja','Tarjetas_Creditos_MovimientosController@consulta_movimientos_caja');
		Route::get('/movimientos_tarjetas_creditos/consulta_venta','Tarjetas_Creditos_MovimientosController@consulta_venta');

		//Bancos
		Route::get('bancos','BancosController@index');
		Route::post('/bancos/store','BancosController@store');
		Route::put('/bancos/update','BancosController@update');
		Route::put('/bancos/destroy','BancosController@destroy');
		Route::get('/bancos/select','BancosController@select');

		//Bancos Sucursales
		Route::get('bancos_sucursales','Bancos_SucursalesController@index');
		Route::post('/bancos_sucursales/store','Bancos_SucursalesController@store');
		Route::put('/bancos_sucursales/update','Bancos_SucursalesController@update');
		Route::put('/bancos_sucursales/destroy','Bancos_SucursalesController@destroy');
		Route::get('/bancos_sucursales/select','Bancos_SucursalesController@select');

		//Bancos Propios
		Route::get('bancos_propios','Bancos_PropiosController@index');
		Route::post('/bancos_propios/store','Bancos_PropiosController@store');
		Route::put('/bancos_propios/update','Bancos_PropiosController@update');
		Route::put('/bancos_propios/destroy','Bancos_PropiosController@destroy');
		Route::get('/bancos_propios/select','Bancos_PropiosController@select');

		// Movimientos Bancos Propio
		Route::get('movimientos_bancos_propios/consulta','Bancos_Propios_MovimientosController@index_consulta');
		Route::post('/movimientos_bancos_propios/store','Bancos_Propios_MovimientosController@store');
		Route::put('/movimientos_bancos_propios/update','Bancos_Propios_MovimientosController@update');
		Route::put('/movimientos_bancos_propios/destroy','Bancos_Propios_MovimientosController@destroy');
		Route::get('/movimientos_bancos_propios/consulta_movimiento_caja','Bancos_Propios_MovimientosController@consulta_movimientos_caja');
		Route::get('/movimientos_bancos_propios/consulta_venta','Bancos_Propios_MovimientosController@consulta_venta');

		// Cheques Terceros
		Route::get('cheques_terceros/consulta','Cheques_TercerosController@index_consulta');
		Route::post('/cheques_terceros/store','Cheques_TercerosController@store');
		Route::put('/cheques_terceros/update','Cheques_TercerosController@update');
		Route::put('/cheques_terceros/destroy','Cheques_TercerosController@destroy');
		Route::get('/cheques_terceros/consulta_movimiento_caja','Cheques_TercerosController@consulta_movimientos_caja');
		Route::get('/cheques_terceros/get_cartera','Cheques_TercerosController@get_cartera');
		Route::get('/cheques_terceros/consulta_venta','Cheques_TercerosController@consulta_venta');

		// Cuenta Corriente
		Route::get('/cuenta_corriente/get_paciente','Cuenta_CorrienteController@get_paciente');
		Route::get('/cuenta_corriente/get_medico','Cuenta_CorrienteController@get_medico');
		Route::get('/cuenta_corriente/get_obra_social','Cuenta_CorrienteController@get_obra_social');
		Route::get('/cuenta_corriente/get_saldo_paciente','Cuenta_CorrienteController@get_saldo_paciente');
		Route::get('/cuenta_corriente/saldo_pacientes_listado/{desde_fecha}/{hasta_fecha}/{origen}/{desde_dni}/{hasta_dni}/{id_medico}/{id_obra_social}/{forma}/{tipo}/{tipo_abono}','Cuenta_CorrienteController@saldo_pacientes_listado')->name('saldo_pacientes_listado_pdf');

		// Cierre de Caja
		Route::get('/cierre_caja','CierraCajaController');
		Route::get('/cierre_caja/listado/{desde_fecha}/{hasta_fecha}/{id_user}','CierraCajaController@caja_listado')->name('caja_listados_pdf');
		Route::put('/cierre_caja/cierre_caja','CierraCajaController@cierre_caja');
		Route::get('/cierre_caja/listado_paciente/{desde_fecha}/{hasta_fecha}/{id_paciente}/{tipo_abono}','CierraCajaController@caja_listado_pacientes')->name('caja_listados_pacientes_pdf');

		// Pacientes Profesiones
		Route::get('pacientes_profesiones','Pacientes_ProfesionesController@index');
		Route::post('/pacientes_profesiones/store','Pacientes_ProfesionesController@store');
		Route::put('/pacientes_profesiones/update','Pacientes_ProfesionesController@update');
		Route::put('/pacientes_profesiones/destroy','Pacientes_ProfesionesController@destroy');
		Route::get('/pacientes_profesiones/select','Pacientes_ProfesionesController@select');
		Route::get('/pacientes_profesiones/listado_pacientes/{id}','Pacientes_ProfesionesController@listado_pacientes')->name('pacientes_profesiones_listado_pacientes_pdf');

		// Pacientes Recomendaciones
		Route::get('pacientes_recomendaciones','Pacientes_RecomendacionesController@index');
		Route::post('/pacientes_recomendaciones/store','Pacientes_RecomendacionesController@store');
		Route::put('/pacientes_recomendaciones/update','Pacientes_RecomendacionesController@update');
		Route::put('/pacientes_recomendaciones/destroy','Pacientes_RecomendacionesController@destroy');
		Route::get('/pacientes_recomendaciones/select','Pacientes_RecomendacionesController@select');
		Route::get('/pacientes_recomendaciones/listado_pacientes/{id}','Pacientes_RecomendacionesController@listado_pacientes')->name('pacientes_recomendaciones_listado_pacientes_pdf');

		//Roles
		Route::get('rol','RolesController@index');
		Route::get('/rol/select','RolesController@select');

		// Notas
		Route::get('notas','NotasController@index');
		Route::post('/notas/store','NotasController@store');
		Route::put('/notas/update','NotasController@update');
		Route::put('/notas/update_escritorio','NotasController@update_escritorio');
		Route::put('/notas/archivar','NotasController@archivar');
		Route::put('/notas/destroy','NotasController@destroy');
		Route::get('/notas/select','NotasController@select');

		// Tasas IVA
		Route::get('tasas_iva','Tasas_IVAController@index');
		Route::post('/tasas_iva/store','Tasas_IVAController@store');
		Route::put('/tasas_iva/update','Tasas_IVAController@update');
		Route::put('/tasas_iva/destroy','Tasas_IVAController@destroy');
		Route::get('/tasas_iva/select','Tasas_IVAController@select');

		// Empresas Facturacion
		Route::get('empresas_facturacion','Empresas_FacturacionController@index');
		Route::post('/empresas_facturacion/store','Empresas_FacturacionController@store');
		Route::post('/empresas_facturacion/update','Empresas_FacturacionController@update');
		Route::put('/empresas_facturacion/destroy','Empresas_FacturacionController@destroy');
		Route::get('/empresas_facturacion/select','Empresas_FacturacionController@select');
		Route::get('/empresas_facturacion/get','Empresas_FacturacionController@get');
		Route::get('/empresas_facturacion/get_ws','Empresas_FacturacionController@get_ws');

		// Ventas
		Route::get('ventas','VentasController@index');
		Route::post('/ventas/store','VentasController@store');
		Route::put('/ventas/destroy','VentasController@destroy');
		Route::put('/ventas/store_movimiento_caja','VentasController@store_movimiento_caja');
		Route::get('/ventas/get_movimiento','VentasController@get_movimiento');
		Route::get('/ventas/get_movimiento_abono','VentasController@get_movimiento_abono');
		Route::get('/ventas/get_lineas','VentasController@get_lineas');
		Route::get('/ventas/get_iva','VentasController@get_iva');
		Route::get('/ventas/imprime_ventas_cae/{id}','VentasController@imprime_ventas_cae')->name('ventas_cae');
		Route::get('/ventas/listado_iva/{desde_fecha}/{hasta_fecha}/{id_empresa_facturacion}','VentasController@listado_iva')->name('ventas_iva');

		// Paises
		Route::get('paises/select','PaisesController@select');

		// WhatsApp
		Route::get('/whatsapp/contactos', 'WhatsAppController@contactos');
		Route::get('/whatsapp/chat', 'WhatsAppController@get');
		Route::get('/send_whatsapp', 'WhatsAppController@sendMenssages');
		Route::put('/whatsapp/update_number','WhatsAppController@updateNumberWhatsApp');
		Route::put('/whatsapp/update_turnos_lineas_wweb','WhatsAppController@updateTurnosLineasWWeb');
		Route::get('/descargarArchivo', 'WhatsAppController@descargarArchivo');

		// Feriados
		Route::get('calendario_feriados','Calendario_FeriadosController@index');
		Route::post('/calendario_feriados/store','Calendario_FeriadosController@store');
		Route::put('/calendario_feriados/update','Calendario_FeriadosController@update');
		Route::put('/calendario_feriados/destroy','Calendario_FeriadosController@destroy');
		Route::get('/calendario_feriados/lineas','Calendario_FeriadosController@lineas');

		// Web Service
		Route::put('/webService/indexWS','WebServiceFEController@indexWS');

		// Rubros
		Route::get('rubros','RubrosController@index');
		Route::post('/rubros/store','RubrosController@store');
		Route::put('/rubros/update','RubrosController@update');
		Route::put('/rubros/destroy','RubrosController@destroy');
		Route::get('/rubros/select','RubrosController@select');

		// Articulos
		Route::get('articulos','ArticulosController@index');
		Route::post('/articulos/store','ArticulosController@store');
		Route::put('/articulos/update','ArticulosController@update');
		Route::put('/articulos/destroy','ArticulosController@destroy');
		Route::get('/articulos/select','ArticulosController@select');
		Route::get('/articulos/get','ArticulosController@get');

		// Stock Movimientos
		Route::get('stock_movimientos','Stock_MovimientosController@index');
		Route::post('/stock_movimientos/store','Stock_MovimientosController@store');
		Route::put('/stock_movimientos/destroy','Stock_MovimientosController@destroy');
		Route::get('/stock_movimientos/numero','Stock_MovimientosController@numero');
		Route::get('/stock_movimientos/select_lineas','Stock_MovimientosController@select_lineas');

		// STOCK
		Route::get('/stock/stock_listado/{desde_fecha}/{hasta_fecha}/{id_rubro}/{desde_articulo}/{hasta_articulo}/{tipo}','StockController@stock_listado')->name('stock_listado_pdf');

	});
});

//Route::get('/home', 'HomeController@index')->name('home');
