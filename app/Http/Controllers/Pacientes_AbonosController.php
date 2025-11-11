<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Pacientes_AbonosModel;
use sgt\Models\Pacientes_Abonos_LineasModel;
use sgt\Models\Movimientos_CajaModel;
use sgt\Models\Tarjetas_Creditos_MovimientosModel;
use sgt\Models\Bancos_Propios_MovimientosModel;
use sgt\Models\Cheques_TercerosModel;
use sgt\Models\Pacientes_Abonos_Lineas_InternasModel;
use sgt\Models\Users_Log_AccionesModel;
use sgt\Models\VentasModel;
use sgt\Models\Ventas_LineasModel;
use sgt\Models\Ventas_IVAModel;
use sgt\Models\PacientesModel;
use Illuminate\Support\Facades\DB;

class Pacientes_AbonosController extends Controller
{
	/**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = Pacientes_AbonosModel::join('pacientes',function($join){
                $join->on('pacientes_abonos.id_paciente','=','pacientes.id')
                     ->on('pacientes_abonos.id_empresa','=','pacientes.id_empresa');
                })
                ->select(DB::raw("pacientes_abonos.*, pacientes.dni, pacientes.apellido_nombre as paciente"))
                ->where('pacientes_abonos.id_empresa', '=', \Auth::user()->id_empresa)
                ->orderBy('pacientes_abonos.id', 'desc', 'pacientes.apellido', 'asc', 'pacientes.nombre', 'asc')
                ->paginate(14);    
        } else {
            $table = Pacientes_AbonosModel::join('pacientes',function($join){
                $join->on('pacientes_abonos.id_paciente','=','pacientes.id')
                     ->on('pacientes_abonos.id_empresa','=','pacientes.id_empresa');
                })
                ->select(DB::raw("pacientes_abonos.*, pacientes.dni, pacientes.apellido_nombre  as paciente"))
                ->where('pacientes_abonos.id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw('(UPPER(pacientes.apellido_nombre) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR UPPER(pacientes.nombre_apellido) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR CAST(pacientes_abonos.numero as VARCHAR) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).'))')
                ->orderBy('pacientes_abonos.id', 'desc', 'pacientes.apellido', 'asc', 'pacientes.nombre', 'asc')
                ->paginate(14);    
        }
        
        return [
            'pagination' => [
                'total'        => $table->total(),
                'current_page' => $table->currentPage(),
                'per_page'     => $table->perPage(),
                'last_page'    => $table->lastPage(),
                'first_item'   => $table->firstItem(),
                'last_item'    => $table->lastItem(),
            ],
            'table' => $table
        ];
    }

    public function store(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');
        
        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'fecha'=>'required',
            'id_paciente' => 'required|not_in:0'
        ];

        $messages = [
            'fecha.required'=>'La fecha es obligatoria',
            'id_paciente.not_in' => 'El paciente es obligatorio'
        ];
        $this->validate($request, $rules, $messages);

        try{
            //Inicio transaccion
            DB::beginTransaction();
            
            $abono = new Pacientes_AbonosModel;
            $abono->id_empresa = \Auth::user()->id_empresa;
            $abono->id_user = \Auth::user()->id;
            $abono->fecha = $request->fecha;
            $abono->id_paciente = $request->id_paciente;
            $abono->total_sin_descuento = $request->total_sin_descuento;
            $abono->descuento_recargo = $request->descuento_recargo;
            $abono->tipo_descuento = $request->tipo_descuento;
            $abono->descuento = $request->descuento;
            $abono->total = $request->total;
            $abono->observacion = $this->if_null($request->observacion);
            $abono->save();

            $lineas = $request->lineas; //Array de las lineas
            foreach ($lineas as $key => $value) {
                $detalles = new Pacientes_Abonos_LineasModel;
                $detalles->id_empresa = \Auth::user()->id_empresa;
                $detalles->id_pacientes_abonos = $abono->id;
                $detalles->id_especialidad = $value['id_especialidad'];
                $detalles->id_medico = $value['id_medico'];
                $detalles->id_obra_social = $value['id_obra_social'];
                $detalles->id_obra_social_prestaciones = $value['id_obra_social_prestaciones'];
                $detalles->cantidad = $value['cantidad'];
                $detalles->coseguro = $value['coseguro'];
                $detalles->tipo_descuento = $value['tipo_descuento'];
                $detalles->descuento = $value['descuento'];
                $detalles->total = $value['total'];
                $detalles->tipo_vencimiento = $value['tipo_vencimiento'];
                $detalles->saldo_cantidad = $value['cantidad'];
                $detalles->fecha_vencimiento = $value['fecha_vencimiento'];
                $detalles->observacion = $this->if_null($request->observacion);
                $detalles->orden_medica = $value['orden_medica'];
                $detalles->orden_medica_fecha = $value['orden_medica_fecha'];
                $detalles->autorizado = $value['autorizado'];
                $detalles->autorizado_fecha = $value['autorizado_fecha'];
                $detalles->tipo_facturacion = $value['tipo_facturacion'];
                $detalles->pago = $value['pago'];
                $detalles->pago_fecha = $value['pago_fecha'];
                $detalles->autorizado_token = $this->if_null($value['autorizado_token']);
                $detalles->autorizado_sesiones = $value['autorizado_sesiones'];
                $detalles->save();        
            }

            if ($request->total > 0) {
                if ($request->condicion_caja==1) {
                    $request->entrega_caja = 0;
                }

                if ($request->condicion_caja==2) {
                    $request->efectivo_caja = 0;
                    $request->bancos_caja = 0;
                    $request->cheques_caja = 0;
                    $request->tarjetas_caja = 0;
                    $request->otros_caja = 0;
                    $request->entrega_caja = 0;

                    $request->efectivo_efectivo_caja = 0;
                    $request->efectivo_tarjeta_caja = 0;
                    $request->efectivo_bancos_caja = 0;
                    $request->efectivo_cheques_caja = 0;
                    $request->efectivo_otros_caja = 0;

                    $request->saldo_caja = $request->total_caja;
                }

                if ($request->tipo_movimiento_caja == 1) {
                    $movimiento_caja = new Movimientos_CajaModel;
                    $movimiento_caja->id_empresa = \Auth::user()->id_empresa;
                    $movimiento_caja->id_user = \Auth::user()->id;
                    $movimiento_caja->fecha = $request->fecha;
                    $movimiento_caja->id_tipo_comprobante = $request->id_tipo_comprobante_caja;
                    $movimiento_caja->sucursal = $request->sucursal_caja;
                    $movimiento_caja->numero = $request->numero_caja;
                    $movimiento_caja->condicion = $request->condicion_caja;
                    $movimiento_caja->total_sin_descuento = $request->total_sin_descuento;
                    $movimiento_caja->tipo_descuento = $request->tipo_descuento;
                    $movimiento_caja->descuento = $request->descuento;
                    $movimiento_caja->descuento_recargo = $request->descuento_recargo;
                    $movimiento_caja->total = $request->total;
                    $movimiento_caja->saldo = $request->saldo_caja;
                    $movimiento_caja->efectivo = $request->efectivo_caja;
                    $movimiento_caja->bancos = $request->bancos_caja;
                    $movimiento_caja->cheques = $request->cheques_caja;
                    $movimiento_caja->tarjetas = $request->tarjetas_caja;
                    $movimiento_caja->otros = $request->otros_caja;
                    $movimiento_caja->entrega = $request->entrega_caja;
                    $movimiento_caja->efectivo_efectivo = $request->efectivo_efectivo_caja;
                    $movimiento_caja->efectivo_tarjeta = $request->efectivo_tarjeta_caja;
                    $movimiento_caja->efectivo_bancos = $request->efectivo_bancos_caja;
                    $movimiento_caja->efectivo_cheques = $request->efectivo_cheques_caja;
                    $movimiento_caja->efectivo_otros = $request->efectivo_otros_caja;
                    $movimiento_caja->id_pacientes_abonos = $abono->id;
                    $movimiento_caja->id_paciente = $request->id_paciente;
                    $movimiento_caja->observacion = $this->if_null($request->observacion);
                    
                    $movimiento_caja->save();
                } else {
                    // OBTENGO LOS DATOS DEL PACIENTE PARA INGRESAR LOS DATOS QUE CORRESPONDEN
                    $pacientes = PacientesModel::where('id_empresa', '=', \Auth::user()->id_empresa)
                    ->where('id', '=', $request->id_paciente)
                    ->get();

                    $venta = new VentasModel;
                    $venta->id_empresa = \Auth::user()->id_empresa;
                    $venta->id_empresa_facturacion = $request->id_empresa_facturacion_caja;
                    $venta->id_user = \Auth::user()->id;
                    $venta->id_pacientes_abonos = $abono->id;
                    $venta->fecha = $request->fecha;
                    $venta->vencimiento =$request->fecha;
                    $venta->tipo = 1;
                    $venta->id_paciente = $request->id_paciente;
                    $venta->id_medico = 0;
                    $venta->id_obra_social = 0;
                    $venta->id_condicion_iva_empresa = $pacientes[0]->id_condicion_iva_empresa;
                    $venta->nombre = $pacientes[0]->apellido_nombre;
                    $venta->domicilio = $this->if_null($pacientes[0]->domicilio);
                    $venta->tipo_documento_afip = $request->tipo_documento_afip_caja;
                    $venta->cuit = $this->if_null($request->cuit_caja);
                    $venta->id_localidad = $pacientes[0]->id_localidad;
                    $venta->id_tipo_comprobante = $request->id_tipo_comprobante_caja;
                    $venta->id_tipo_comprobante_afip = $request->id_tipo_comprobante_afip_caja;
                    $venta->letra = $request->letra_caja;
                    $venta->sucursal = $request->sucursal_caja;
                    $venta->numero = $request->numero_caja;
                    $venta->condicion = $request->condicion_caja;
                    $venta->total_sin_descuento = $request->total_sin_descuento;
                    $venta->descuento_recargo = $request->descuento_recargo;
                    $venta->tipo_descuento = $request->tipo_descuento;
                    $venta->descuento = $request->descuento;
                    $venta->iva = $request->iva_caja;
                    $venta->gravado = $request->gravado_caja;
                    $venta->exento = $request->exento_caja;
                    $venta->total = $request->total;
                    $venta->saldo = $request->saldo_caja;
                    $venta->efectivo = $request->efectivo_caja;
                    $venta->bancos = $request->bancos_caja;
                    $venta->cheques = $request->cheques_caja;
                    $venta->tarjetas = $request->tarjetas_caja;
                    $venta->otros = $request->otros_caja;
                    $venta->efectivo_efectivo = $request->efectivo_efectivo_caja;
                    $venta->efectivo_tarjeta = $request->efectivo_tarjeta_caja;
                    $venta->efectivo_bancos = $request->efectivo_bancos_caja;
                    $venta->efectivo_cheques = $request->efectivo_cheques_caja;
                    $venta->efectivo_otros = $request->efectivo_otros_caja;
                    $venta->entrega = $request->entrega_caja;
                    $venta->observacion = '';

                    $venta->save();

                    // Ventas lineas
                    $detallesVentas = new Ventas_LineasModel;
                    $detallesVentas->id_empresa  = \Auth::user()->id_empresa;
                    $detallesVentas->id_ventas   = $venta->id;
                    $detallesVentas->descripcion = $request->descripcion_linea_caja;
                    $detallesVentas->tasa_iva    = $request->iva_tasa_caja;
                    $detallesVentas->cantidad    = 1;
                    $detallesVentas->precio      = $request->total;
                    $detallesVentas->iva         = $request->iva_caja;
                    $detallesVentas->gravado     = $request->gravado_caja;
                    $detallesVentas->exento      = $request->exento_caja;
                    $detallesVentas->total       = $request->total;
                    $detallesVentas->save();

                    if ($request->iva_caja>0 || $request->gravado_caja>0){
                        $detallesVentas = new Ventas_IVAModel;
                        $detallesVentas->id_empresa  = \Auth::user()->id_empresa;
                        $detallesVentas->id_ventas   = $venta->id;
                        $detallesVentas->tasa_iva    = $request->iva_tasa_caja;
                        $detallesVentas->descripcion = $request->iva_descripcion_caja;
                        $detallesVentas->iva         = $request->iva_caja;
                        $detallesVentas->gravado     = $request->gravado_caja;
                        $detallesVentas->save();
                    }
                }

                // Guardo los movimientos de tarjetas
                if ($request->tipo_movimiento_caja == 1) {
                    $movTarjetas = $movimiento_caja->tarjetas;
                } else {
                    $movTarjetas = $venta->tarjetas;
                }

                if ($movTarjetas>0) {
                    $tarjetas = $request->movimientos_tarjetas;

                    if (count($tarjetas)<=0) {
                        throw new Exception('Se debe ingresar movimientos de tarjetas!!!');
                    }

                    $total_suma = 0;
                    foreach ($tarjetas as $key => $value) {
                        /*$rules = [
                            'id_tarjeta_credito'.$key => 'required|not_in:0',
                            'id_tipo_comprobante'.$key => 'required|not_in:0',
                            'sucursal'.$key => 'required|not_in:0',
                            'numero'.$key => 'required|not_in:0',
                            'lote'.$key => 'required|not_in:0',
                            'cupon'.$key => 'required|not_in:0',
                            'cuotas'.$key => 'required|not_in:0',
                            'total'=>'numeric|required|not_in:0'
                        ];

                        $messages = [
                            'id_tarjeta_credito'.$key.'.not_in' => 'TARJETAS: El banco es obligatorio',
                            'id_tipo_comprobante'.$key.'.not_in' => 'TARJETAS: El comprobante es obligatorio',
                            'sucursal'.$key.'.not_in' => 'TARJETAS: La sucural es obligatorio',
                            'numero'.$key.'.not_in' => 'TARJETAS: La numero es obligatorio',
                            'lote'.$key.'.not_in' => 'TARJETAS: El lote es obligatorio',
                            'cupon'.$key.'.not_in' => 'TARJETAS: El cupon es obligatorio',
                            'cuotas'.$key.'.not_in' => 'TARJETAS: Las cuotas son obligatorias',
                            'total'.$key.'.not_in' => 'TARJETAS: El Total no puede ser CERO'
                        ];
                        $this->validate($request, $rules, $messages);*/

