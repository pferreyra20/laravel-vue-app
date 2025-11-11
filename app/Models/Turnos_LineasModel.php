<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Turnos_LineasModel extends Model
{
	protected $table = 'turnos_lineas';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_turno', 'hora', 'estado', 'id_user', 'id_paciente', 'dni', 'apellido', 'nombre', 'id_obra_social', 'nro_afiliado', 'nro_plan', 'celular', 'coseguro', 'id_turno_linea_continuacion','id_pacientes_abonos_lineas', 'hora_llegada', 'observacion', 'primer_turno', 'ficha', 'id_paciente_suma', 'estado_continuacion', 'sobre_turno', 'espera', 'reservado_web', 'e_mail', 'tipo_descuento', 'descuento', 'total', 'descuento_recargo', 'inasistencia', 'confirma_cancela_whatsapp', 'turno_manual', 'turno_edita_asigna_abono']; // Los nombre de los campos

    // Un turno tiene un solo turno
    public function turnos_lineas_turnos(){
    	return $this->belongsTo('app/Models/TurnosModel');
    }

    // Un turno tiene un solo usuarios
    public function turnos_lineas_users(){
    	return $this->belongsTo('app/User');
    }

    // Una turno particulas puede estar en muchos turnos_lineas_prestaciones
    public function turnos_lineas_turnos_lineas_prestaciones(){
        return $this->hasMany('app/Models/Turnos_Lineas_PrestacionesModel');
    }

    // Un turno linea tiene un solo empresa
    public function turnos_lineas_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

}
