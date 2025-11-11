<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Calendario_Feriados_LineasModel extends Model
{
    protected $table = 'calendario_feriados_lineas';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_calendario_feriado', 'id_medico_especialidad']; // Los nombre de los campos

    // Uns linea de Feriado tiene una sola Empresa
    public function calendario_feriados_lineas_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Una linea de Feriado tiene un solo feriado
    public function calendario_feriados_lineas_calendario_feriados(){
        return $this->belongsTo('app/Models/Calendario_FeriadosModel');
    }

    // Una linea de Feriado tiene un Medico especialidad
    public function calendario_feriados_lineas_medicos_especialidades(){
        return $this->belongsTo('app/Models/Medicos_EspecialidadesModel');
    }
}
