<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Pacientes_Abonos_Lineas_InternasModel extends Model
{
    protected $table = 'pacientes_abonos_lineas_internas';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_user', 'id_pacientes_abonos_lineas', 'tipo', 'tipo', 'cantidad', 'observacion']; // Los nombre de los campos

    // Un movimiento interno tiene una sola Empresa
    public function pacientes_abonos_lineas_internas_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un movimiento interno tiene un solo Usuario
    public function pacientes_abonos_lineas_internas_users(){
        return $this->belongsTo('app/User');
    }

    // Un movimiento interno tiene un solo abonos lineas
    public function pacientes_abonos_lineas_internas_pacientes_abonos_lineas(){
        return $this->belongsTo('app/Models/Pacientes_Abonos_LineasModel');
    }
}
