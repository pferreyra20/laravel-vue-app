<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Pacientes_AbonosModel extends Model
{
 	protected $table = 'pacientes_abonos';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_paciente', 'id_user', 'fecha', 'total', 'observacion', 'numero', 'total_sin_descuento', 'tipo_descuento', 'descuento', 'descuento_recargo', 'copia_id_pacientes_abonos_origen']; // Los nombre de los campos

    // Un Abono tiene una sola Empresa
    public function pacientes_abonos_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un abono tiene un solo paciente
    public function pacientes_abonos_pacientes(){
    	return $this->belongsTo('app/Models/PacientesModel');
    }

    // Un abono tiene un solo usuarios
    public function pacientes_abonos_users(){
    	return $this->belongsTo('app/User');
    }

    // Un abono puede estar en muchos abonos_lineas
    public function pacientes_abonos_pacientes_abonos_lineas(){
        return $this->hasMany('app/Models/Pacientes_Abonos_LineasModel');
    }
}
