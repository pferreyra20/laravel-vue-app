<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Pacientes_Abonos_LineasModel extends Model
{
    protected $table = 'pacientes_abonos_lineas';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_pacientes_abonos', 'id_medico', 'id_especialidad', 'id_obra_social', 'id_obra_social_prestaciones', 'cantidad', 'coseguro', 'descuento', 'total', 'tipo_vencimiento', 'saldo_cantidad', 'fecha_vencimiento', 'observacion', 'tipo_descuento', 'orden_medica', 'orden_medica_fecha', 'copia_id_pacientes_abonos_lineas_origen', 'autorizado', 'autorizado_fecha', 'tipo_facturacion', 'pago', 'pago_fecha', 'autorizado_token', 'autorizado_sesiones']; // Los nombre de los campos

    // Un Linea tiene una sola Empresa
    public function pacientes_abonos_lineas_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un linea tiene un solo abono
    public function pacientes_abonos_lineas_pacientes_abono(){
    	return $this->belongsTo('app/Models/Pacientes_AbonosModel');
    }

    // Un linea tiene una sola obra social
    public function pacientes_abonos_lineas_obra_social(){
    	return $this->belongsTo('app/Models/Obra_SocialModel');
    }

    // Un linea tiene una sola obra social
    public function pacientes_abonos_lineas_obra_social_prestaciones(){
    	return $this->belongsTo('app/Models/Obra_Social_PrestacionesModel');
    }

    // Una linea puede estar en muchas abonos interna
    public function pacientes_abonos_lineas_pacientes_abonos_lineas_internas(){
        return $this->hasMany('app/Models/Pacientes_Abonos_Lineas_InternasModel');
    }
}
