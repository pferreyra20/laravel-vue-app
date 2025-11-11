<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Turnos_Lineas_PrestacionesModel extends Model
{
    protected $table = 'turnos_lineas_prestaciones';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_turno_linea', 'id_obra_social_prestaciones', 'cantidad', 'coseguro', 'turnos_reservados', 'observacion', 'total_sin_descuento', 'tipo_descuento, descuento', 'total', 'original']; // Los nombre de los campos

    // La prestacion del turno tiene un solo turno
    public function turnos_lineas_prestaciones_turnos_lineas(){
    	return $this->belongsTo('app/Models/Turnos_LineasModel');
    }

    // La prestacion del turno tiene una sola prestacion
    public function turnos_lineas_prestaciones_obra_social_prestaciones(){
    	return $this->belongsTo('app/Models/Obra_Social_PrestacionesModel');
    }

    // La prestacion tiene un solo empresa
    public function turnos_lineas_prestaciones_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }
}