                        $detalles_mc = new Tarjetas_Creditos_MovimientosModel;
                        $detalles_mc->id_user             = \Auth::user()->id;
                        $detalles_mc->id_empresa          = \Auth::user()->id_empresa;
                        $detalles_mc->id_tarjeta_credito  = $value['id_tarjeta_credito'];
                        $detalles_mc->fecha               = $request->fecha;
                        $detalles_mc->fecha_caja          = $request->fecha;
                        $detalles_mc->id_tipo_comprobante = $value['id_tipo_comprobante'];
                        $detalles_mc->sucursal            = $value['sucursal'];
                        $detalles_mc->numero              = $value['numero'];
                        $detalles_mc->lote                = $value['lote'];
                        $detalles_mc->cupon               = $value['cupon'];
                        $detalles_mc->cuotas              = $value['cuotas'];
                        $detalles_mc->total               = $value['total'];

                        if ($request->tipo_movimiento_caja == 1) {
                            $detalles_mc->id_movimiento_caja  = $movimiento_caja->id;
                        } else {
                            $detalles_mc->id_ventas = $venta->id;
                        }
                        
                        $detalles_mc->save();

                        $total_suma = $total_suma + $detalles_mc->total;
                    }

                    if ($movTarjetas != $total_suma) {
                        throw new Exception('El total de tarjetas ingresados no corresponde con el total de las cupones ingresados');
                    }
                }

                // Guardo los movimientos de bancos propios
                if ($request->tipo_movimiento_caja == 1) {
                    $movBancosPropios = $movimiento_caja->bancos;
                } else {
                    $movBancosPropios = $venta->bancos;
                }
                
                if ($movBancosPropios>0) {
                    $bancos_propios = $request->movimientos_bancos_propios;

                    if (count($bancos_propios)<=0) {
                        throw new Exception('Se debe ingresar movimientos de bancos propios!!!');
                    }

                    $total_suma = 0;
                    foreach ($bancos_propios as $key => $value) {
                        /*$rules = [
                            'id_banco_propio'.$key => 'required|not_in:0',
                            'id_tipo_comprobante'.$key => 'required|not_in:0',
                            'sucursal'.$key => 'required|not_in:0',
                            'numero'.$key => 'required|not_in:0',
                            'total'=>'numeric|required|not_in:0'
                        ];

                        $messages = [
                            'id_banco_propio'.$key.'.not_in' => 'BANCOS PROPIOS: El banco es obligatorio',
                            'id_tipo_comprobante'.$key.'.not_in' => 'BANCOS PROPIOS: El comprobante es obligatorio',
                            'sucursal'.$key.'.not_in' => 'BANCOS PROPIOS: La sucural es obligatorio',
                            'numero'.$key.'.not_in' => 'BANCOS PROPIOS: La numero es obligatorio',
                            'total'.$key.'.not_in' => 'BANCOS PROPIOS: El Total no puede ser CERO'
                        ];
                        $this->validate($request, $rules, $messages);*/

                        $detalles_mc = new Bancos_Propios_MovimientosModel;
                        $detalles_mc->id_user             = \Auth::user()->id;
                        $detalles_mc->id_empresa          = \Auth::user()->id_empresa;
                        $detalles_mc->id_banco_propio     = $value['id_banco_propio'];
                        $detalles_mc->fecha               = $request->fecha;
                        $detalles_mc->fecha_caja          = $request->fecha;
                        $detalles_mc->id_tipo_comprobante = $value['id_tipo_comprobante'];
                        $detalles_mc->sucursal            = $value['sucursal'];
                        $detalles_mc->numero              = $value['numero'];
                        $detalles_mc->total               = $value['total'];

                        if ($request->tipo_movimiento_caja == 1) {
                            $detalles_mc->id_movimiento_caja  = $movimiento_caja->id;
                        } else {
                            $detalles_mc->id_ventas = $venta->id;
                        }

                        $detalles_mc->save();

                        $total_suma = $total_suma + $detalles_mc->total;
                    }

                    if ($movBancosPropios != $total_suma) {
                        throw new Exception('El total de bancos ingresados no corresponde con el total de las movimientos ingresados');
                    }
                }

                // movimientos de cheques de terceros
                if ($request->tipo_movimiento_caja == 1) {
                    $movChequesTerceros = $movimiento_caja->cheques;
                } else {
                    $movChequesTerceros = $venta->cheques;
                }
                
                if ($movChequesTerceros>0) {
                    $cheques_terceros = $request->movimientos_cheques_terceros;

                    if (count($cheques_terceros)<=0) {
                        throw new Exception('Se debe ingresar movimientos de Cheques!!!');
                    }
                    
                    $total_suma = 0;
                    foreach ($cheques_terceros as $key => $value) {
                        /*$rules = [
                            'fecha'.$key => 'required',
                            'fecha_cobro'.$key => 'required',
                            'titular'.$key =>'required',
                            'cuit_titular'.$key =>'required',
                            'numero'.$key =>'required|numeric',
                            'numero_cuenta'.$key =>'required',
                            'total'.$key =>'numeric|required|not_in:0'
                        ];

                        $messages = [
                            'fecha'.$key.'.required'=>'CHEQUES: La Fecha de emision es obligatoria',
                            'fecha_cobro'.$key.'.required'=>'CHEQUES: La Fecha de cobro es obligatoria',
                            'titular'.$key.'.required'=>'CHEQUES: Es necesario que ingrese el titular del cheque',
                            'cuit_titular'.$key.'.required'=>'CHEQUES: Es necesario que ingrese el CUIT del titular del cheque',
                            'numero'.$key.'.required'=>'CHEQUES: El Nº de cheque es obligatorio',
                            'total'.$key.'.not_in' => 'CHEQUES: El Total no puede ser CERO'
                        ];
                        $this->validate($request, $rules, $messages);*/

                        $detalles_mc = new Cheques_TercerosModel;
                        $detalles_mc->id_user                     = \Auth::user()->id;
                        $detalles_mc->id_empresa                  = \Auth::user()->id_empresa;
                        $detalles_mc->id_banco_sucursal           = $value['id_banco_sucursal'];
                        $detalles_mc->fecha                       = $value['fecha'];
                        $detalles_mc->fecha_caja                  = $request->fecha;
                        $detalles_mc->fecha_cobro                 = $value['fecha_cobro'];
                        $detalles_mc->echeq                       = $value['echeq'];
                        $detalles_mc->echeq_numero                = $this->if_null($value['echeq_numero']);
                        $detalles_mc->titular                     = $value['titular'];
                        $detalles_mc->cuit_titular                = $value['cuit_titular'];
                        $detalles_mc->numero                      = $value['numero'];
                        $detalles_mc->numero_cuenta               = $value['numero_cuenta'];
                        $detalles_mc->total                       = $value['total'];

                        if ($request->tipo_movimiento_caja == 1) {
                            $detalles_mc->ingreso_id_movimientos_caja = $movimiento_caja->id;
                        } else {
                            $detalles_mc->ingreso_id_ventas = $venta->id;
                        }

                        $detalles_mc->save();

                        $total_suma = $total_suma + $detalles_mc->total;
                    }

                    if ($movChequesTerceros != $total_suma) {
                        throw new Exception('El total de cheques ingresados no corresponde con el total de las movimientos ingresados');
                    }
                }
            }

            /////////////////////
            // LOG DE USUARIOS //
            /////////////////////
            $log_users = new Users_Log_AccionesModel;
            $log_users->id_empresa = \Auth::user()->id_empresa;
            $log_users->id_user = \Auth::user()->id;
            $log_users->tabla = 'pacientes_abonos';
            $log_users->id_tabla = $abono->id;


            if ($request->total == 0) {
                $log_users->accion = 'NUEVO ABONO= Nro.: '.$request->numero.', PACIENTE: '.$request->paciente.', SIN MOVIMIENTOS DE CAJA';
            } else {
                if ($request->condicion_caja==1) {
                    if ($request->tipo_forma_pago == 1) {
                        if ($request->tipo_movimiento_caja == 1) {
                            $log_users->accion = 'NUEVO ABONO= Nro.: '.$request->numero.', PACIENTE: '.$request->paciente.', MOVIMIENTO DE CAJA SUCURSAL Nro.: SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO $'.$request->total.': EFECTIVO $'.$request->efectivo_efectivo_caja.' TARJETAS $'.$request->efectivo_tarjeta_caja.' BANCOS $'.$request->efectivo_bancos_caja.' CHEQUES $'.$request->efectivo_cheques_caja.' OTROS $'.$request->efectivo_otros_caja.')';
                        } else {
                            $log_users->accion = 'NUEVO ABONO= Nro.: '.$request->numero.', PACIENTE: '.$request->paciente.', MOVIMIENTO DE VENTA Nro.: LETRA '.$request->letra_caja.' SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO $'.$request->total.': EFECTIVO $'.$request->efectivo_efectivo_caja.' TARJETAS $'.$request->efectivo_tarjeta_caja.' BANCOS $'.$request->efectivo_bancos_caja.' CHEQUES $'.$request->efectivo_cheques_caja.' OTROS $'.$request->efectivo_otros_caja.')';
                        }
                    } else {
                        if ($request->tipo_movimiento_caja == 1) {
                            $log_users->accion = 'NUEVO ABONO= Nro.: '.$request->numero.', PACIENTE: '.$request->paciente.', MOVIMIENTO DE CAJA SUCURSAL Nro.: SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO $'.$request->total.': EFECTIVO $'.$request->efectivo_caja.' TARJETAS $'.$request->tarjetas_caja.' BANCOS $'.$request->bancos_caja.' CHEQUES $'.$request->cheques_caja.' OTROS $'.$request->otros_caja.')';
                        } else {
                            $log_users->accion = 'NUEVO ABONO= Nro.: '.$request->numero.', PACIENTE: '.$request->paciente.', MOVIMIENTO DE VENTA Nro.: LETRA '.$request->letra_caja.' SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO $'.$request->total.': EFECTIVO $'.$request->efectivo_caja.' TARJETAS $'.$request->tarjetas_caja.' BANCOS $'.$request->bancos_caja.' CHEQUES $'.$request->cheques_caja.' OTROS $'.$request->otros_caja.')';
                        }
                    }
                } else {
                    if ($request->condicion_caja==2) {
                        if ($request->tipo_movimiento_caja == 1) {
                            $log_users->accion = 'NUEVO ABONO= Nro.: '.$request->numero.', PACIENTE: '.$request->paciente.', MOVIMIENTO DE CAJA SUCURSAL Nro.: SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CUENTA CORRIENTE $'.$request->total.')';
                        } else {
                            $log_users->accion = 'NUEVO ABONO= Nro.: '.$request->numero.', PACIENTE: '.$request->paciente.', MOVIMIENTO DE VENTA Nro.: LETRA '.$request->letra_caja.' SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CUENTA CORRIENTE $'.$request->total.')';
                        }
                    } else {
                        if ($request->tipo_forma_pago == 1) {
                            if ($request->tipo_movimiento_caja == 1) {
                                $log_users->accion = 'NUEVO ABONO= Nro.: '.$request->numero.', PACIENTE: '.$request->paciente.', MOVIMIENTO DE CAJA SUCURSAL Nro.: SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO CON ENTREGA $'.$request->total.': SALDO $'.$request->entrega_caja.': EFECTIVO $'.$request->efectivo_efectivo_caja.' TARJETAS $'.$request->efectivo_tarjeta_caja.' BANCOS $'.$request->efectivo_bancos_caja.' CHEQUES $'.$request->efectivo_cheques_caja.' OTROS $'.$request->efectivo_otros_caja.')';
                            } else {
                                $log_users->accion = 'NUEVO ABONO= Nro.: '.$request->numero.', PACIENTE: '.$request->paciente.', MOVIMIENTO DE VENTA Nro.: LETRA '.$request->letra_caja.' SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO CON ENTREGA $'.$request->total.': SALDO $'.$request->entrega_caja.': EFECTIVO $'.$request->efectivo_efectivo_caja.' TARJETAS $'.$request->efectivo_tarjeta_caja.' BANCOS $'.$request->efectivo_bancos_caja.' CHEQUES $'.$request->efectivo_cheques_caja.' OTROS $'.$request->efectivo_otros_caja.')';
                            }
                        } else {
                            if ($request->tipo_movimiento_caja == 1) {
                                $log_users->accion = 'NUEVO ABONO= Nro.: '.$request->numero.', PACIENTE: '.$request->paciente.', MOVIMIENTO DE CAJA SUCURSAL Nro.: SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO CON ENTREGA $'.$request->total.': SALDO $'.$request->entrega_caja.': EFECTIVO $'.$request->efectivo_caja.' TARJETAS $'.$request->tarjetas_caja.' BANCOS $'.$request->bancos_caja.' CHEQUES $'.$request->cheques_caja.' OTROS $'.$request->otros_caja.')';
                            } else {
                                $log_users->accion = 'NUEVO ABONO= Nro.: '.$request->numero.', PACIENTE: '.$request->paciente.', MOVIMIENTO DE VENTA Nro.: LETRA '.$request->letra_caja.' SUC. '.$request->sucursal_caja.' NUMERO '.$request->numero_caja.' (CONTADO CON ENTREGA $'.$request->total.': SALDO $'.$request->entrega_caja.': EFECTIVO $'.$request->efectivo_caja.' TARJETAS $'.$request->tarjetas_caja.' BANCOS $'.$request->bancos_caja.' CHEQUES $'.$request->cheques_caja.' OTROS $'.$request->otros_caja.')';
                            }
                        }
                    }
                }
            }
            $log_users->save();

            DB::commit();

            if ($request->tipo_movimiento_caja == 1) {
                return ['id' => $abono->id];
            } else {
                return ['id' => $abono->id, 'id_venta' => $venta->id];
            }
        } catch (Exception $e){
            DB::rollBack();

            return ['id' => 0];
        }
    }

    public function destroy(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');
        
        try{
            //Inicio transaccion
            DB::beginTransaction();   

            Pacientes_AbonosModel::destroy($request->id);

            // LOG DE USUARIOS
            $log_users = new Users_Log_AccionesModel;
            $log_users->id_empresa = \Auth::user()->id_empresa;
            $log_users->id_user = \Auth::user()->id;
            $log_users->tabla = 'pacientes_abonos';
            $log_users->id_tabla = $request->id;
            $log_users->accion = 'ELIMINA ABONO Nro: '.$request->numero;

            $log_users->save();

            // Confirma Transaccion
            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function edita_sesiones(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        try{
            //Inicio transaccion
            DB::beginTransaction();   

            // El nombre no es el de la base de datos sino del objeto en la vista
            $rules = [
                'id_pacientes_abonos_lineas'=>'required|not_in:0',
                'tipo' => 'required|not_in:0',
                'cantidad' => 'required|not_in:0'
            ];

            $messages = [
                'id_pacientes_abonos_lineas.not_in' => 'Se debe identificar al abono',
                'tipo.not_in' => 'El tipo de operacion no puede ser CERO',
                'cantidad.not_in' => 'La cantidad de sesiones no puede ser CERO'
            ];
            $this->validate($request, $rules, $messages);   

            $table = new Pacientes_Abonos_Lineas_InternasModel;
            $table->id_empresa = \Auth::user()->id_empresa;
            $table->id_user = \Auth::user()->id;
            $table->id_pacientes_abonos_lineas = $request->id_pacientes_abonos_lineas;
            $table->tipo = $request->tipo;
            $table->cantidad = $request->cantidad;
            $table->observacion = $this->if_null($request->observacion);

            $table->save();

            // LOG DE USUARIOS
            $log_users = new Users_Log_AccionesModel;
            $log_users->id_empresa = \Auth::user()->id_empresa;
            $log_users->id_user = \Auth::user()->id;
            $log_users->tabla = 'pacientes_abonos_lineas';
            $log_users->id_tabla = $request->id_pacientes_abonos_lineas;

            if ($request->tipo == 1) {
                $log_users->accion = 'EDITA PRESTACION DE ABONO Nro: '.$request->numero_abono.' ('.$request->obra_social.' - '.$request->obra_social_prestacion.'), EDITA CANTIDADES: AGREGA '.$request->cantidad.' SESIONES';
            } else {
                $log_users->accion = 'EDITA PRESTACION DE ABONO Nro: '.$request->numero_abono.' ('.$request->obra_social.' - '.$request->obra_social_prestacion.'), EDITA CANTIDADES: RESTA '.$request->cantidad.' SESIONES';
            }

            $log_users->save();


            // Confirma Transaccion
            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function lineas(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $lineas = Pacientes_Abonos_LineasModel::join('obra_social',function($join){
                $join->on('pacientes_abonos_lineas.id_obra_social', '=', 'obra_social.id')
                     ->on('pacientes_abonos_lineas.id_empresa','=','obra_social.id_empresa');
                })
            ->join('obra_social_prestaciones',function($join){
                $join->on('pacientes_abonos_lineas.id_obra_social_prestaciones', '=', 'obra_social_prestaciones.id')
                     ->on('pacientes_abonos_lineas.id_empresa','=','obra_social_prestaciones.id_empresa');
                })
            ->LeftJoin('especialidades',function($join){
                $join->on('pacientes_abonos_lineas.id_especialidad', '=', 'especialidades.id')
                     ->on('pacientes_abonos_lineas.id_empresa','=','especialidades.id_empresa');
                })
            ->LeftJoin('medicos',function($join){
                $join->on('pacientes_abonos_lineas.id_medico', '=', 'medicos.id')
                     ->on('pacientes_abonos_lineas.id_empresa','=','medicos.id_empresa');
                })
            ->select(DB::raw("pacientes_abonos_lineas.*, obra_social.descripcion as obra_social, obra_social_prestaciones.descripcion as obra_social_prestaciones, medicos.apellido as medico, especialidades.descripcion as especialidad, (case pacientes_abonos_lineas.tipo_descuento when 1 then 'PORC. (%)' when 2 then 'IMPO. ($)' else '' end) as tipo_descuento_descripcion, (case pacientes_abonos_lineas.tipo_vencimiento when 1 then 'CANTIDAD' when 2 then 'FECHA VENC.' when 3 then 'CANTIDAD / FECHA VENC.' else '' end) as tipo_vencimiento_descripcion, (case pacientes_abonos_lineas.tipo_vencimiento when 1 then (case when pacientes_abonos_lineas.saldo_cantidad<=0 then 'VENCIDO' else 'VIGENTE' end) when 2 then (case when pacientes_abonos_lineas.fecha_vencimiento<current_date then 'VENCIDO' else 'VIGENTE' end) when 3 then (case when pacientes_abonos_lineas.fecha_vencimiento<current_date or pacientes_abonos_lineas.saldo_cantidad<=0 then 'VENCIDO' else 'VIGENTE' end)  else '' end) as estado, (case pacientes_abonos_lineas.orden_medica when 1 then 'SI' when 2 then 'NO' else '' end) as orden_medica_descripcion, (case pacientes_abonos_lineas.autorizado when 1 then 'SI' when 2 then 'NO' else '' end) as autorizado_descripcion, (case pacientes_abonos_lineas.tipo_facturacion when 1 then 'POR COLEGIO PROFESIONAL' when 2 then 'POR SISTEMA' else '' end) as tipo_facturacion_descripcion, (case pacientes_abonos_lineas.pago when 1 then 'SI' when 2 then 'NO' else '' end) as pago_descripcion"))
            ->where('pacientes_abonos_lineas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('pacientes_abonos_lineas.id_pacientes_abonos', '=', $request->id_abono)
            ->orderBy('pacientes_abonos_lineas.id', 'desc')
            ->get();    
        return [ 'lineas' => $lineas ];
    }

    public function select(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $select = Pacientes_AbonosModel::join('pacientes_abonos_lineas',function($join){
                $join->on('pacientes_abonos.id','=','pacientes_abonos_lineas.id_pacientes_abonos')
                     ->on('pacientes_abonos.id_empresa','=','pacientes_abonos_lineas.id_empresa');
                })
            ->join('obra_social',function($join){
                $join->on('pacientes_abonos_lineas.id_obra_social', '=', 'obra_social.id')
                     ->on('pacientes_abonos_lineas.id_empresa','=','obra_social.id_empresa');
                })
            ->join('obra_social_prestaciones',function($join){
                $join->on('pacientes_abonos_lineas.id_obra_social_prestaciones', '=', 'obra_social_prestaciones.id')
                     ->on('pacientes_abonos_lineas.id_empresa','=','obra_social_prestaciones.id_empresa');
                })
            ->LeftJoin('especialidades',function($join){
                $join->on('pacientes_abonos_lineas.id_especialidad', '=', 'especialidades.id')
                     ->on('pacientes_abonos_lineas.id_empresa','=','especialidades.id_empresa');
                })
            ->LeftJoin('medicos',function($join){
                $join->on('pacientes_abonos_lineas.id_medico', '=', 'medicos.id')
                     ->on('pacientes_abonos_lineas.id_empresa','=','medicos.id_empresa');
                })
            ->select(DB::raw("pacientes_abonos_lineas.*, pacientes_abonos.fecha, obra_social.descripcion as obra_social, obra_social_prestaciones.descripcion as obra_social_prestaciones, medicos.apellido as medico, especialidades.descripcion as especialidad, (case pacientes_abonos_lineas.tipo_vencimiento when 1 then 'CANTIDAD' when 2 then 'FECHA VENC.' when 3 then 'CANTIDAD / FECHA VENC.' else '' end) as tipo_vencimiento_descripcion, 1::smallint as seleccionar"))
            ->where('pacientes_abonos.id_empresa', '=', \Auth::user()->id_empresa)
            ->whereraw("pacientes_abonos.fecha<='".$request->fecha."'")
            ->whereraw('(pacientes_abonos.id_paciente='.$request->id_paciente.' OR pacientes_abonos.id_paciente='.$request->id_paciente_suma.')')
            ->whereraw("case pacientes_abonos_lineas.tipo_vencimiento when 1 then saldo_cantidad>0 
                              when 2 then fecha_vencimiento>='".$request->fecha."'
                              when 3 then saldo_cantidad>0 and fecha_vencimiento>='".$request->fecha."'
                              else 1=2 end")
            ->whereraw("(case when pacientes_abonos_lineas.id_medico=0 then 1=1 else pacientes_abonos_lineas.id_medico=".$request->id_medico." end)")
            ->whereraw("(case when pacientes_abonos_lineas.id_especialidad=0 then 1=1 else pacientes_abonos_lineas.id_especialidad=".$request->id_especialidad." end)")
            ->orderBy('pacientes_abonos.fecha', 'asc', 'pacientes_abonos.id', 'desc')
            ->get();    

        return [ 'select' => $select ];
    }

    public function select_lineas_no_facturados(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $prestaciones = Pacientes_AbonosModel::join('pacientes_abonos_lineas',function($join){
                $join->on('pacientes_abonos.id', '=', 'pacientes_abonos_lineas.id_pacientes_abonos')
                    ->on('pacientes_abonos.id_empresa','=','pacientes_abonos_lineas.id_empresa');
                })
            ->join('pacientes',function($join){
                $join->on('pacientes_abonos.id_paciente', '=', 'pacientes.id')
                        ->on('pacientes_abonos.id_empresa','=','pacientes.id_empresa');
                })
            ->join('obra_social',function($join){
                $join->on('pacientes_abonos_lineas.id_obra_social', '=', 'obra_social.id')
                     ->on('pacientes_abonos_lineas.id_empresa','=','obra_social.id_empresa');
                })
            ->join('obra_social_prestaciones',function($join){
                $join->on('pacientes_abonos_lineas.id_obra_social_prestaciones', '=', 'obra_social_prestaciones.id')
                     ->on('pacientes_abonos_lineas.id_empresa','=','obra_social_prestaciones.id_empresa');
                })
            ->join('obra_social_prestaciones_historial',function($join){
                $join->on('obra_social_prestaciones.id', '=', 'obra_social_prestaciones_historial.id_obra_social_prestaciones')
                        ->on('obra_social_prestaciones.id_empresa','=','obra_social_prestaciones_historial.id_empresa');
                })
            ->LeftJoin('especialidades',function($join){
                $join->on('pacientes_abonos_lineas.id_especialidad', '=', 'especialidades.id')
                     ->on('pacientes_abonos_lineas.id_empresa','=','especialidades.id_empresa');
                })
            ->LeftJoin('medicos',function($join){
                $join->on('pacientes_abonos_lineas.id_medico', '=', 'medicos.id')
                     ->on('pacientes_abonos_lineas.id_empresa','=','medicos.id_empresa');
                })
            ->selectraw("pacientes_abonos_lineas.id, pacientes_abonos.fecha, pacientes_abonos.numero, pacientes.apellido_nombre, obra_social.descripcion as obra_social, obra_social_prestaciones.descripcion as obra_social_prestaciones, medicos.apellido as medico, especialidades.descripcion as especialidad, pacientes_abonos_lineas.cantidad, obra_social_prestaciones_historial.arancel, obra_social_prestaciones.id_tasa_iva, false as seleccionado, false as selecciona")
            ->where('pacientes_abonos_lineas.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('pacientes_abonos_lineas.id_obra_social', '=', $request->id_obra_social)
            ->where('pacientes_abonos_lineas.orden_medica', '=', 1)
            ->where('pacientes_abonos_lineas.autorizado', '=', 1)
            ->where('pacientes_abonos_lineas.tipo_facturacion', '=', 2)
            ->where('pacientes_abonos_lineas.pago', '=', 2)
            ->whereraw("pacientes_abonos.fecha between obra_social_prestaciones_historial.fecha_desde and obra_social_prestaciones_historial.fecha_hasta")
            ->whereraw("not exists(select * 
			                        from ventas
                                    inner join ventas_lineas on ventas.id=ventas_lineas.id_ventas and ventas.id_empresa=ventas_lineas.id_empresa
                                    where ventas.id_empresa=pacientes_abonos_lineas.id_empresa and ventas_lineas.id_pacientes_abonos_lineas=pacientes_abonos_lineas.id)")
            ->orderBy('pacientes_abonos.fecha', 'asc', 'pacientes_abonos.numero', 'asc', 'pacientes_abonos_lineas.id', 'asc')
            ->get();

        return [ 'prestaciones' => $prestaciones ];
    }

    public function edita_lineas(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'id'=>'required|not_in:0',
            'fecha_vencimiento' => 'required'
        ];

        $messages = [
            'id.not_in' => 'Se debe identificar al abono',
            'fecha_vencimiento.required'=>'La fecha de vencimiento es obligatoria'
        ];
        $this->validate($request, $rules, $messages);   

        // Update
        $table = Pacientes_Abonos_LineasModel::findOrFail($request->id);  
        $table->fecha_vencimiento = $request->fecha_vencimiento;
        $table->save();
    }

    public function numero(Request $request){
        if (!$request->ajax()) return redirect('/');

        $numero =  Pacientes_AbonosModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->max('numero');

        return ['numero' => $numero];
    }

    public function get_abono(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $abono = Pacientes_AbonosModel::join('pacientes',function($join){
            $join->on('pacientes_abonos.id_paciente','=','pacientes.id')
                 ->on('pacientes_abonos.id_empresa','=','pacientes.id_empresa');
            })
            ->select(DB::raw("pacientes_abonos.*, pacientes.dni, CONCAT(pacientes.apellido, ' ', pacientes.nombre)  as paciente"))
            ->where('pacientes_abonos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('pacientes_abonos.id', '=', $request->id_abono)
            ->get();    

        return [ 'abono' => $abono ];
    }

    public function get_abono_linea(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        
        $abono_linea = Pacientes_AbonosModel::join('pacientes_abonos_lineas',function($join){
                $join->on('pacientes_abonos.id','=','pacientes_abonos_lineas.id_pacientes_abonos')
                     ->on('pacientes_abonos.id_empresa','=','pacientes_abonos_lineas.id_empresa');
                })
            ->join('pacientes',function($join){
                $join->on('pacientes_abonos.id_paciente','=','pacientes.id')
                     ->on('pacientes_abonos.id_empresa','=','pacientes.id_empresa');
                })
            ->select(DB::raw("pacientes_abonos_lineas.*, pacientes_abonos.fecha, pacientes_abonos.numero, pacientes.dni, CONCAT(pacientes.apellido, ' ', pacientes.nombre)  as paciente"))
            ->where('pacientes_abonos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('pacientes_abonos_lineas.id', '=', $request->id_abono_linea)
            ->get();    

        return [ 'abono_linea' => $abono_linea ];
    }

    public function entrega_orden_medica(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        
        $table = Pacientes_Abonos_LineasModel::findOrFail($request->id);  
        $table->orden_medica = 1;
        $table->orden_medica_fecha = $request->orden_medica_fecha;

        $table->save();
    }

    public function confirma_autorizacion(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        
        $table = Pacientes_Abonos_LineasModel::findOrFail($request->id);  
        $table->autorizado = 1;
        $table->autorizado_fecha = $request->autorizado_fecha;
        $table->autorizado_token = $this->if_null($request->autorizado_token);
        $table->autorizado_sesiones = $request->autorizado_sesiones;

        $table->save();
    }

    public function edita_tipo_facturacion(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        
        $table = Pacientes_Abonos_LineasModel::findOrFail($request->id);  
        $table->tipo_facturacion = $request->tipo_facturacion;

        $table->save();
    }

    public function confirma_pago(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        
        $table = Pacientes_Abonos_LineasModel::findOrFail($request->id);  
        $table->pago = 1;
        $table->pago_fecha = $request->pago_fecha;

        $table->save();
    }

    public function get_abono_copia(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $abonos = Pacientes_AbonosModel::join('pacientes_abonos_lineas',function($join){
                $join->on('pacientes_abonos.id','=','pacientes_abonos_lineas.id_pacientes_abonos')
                    ->on('pacientes_abonos.id_empresa','=','pacientes_abonos_lineas.id_empresa');
                })
            ->join('pacientes',function($join){
                $join->on('pacientes_abonos.id_paciente','=','pacientes.id')
                    ->on('pacientes_abonos.id_empresa','=','pacientes.id_empresa');
                })
        ->selectraw("pacientes_abonos.id, pacientes_abonos.numero, pacientes_abonos.fecha, pacientes.apellido_nombre, true as selecciona")
        ->distinct()
        ->where('pacientes_abonos.id_empresa', '=', \Auth::user()->id_empresa)
        ->whereraw("pacientes_abonos_lineas.id_especialidad = case when ".$request->id_especialidad."<>0 then ".$request->id_especialidad." else  pacientes_abonos_lineas.id_especialidad end")
        ->whereraw("pacientes_abonos_lineas.id_medico = case when ".$request->id_medico."<>0 then ".$request->id_medico." else  pacientes_abonos_lineas.id_medico end")
        ->whereraw("pacientes_abonos.fecha between '".$request->desdeFechaOrigen."' and '".$request->hastaFechaOrigen."'")
        ->orderBy('pacientes_abonos.id', 'asc')
        ->get();    
        
        return ['abonos' =>$abonos];
    }

    public function store_abono_copia(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        try{
            //Inicio transaccion
            DB::beginTransaction();

            $abonos = $request->abonos; //Array de las lineas
            foreach ($abonos as $key => $value) {
                if ($value['selecciona'] == true) {
                    $consulta = "select * from pacientes_abonos_copia_store(".\Auth::user()->id_empresa."::integer, ".$request->id_especialidad."::integer, ".$request->id_medico."::integer, ".$value['id']."::integer, '".$request->fecha."'::date, ".\Auth::user()->id."::integer, ".$request->tipo_vencimiento."::smallint, '".$request->fecha_vencimiento."'::date)";
                    $abonos = DB::select($consulta);
                }
            }

            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    private function if_null($valor) {
        $this->$valor = (is_null($valor) || empty($valor) || strlen($valor) < 1 ? '' : $valor);

        return $this->$valor;
    }

    //////////////////
    // IMPRESIONES //
    /////////////////
    public function listado_sesiones(Request $request, $paciente, $paciente_suma, $abono_linea){
        $turnos_a= Pacientes_AbonosModel::join('pacientes_abonos_lineas',function($join){
                    $join->on('pacientes_abonos.id','=','pacientes_abonos_lineas.id_pacientes_abonos')
                          ->on('pacientes_abonos.id_empresa','=','pacientes_abonos_lineas.id_empresa');
                    })
                ->join('pacientes', function($join){
                    $join->on('pacientes_abonos.id_paciente','=','pacientes.id')
                         ->on('pacientes_abonos.id_empresa','=','pacientes.id_empresa');
                })
                ->join('obra_social', function($join){
                    $join->on('pacientes_abonos_lineas.id_obra_social','=','obra_social.id')
                          ->on('pacientes_abonos_lineas.id_empresa','=','obra_social.id_empresa');
                })
                ->join('obra_social_prestaciones', function($join){
                    $join->on('pacientes_abonos_lineas.id_obra_social_prestaciones','=','obra_social_prestaciones.id')
                         ->on('pacientes_abonos_lineas.id_empresa','=','obra_social_prestaciones.id_empresa');
                })
                ->join('turnos_lineas', function($join){
                    $join->on('pacientes_abonos_lineas.id','=','turnos_lineas.id_pacientes_abonos_lineas')
                         ->on('pacientes_abonos_lineas.id_empresa','=','turnos_lineas.id_empresa');
                    })
                ->join('turnos', function($join){
                    $join->on('turnos_lineas.id_turno','=','turnos.id')
                         ->on('turnos_lineas.id_empresa','=','turnos.id_empresa');
                   })
                ->join('medicos', function($join){
                        $join->on('turnos.id_medico','=','medicos.id')
                             ->on('turnos.id_empresa','=','medicos.id_empresa');
                    })
                ->join('especialidades', function($join){
                        $join->on('turnos.id_especialidad','=','especialidades.id')
                             ->on('turnos.id_empresa','=','especialidades.id_empresa');
                    })
                ->selectraw("pacientes.ficha, pacientes.dni, CONCAT(pacientes.apellido, ', ', pacientes.nombre) as paciente, pacientes_abonos.numero, pacientes_abonos.fecha, CONCAT(obra_social.descripcion, ' (',  obra_social_prestaciones.descripcion, ')') as obra_social_presataciones, pacientes_abonos_lineas.cantidad, (case pacientes_abonos_lineas.tipo_vencimiento when 1 then 'CANTIDAD' when 2 then 'FECHA VENC.' when 3 then 'CANTIDAD / FECHA VENC.' else '' end) as tipo_vencimiento_descripcion, pacientes_abonos_lineas.saldo_cantidad, pacientes_abonos_lineas.fecha_vencimiento, turnos.fecha as fecha_turno, CONCAT(medicos.apellido, ', ', medicos.nombre, ' (' , especialidades.descripcion, ')') as medico, turnos_lineas.hora, turnos_lineas.observacion, 1::smallint as cantidad, (case turnos_lineas.estado when 1 then 'DISPONIBLE' when 2 then 'RESERVADO' when 3 then 'CONTINUACION' when 4 then (case when turnos_lineas.inasistencia=1 then 'INASISTENCIA' else 'FINALIZADO' end) when 5 then 'ANULADO' else '' end) as estado_turno_descripcion, CONCAT(turnos_lineas.apellido, ', ', turnos_lineas.nombre, ' (', turnos_lineas.dni, ')')::character varying(200) as paciente_turno")
                ->where('pacientes_abonos.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('pacientes_abonos_lineas.id', '=', $abono_linea)
                ->where('turnos_lineas.estado', '=', 4);
                //->whereraw('(pacientes_abonos.id_paciente='.$paciente.' OR pacientes_abonos.id_paciente='.$paciente_suma.')');

        $turnos_b= Pacientes_AbonosModel::join('pacientes_abonos_lineas',function($join){
                    $join->on('pacientes_abonos.id','=','pacientes_abonos_lineas.id_pacientes_abonos')
                          ->on('pacientes_abonos.id_empresa','=','pacientes_abonos_lineas.id_empresa');
                    })
                ->join('pacientes', function($join){
                    $join->on('pacientes_abonos.id_paciente','=','pacientes.id')
                         ->on('pacientes_abonos.id_empresa','=','pacientes.id_empresa');
                })
                ->join('obra_social', function($join){
                    $join->on('pacientes_abonos_lineas.id_obra_social','=','obra_social.id')
                          ->on('pacientes_abonos_lineas.id_empresa','=','obra_social.id_empresa');
                })
                ->join('obra_social_prestaciones', function($join){
                    $join->on('pacientes_abonos_lineas.id_obra_social_prestaciones','=','obra_social_prestaciones.id')
                         ->on('pacientes_abonos_lineas.id_empresa','=','obra_social_prestaciones.id_empresa');
                })
                ->join('pacientes_abonos_lineas_internas', function($join){
                    $join->on('pacientes_abonos_lineas.id','=','pacientes_abonos_lineas_internas.id_pacientes_abonos_lineas')
                         ->on('pacientes_abonos_lineas.id_empresa','=','pacientes_abonos_lineas_internas.id_empresa');
                    })
                ->selectraw("pacientes.ficha, pacientes.dni, CONCAT(pacientes.apellido, ', ', pacientes.nombre) as paciente, pacientes_abonos.numero, pacientes_abonos.fecha, CONCAT(obra_social.descripcion, ' (',  obra_social_prestaciones.descripcion, ')') as obra_social_presataciones, pacientes_abonos_lineas.cantidad, (case pacientes_abonos_lineas.tipo_vencimiento when 1 then 'CANTIDAD' when 2 then 'FECHA VENC.' when 3 then 'CANTIDAD / FECHA VENC.' else '' end) as tipo_vencimiento_descripcion, pacientes_abonos_lineas.saldo_cantidad, pacientes_abonos_lineas.fecha_vencimiento, cast(pacientes_abonos_lineas_internas.created_at as date) as fecha_turno, (case when pacientes_abonos_lineas_internas.tipo = 1 then 'MOVIMIENTO INTERNO (AGREGA SESION)' else 'MOVIMIENTO INTERNO (QUITA SESION)' end) as medico, cast(cast(pacientes_abonos_lineas_internas.created_at as time) as varchar(5)) as hora, pacientes_abonos_lineas_internas.observacion, pacientes_abonos_lineas_internas.cantidad, 'Movimiento Manual' as estado_turno_descripcion, ''::character varying(200) as paciente_turno")
                ->where('pacientes_abonos.id_empresa', '=', \Auth::user()->id_empresa)
                ->where('pacientes_abonos_lineas.id', '=', $abono_linea);
                //->whereraw('(pacientes_abonos.id_paciente='.$paciente.' OR pacientes_abonos.id_paciente='.$paciente_suma.')');

        $turnos = ($turnos_a)->unionAll($turnos_b)->orderBy('fecha_turno', 'desc')->get('fecha_turno');
        
        $pdf = \PDF::loadView('pdf.abonos_sesiones_listado', ['turnos'=>$turnos]);
        //return $pdf->download($numVenta[0]->num_comprobante .'.pdf');
        return $pdf->stream();
    }

    public function imprime_recibo(Request $request, $id)
    {   
        $consulta = "select * from pacientes_abonos_recibo(".\Auth::user()->id_empresa."::integer, ".$id."::integer) as 
            (descripcion_empresa character varying(100),
            domicilio_empresa character varying(100),
            cuit_empresa character varying(11),
            condicion_iva_empresa character varying(40),
            localidad_empresa character varying(200),
            nombre character varying(200),
            domicilio character varying(100),
            localidad character varying(500),
            telefono character varying(200),
            dni character varying(11),
            fecha date,
            numero integer,
            comprobante character varying(50),
            condicion smallint,
            prestacion1 character varying(200),
            prestacion2 character varying(200),
            prestacion3 character varying(200),
            prestacion4 character varying(200),
            prestacion5 character varying(200),
            prestacion6 character varying(200),
            prestacion7 character varying(200),
            prestacion8 character varying(200),
            prestacion9 character varying(200),
            prestacion10 character varying(200),
            prestacion11 character varying(200),
            prestacion12 character varying(200),
            prestacion13 character varying(200),
            prestacion14 character varying(200),
            prestacion15 character varying(200),
            prestacion16 character varying(200),
            prestacion17 character varying(200),
            prestacion18 character varying(200),
            prestacion19 character varying(200),
            prestacion20 character varying(200),
            prestacion21 character varying(200),
            prestacion22 character varying(200),
            prestacion23 character varying(200),
            prestacion24 character varying(200),
            prestacion25 character varying(200),
            prestacion26 character varying(200),
            prestacion27 character varying(200),
            prestacion28 character varying(200),
            prestacion29 character varying(200),
            prestacion30 character varying(200),
            cheque1 character varying(100),
            cheque2 character varying(100),
            cheque3 character varying(100),
            cheque4 character varying(100),
            cheque5 character varying(100),
            cheque6 character varying(100),
            cheque7 character varying(100),
            cheque8 character varying(100),
            cheque9 character varying(100),
            cheque10 character varying(100),
            cheque11 character varying(100),
            cheque12 character varying(100),
            cheque13 character varying(100),
            cheque14 character varying(100),
            cheque15 character varying(100),
            cheque16 character varying(100),
            cheque17 character varying(100),
            cheque18 character varying(100),
            cheque19 character varying(100),
            cheque20 character varying(100),
            cheque21 character varying(100),
            cheque22 character varying(100),
            cheque23 character varying(100),
            cheque24 character varying(100),
            cheque25 character varying(100),
            cheque26 character varying(100),
            cheque27 character varying(100),
            cheque28 character varying(100),
            cheque29 character varying(100),
            cheque30 character varying(100),
            total numeric(15,2),
            saldoH   numeric(15,2),
            pago_efectivo numeric(15,2),
            pago_cheques numeric(15,2),
            pago_bancos numeric(15,2),
            pago_tarjetas numeric(15,2),
            pago_otros numeric(15,2),
            tipo_forma_pago smallint)";
        $datos = DB::select($consulta);

        $pdf = \PDF::loadView('pdf.pacientes_abonos_recibo', ['consulta'=>$datos]);
        return $pdf->stream();
    }

    public function listado_abonos(Request $request, $desde_fecha, $hasta_fecha, $tipo_listado, $porcentaje_uso, $porcentaje){
        $abonos= Pacientes_AbonosModel::join('pacientes',function($join){
                    $join->on('pacientes_abonos.id_paciente','=','pacientes.id')
                        ->on('pacientes_abonos.id_empresa','=','pacientes.id_empresa');
                    })
                ->join('pacientes_abonos_lineas',function($join){
                    $join->on('pacientes_abonos.id','=','pacientes_abonos_lineas.id_pacientes_abonos')
                        ->on('pacientes_abonos.id_empresa','=','pacientes_abonos_lineas.id_empresa');
                    })
                ->join('obra_social',function($join){
                    $join->on('pacientes_abonos_lineas.id_obra_social', '=', 'obra_social.id')
                        ->on('pacientes_abonos_lineas.id_empresa','=','obra_social.id_empresa');
                    })
                ->join('obra_social_prestaciones',function($join){
                    $join->on('pacientes_abonos_lineas.id_obra_social_prestaciones', '=', 'obra_social_prestaciones.id')
                        ->on('pacientes_abonos_lineas.id_empresa','=','obra_social_prestaciones.id_empresa');
                    })
                ->LeftJoin('especialidades',function($join){
                    $join->on('pacientes_abonos_lineas.id_especialidad', '=', 'especialidades.id')
                        ->on('pacientes_abonos_lineas.id_empresa','=','especialidades.id_empresa');
                    })
                ->LeftJoin('medicos',function($join){
                    $join->on('pacientes_abonos_lineas.id_medico', '=', 'medicos.id')
                        ->on('pacientes_abonos_lineas.id_empresa','=','medicos.id_empresa');
                    })
                ->select(DB::raw("pacientes_abonos.fecha, pacientes_abonos.numero, CONCAT(pacientes.apellido_nombre, ' (', pacientes.dni, ')') as paciente, obra_social.descripcion as obra_social, obra_social_prestaciones.descripcion as obra_social_prestaciones, medicos.apellido as medico, especialidades.descripcion as especialidad, pacientes_abonos_lineas.tipo_vencimiento, (case pacientes_abonos_lineas.tipo_vencimiento when 1 then 'CANTIDAD' when 2 then 'FECHA VENC.' when 3 then 'CANTIDAD / FECHA VENC.' else '' end) as tipo_vencimiento_descripcion, (case pacientes_abonos_lineas.tipo_vencimiento when 1 then (case when pacientes_abonos_lineas.saldo_cantidad<=0 then 'VENCIDO' else 'VIGENTE' end) when 2 then (case when pacientes_abonos_lineas.fecha_vencimiento<current_date then 'VENCIDO' else 'VIGENTE' end) when 3 then (case when pacientes_abonos_lineas.fecha_vencimiento<current_date or pacientes_abonos_lineas.saldo_cantidad<=0 then 'VENCIDO' else 'VIGENTE' end)  else '' end) as estado, pacientes_abonos_lineas.cantidad, pacientes_abonos_lineas.saldo_cantidad, round((pacientes_abonos_lineas.cantidad-pacientes_abonos_lineas.saldo_cantidad)*100/cantidad,2) as porcentaje_uso, pacientes_abonos_lineas.fecha_vencimiento"))
                ->where('pacientes_abonos.id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw("pacientes_abonos.fecha between '".$desde_fecha."' and '".$hasta_fecha."'")
                ->whereraw("(case ".$tipo_listado." when 1 then 1=1
                                                    when 2 then (case pacientes_abonos_lineas.tipo_vencimiento when 1 then saldo_cantidad>0 
                                                                                                                when 2 then fecha_vencimiento>=current_date
                                                                                                                when 3 then saldo_cantidad>0 and fecha_vencimiento>=current_date
                                                                                                                else 1=2 end)
                                                    when 3 then (case pacientes_abonos_lineas.tipo_vencimiento when 1 then saldo_cantidad=0 
                                                                                                                when 2 then fecha_vencimiento<current_date
                                                                                                                when 3 then saldo_cantidad=0 or fecha_vencimiento<current_date
                                                                                                                else 1=2 end)
                                                    else 1=2 end)")
                ->whereraw("(case when ".$tipo_listado."<>2 then 1=1 else (case when ".$porcentaje_uso."=1 then 1=1 else (case when pacientes_abonos_lineas.tipo_vencimiento=2 then 1=1 else round((pacientes_abonos_lineas.cantidad-pacientes_abonos_lineas.saldo_cantidad)*100/cantidad,2)>=".$porcentaje." end) end) end)")
                ->orderBy('pacientes_abonos.fecha', 'asc', 'pacientes_abonos.id', 'asc', 'pacientes_abonos_lineas.id', 'asc')
                ->get();
        
        $pdf = \PDF::loadView('pdf.abonos_listado', ['abonos'=>$abonos, 'desde_fecha'=>$desde_fecha, 'hasta_fecha'=>$hasta_fecha, 'tipo_listado'=>$tipo_listado]);
        return $pdf->setPaper('a4', 'landscape')->stream();
    }

    public function listado_abonos_sin_turnos(Request $request, $desde_fecha, $hasta_fecha){
        $abonos= Pacientes_AbonosModel::join('pacientes',function($join){
                    $join->on('pacientes_abonos.id_paciente','=','pacientes.id')
                        ->on('pacientes_abonos.id_empresa','=','pacientes.id_empresa');
                    })
                ->join('pacientes_abonos_lineas',function($join){
                    $join->on('pacientes_abonos.id','=','pacientes_abonos_lineas.id_pacientes_abonos')
                        ->on('pacientes_abonos.id_empresa','=','pacientes_abonos_lineas.id_empresa');
                    })
                ->join('obra_social',function($join){
                    $join->on('pacientes_abonos_lineas.id_obra_social', '=', 'obra_social.id')
                        ->on('pacientes_abonos_lineas.id_empresa','=','obra_social.id_empresa');
                    })
                ->join('obra_social_prestaciones',function($join){
                    $join->on('pacientes_abonos_lineas.id_obra_social_prestaciones', '=', 'obra_social_prestaciones.id')
                        ->on('pacientes_abonos_lineas.id_empresa','=','obra_social_prestaciones.id_empresa');
                    })
                ->LeftJoin('especialidades',function($join){
                    $join->on('pacientes_abonos_lineas.id_especialidad', '=', 'especialidades.id')
                        ->on('pacientes_abonos_lineas.id_empresa','=','especialidades.id_empresa');
                    })
                ->LeftJoin('medicos',function($join){
                    $join->on('pacientes_abonos_lineas.id_medico', '=', 'medicos.id')
                        ->on('pacientes_abonos_lineas.id_empresa','=','medicos.id_empresa');
                    })
                ->select(DB::raw("pacientes_abonos.fecha, pacientes_abonos.numero, CONCAT(pacientes.apellido_nombre, ' (', pacientes.dni, ')') as paciente, obra_social.descripcion as obra_social, obra_social_prestaciones.descripcion as obra_social_prestaciones, medicos.apellido as medico, especialidades.descripcion as especialidad, pacientes_abonos_lineas.tipo_vencimiento, (case pacientes_abonos_lineas.tipo_vencimiento when 1 then 'CANTIDAD' when 2 then 'FECHA VENC.' when 3 then 'CANTIDAD / FECHA VENC.' else '' end) as tipo_vencimiento_descripcion, pacientes_abonos_lineas.cantidad, pacientes_abonos_lineas.saldo_cantidad, round((pacientes_abonos_lineas.cantidad-pacientes_abonos_lineas.saldo_cantidad)*100/cantidad,2) as porcentaje_uso, pacientes_abonos_lineas.fecha_vencimiento"))
                ->where('pacientes_abonos.id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw("(case pacientes_abonos_lineas.tipo_vencimiento when 1 then saldo_cantidad>0 when 2 then fecha_vencimiento>=current_date when 3 then saldo_cantidad>0 and fecha_vencimiento>=current_date else 1=2 end)")
                ->whereraw("not exists(select * from turnos join turnos_lineas on turnos.id=turnos_lineas.id_turno and turnos.id_empresa=turnos_lineas.id_empresa where turnos_lineas.id_empresa=pacientes_abonos.id_empresa and turnos_lineas.id_paciente=pacientes_abonos.id_paciente and turnos_lineas.id_pacientes_abonos_lineas=pacientes_abonos_lineas.id and turnos.fecha between '".$request->desde_fecha."' and '".$request->hasta_fecha."')")
                ->orderBy('pacientes_abonos.id', 'asc', 'pacientes_abonos_lineas.id', 'asc')
                ->get();
        
        $pdf = \PDF::loadView('pdf.abonos_listado_sin_turnos', ['abonos'=>$abonos, 'desde_fecha'=>$desde_fecha, 'hasta_fecha'=>$hasta_fecha]);
        return $pdf->setPaper('a4', 'landscape')->stream();
    }

    public function listado_ordenes_medicas(Request $request, $desde_fecha, $hasta_fecha, $tipo_listado){
        $abonos= Pacientes_AbonosModel::join('pacientes_abonos_lineas',function($join){
                    $join->on('pacientes_abonos.id','=','pacientes_abonos_lineas.id_pacientes_abonos')
                        ->on('pacientes_abonos.id_empresa','=','pacientes_abonos_lineas.id_empresa');
                    })
                ->join('obra_social',function($join){
                    $join->on('pacientes_abonos_lineas.id_obra_social', '=', 'obra_social.id')
                        ->on('pacientes_abonos_lineas.id_empresa','=','obra_social.id_empresa');
                    })
                ->join('obra_social_prestaciones',function($join){
                    $join->on('pacientes_abonos_lineas.id_obra_social_prestaciones', '=', 'obra_social_prestaciones.id')
                        ->on('pacientes_abonos_lineas.id_empresa','=','obra_social_prestaciones.id_empresa');
                    })
                ->join('pacientes',function($join){
                    $join->on('pacientes_abonos.id_paciente', '=', 'pacientes.id')
                        ->on('pacientes_abonos.id_empresa','=','pacientes.id_empresa');
                    })
                ->LeftJoin('especialidades',function($join){
                    $join->on('pacientes_abonos_lineas.id_especialidad', '=', 'especialidades.id')
                        ->on('pacientes_abonos_lineas.id_empresa','=','especialidades.id_empresa');
                    })
                ->LeftJoin('medicos',function($join){
                    $join->on('pacientes_abonos_lineas.id_medico', '=', 'medicos.id')
                        ->on('pacientes_abonos_lineas.id_empresa','=','medicos.id_empresa');
                    })
                ->selectraw("pacientes_abonos.fecha, pacientes_abonos.numero, pacientes.apellido_nombre, pacientes.dni, case when pacientes_abonos_lineas.id_medico=0 then 'GENERAL' else concat(medicos.apellido, ' ', medicos.nombre) end as medico, case when pacientes_abonos_lineas.id_especialidad=0 then 'GENERAL' else especialidades.descripcion end as especialidad, obra_social.descripcion as obra_social, obra_social_prestaciones.descripcion as prestacion, (case pacientes_abonos_lineas.orden_medica when 1 then 'ENTREGADO' when 2 then 'PENDIENTE DE ENTREGA' else '' end) as orden_medica_descripcion, pacientes_abonos_lineas.orden_medica, pacientes_abonos_lineas.orden_medica_fecha")
                ->where('pacientes_abonos.id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw("pacientes_abonos.fecha between '".$desde_fecha."' and '".$hasta_fecha."'")
                ->whereraw("pacientes_abonos_lineas.orden_medica = case when ".$tipo_listado."<>3 then ".$tipo_listado." else pacientes_abonos_lineas.orden_medica end")
                ->orderBy('pacientes_abonos.id', 'asc', 'pacientes_abonos_lineas.id', 'asc')
                ->get();
        
        $pdf = \PDF::loadView('pdf.abonos_listado_ordenes_medicas', ['abonos'=>$abonos, 'desde_fecha'=>$desde_fecha, 'hasta_fecha'=>$hasta_fecha, 'tipo_listado'=>$tipo_listado]);
        return $pdf->setPaper('a4', 'landscape')->stream();
    }

    public function listado_autorizaciones(Request $request, $desde_fecha, $hasta_fecha, $tipo_listado){
        $abonos= Pacientes_AbonosModel::join('pacientes_abonos_lineas',function($join){
                    $join->on('pacientes_abonos.id','=','pacientes_abonos_lineas.id_pacientes_abonos')
                        ->on('pacientes_abonos.id_empresa','=','pacientes_abonos_lineas.id_empresa');
                    })
                ->join('obra_social',function($join){
                    $join->on('pacientes_abonos_lineas.id_obra_social', '=', 'obra_social.id')
                        ->on('pacientes_abonos_lineas.id_empresa','=','obra_social.id_empresa');
                    })
                ->join('obra_social_prestaciones',function($join){
                    $join->on('pacientes_abonos_lineas.id_obra_social_prestaciones', '=', 'obra_social_prestaciones.id')
                        ->on('pacientes_abonos_lineas.id_empresa','=','obra_social_prestaciones.id_empresa');
                    })
                ->join('pacientes',function($join){
                    $join->on('pacientes_abonos.id_paciente', '=', 'pacientes.id')
                        ->on('pacientes_abonos.id_empresa','=','pacientes.id_empresa');
                    })
                ->LeftJoin('especialidades',function($join){
                    $join->on('pacientes_abonos_lineas.id_especialidad', '=', 'especialidades.id')
                        ->on('pacientes_abonos_lineas.id_empresa','=','especialidades.id_empresa');
                    })
                ->LeftJoin('medicos',function($join){
                    $join->on('pacientes_abonos_lineas.id_medico', '=', 'medicos.id')
                        ->on('pacientes_abonos_lineas.id_empresa','=','medicos.id_empresa');
                    })
                ->selectraw("pacientes_abonos.fecha, pacientes_abonos.numero, pacientes.apellido_nombre, pacientes.dni, case when pacientes_abonos_lineas.id_medico=0 then 'GENERAL' else concat(medicos.apellido, ' ', medicos.nombre) end as medico, case when pacientes_abonos_lineas.id_especialidad=0 then 'GENERAL' else especialidades.descripcion end as especialidad, obra_social.descripcion as obra_social, obra_social_prestaciones.descripcion as prestacion, (case pacientes_abonos_lineas.autorizado when 1 then 'AUTORIZADO' when 2 then 'PENDIENTE DE AUTORIZAR' else '' end) as autorizado_descripcion, pacientes_abonos_lineas.autorizado, pacientes_abonos_lineas.autorizado_fecha, pacientes_abonos_lineas.autorizado_token, pacientes_abonos_lineas.autorizado_sesiones")
                ->where('pacientes_abonos.id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw("pacientes_abonos.fecha between '".$desde_fecha."' and '".$hasta_fecha."'")
                ->whereraw("pacientes_abonos_lineas.autorizado = case when ".$tipo_listado."<>3 then ".$tipo_listado." else pacientes_abonos_lineas.autorizado end")
                ->orderBy('pacientes_abonos.id', 'asc', 'pacientes_abonos_lineas.id', 'asc')
                ->get();
        
        $pdf = \PDF::loadView('pdf.abonos_listado_autorizado', ['abonos'=>$abonos, 'desde_fecha'=>$desde_fecha, 'hasta_fecha'=>$hasta_fecha, 'tipo_listado'=>$tipo_listado]);
        return $pdf->setPaper('a4', 'landscape')->stream();
    }

    public function listado_ordenes_medicas_pagos(Request $request, $desde_fecha, $hasta_fecha, $tipo_listado){
        $abonos= Pacientes_AbonosModel::join('pacientes_abonos_lineas',function($join){
                    $join->on('pacientes_abonos.id','=','pacientes_abonos_lineas.id_pacientes_abonos')
                        ->on('pacientes_abonos.id_empresa','=','pacientes_abonos_lineas.id_empresa');
                    })
                ->join('obra_social',function($join){
                    $join->on('pacientes_abonos_lineas.id_obra_social', '=', 'obra_social.id')
                        ->on('pacientes_abonos_lineas.id_empresa','=','obra_social.id_empresa');
                    })
                ->join('obra_social_prestaciones',function($join){
                    $join->on('pacientes_abonos_lineas.id_obra_social_prestaciones', '=', 'obra_social_prestaciones.id')
                        ->on('pacientes_abonos_lineas.id_empresa','=','obra_social_prestaciones.id_empresa');
                    })
                ->join('pacientes',function($join){
                    $join->on('pacientes_abonos.id_paciente', '=', 'pacientes.id')
                        ->on('pacientes_abonos.id_empresa','=','pacientes.id_empresa');
                    })
                ->LeftJoin('especialidades',function($join){
                    $join->on('pacientes_abonos_lineas.id_especialidad', '=', 'especialidades.id')
                        ->on('pacientes_abonos_lineas.id_empresa','=','especialidades.id_empresa');
                    })
                ->LeftJoin('medicos',function($join){
                    $join->on('pacientes_abonos_lineas.id_medico', '=', 'medicos.id')
                        ->on('pacientes_abonos_lineas.id_empresa','=','medicos.id_empresa');
                    })
                ->selectraw("pacientes_abonos.fecha, pacientes_abonos.numero, pacientes.apellido_nombre, pacientes.dni, case when pacientes_abonos_lineas.id_medico=0 then 'GENERAL' else concat(medicos.apellido, ' ', medicos.nombre) end as medico, case when pacientes_abonos_lineas.id_especialidad=0 then 'GENERAL' else especialidades.descripcion end as especialidad, obra_social.descripcion as obra_social, obra_social_prestaciones.descripcion as prestacion, (case pacientes_abonos_lineas.pago when 1 then 'PAGADO' when 2 then 'PENDIENTE DE PAGAR' else '' end) as pago_descripcion, pacientes_abonos_lineas.pago, pacientes_abonos_lineas.pago_fecha")
                ->where('pacientes_abonos.id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw("pacientes_abonos.fecha between '".$desde_fecha."' and '".$hasta_fecha."'")
                ->whereraw("pacientes_abonos_lineas.pago = case when ".$tipo_listado."<>3 then ".$tipo_listado." else pacientes_abonos_lineas.pago end")
                ->orderBy('pacientes_abonos.id', 'asc', 'pacientes_abonos_lineas.id', 'asc')
                ->get();
        
        $pdf = \PDF::loadView('pdf.abonos_listado_ordenes_medicas_pagos', ['abonos'=>$abonos, 'desde_fecha'=>$desde_fecha, 'hasta_fecha'=>$hasta_fecha, 'tipo_listado'=>$tipo_listado]);
        return $pdf->setPaper('a4', 'landscape')->stream();
    }
}
