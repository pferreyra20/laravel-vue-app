<?php

namespace sgt;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['id', 'usuario', 'password', 'condicion', 'id_rol', 'id_empresa', 'nombre', 'e_mail', 'id_medico', 'fecha_cierre_caja', 'avatar', 'finalizar_turnos', 'agregar_prestaciones_turnos', 'reservar_turnos', 'detalle_caja_consultar_turnos', 'modulo_consultorio_secretaria'];

    public $timestamps = true;

    protected $hidden = [
        'password', 'remember_token',
    ];

    // Un usuario tiene un solo rol
    public function roles(){
        return $this->belongsTo('app/Models/RolesModels');
    }

    // Un usuario tiene una sola persona
    public function personas(){
        return $this->belongsTo('app/Models/PersonasModels');
    }

    // Un Usuario puede estar en muchos turnos_lineas
    public function users_turnos_lineas(){
        return $this->hasMany('app/Models/Turnos_LineasModel');
    }

    // Un Usuario puede estar en muchas Historias Clinicas
    public function users_pacientes_historias_clinicas(){
        return $this->hasMany('app/Models/Pacientes_Historias_ClinicasModel');
    }

    // Un Usuario puede estar en muchos Abonos
    public function users_pacientes_abonos(){
        return $this->hasMany('app/Models/Pacientes_AbonosModel');
    }

    // Un Usuario puede estar en muchas fichas de Quiropraxia
    public function users_pacientes_ficha_quiropraxia(){
        return $this->hasMany('app/Models/Pacientes_Ficha_QuiropraxiaModel');
    }

    // Un Usuario puede estar en muchas movimientos de caja
    public function users_movimientos_caja(){
        return $this->hasMany('app/Models/Movimientos_CajaModel');
    }

    // Un Usuario puede estar en muchas movimientos de tarjeta
    public function users_tarjetas_creditos_movimientos(){
        return $this->hasMany('app/Models/Tarjetas_Creditos_MovimientosModel');
    }

    // Un Usuario puede estar en muchas movimientos de bancos propios
    public function users_bancos_propios_movimientos(){
        return $this->hasMany('app/Models/Bancos_Propios_MovimientosModel');
    }

    // Un Usuario puede estar en muchos cheques
    public function users_cheques_terceros(){
        return $this->hasMany('app/Models/Cheques_TercerosModel');
    }

    // Un Usuario puede estar en muchas notas
    public function users_notas(){
        return $this->hasMany('app/Models/NotasModel');
    }

    // Un Usuario puede estar en muchas abonos internas
    public function users_pacientes_abonos_lineas_internas(){
        return $this->hasMany('app/Models/Pacientes_Abonos_Lineas_InternasModel');
    }

    // Un Usuario puede estar en muchas abonos internas
    public function users_tasas_iva(){
        return $this->hasMany('app/Models/Tasas_IVAModel');
    }
    
    // Un Usuario puede estar en muchas empresas facturacion
    public function users_empresas_facturacion(){
        return $this->hasMany('app/Models/Empresas_FacturacionModel');
    }

    // Un Usuario puede estar en muchas ventas
    public function users_ventas(){
        return $this->hasMany('app/Models/VentasModel');
    }

    // Un Usuario puede estar en muchos los Log
    public function users_users_log(){
        return $this->hasMany('app/Models/users_logModel');
    }

    // Un Usuario puede estar en muchos los Log acciones
    public function users_users_log_acciones(){
        return $this->hasMany('app/Models/Users_Log_AccionesModel');
    }

    // Un Usuario puede estar en muchos calendarios
    public function users_calendario_feriados(){
        return $this->hasMany('app/Models/Calendario_FeriadosModel');
    }

    // Un Usuario puede estar en muchos stock_movimientos
    public function users_stock_movimientos(){
        return $this->hasMany('app/Models/Stock_MovimientosModel');
    }
}
