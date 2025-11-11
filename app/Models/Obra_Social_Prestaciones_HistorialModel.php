<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Obra_Social_Prestaciones_HistorialModel extends Model
{
    protected $table = 'obra_social_prestaciones_historial';
    
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_obra_social_prestaciones', 'fecha_desde', 'fecha_hasta', 'arancel', 'coseguro', 'total_abono']; // Los nombre de los campos

    // Un Historial tiene una sola Empresa
    public function obra_social_prestaciones_historial_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un Historial tiene una sola Prestacion
    public function obra_social_prestaciones_historial_prestaciones(){
    	return $this->belongsTo('app/Models/Obra_Social_PrestacionesModel');
    }

    // Una prestacion puede estar en muchos turnos_lineas_prestaciones
    public function obra_social_prestaciones_historial_turnos_lineas_prestaciones(){
        return $this->hasMany('app/Models/Turnos_Lineas_PrestacionesModel');
    }
}
