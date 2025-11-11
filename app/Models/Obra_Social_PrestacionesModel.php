<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Obra_Social_PrestacionesModel extends Model
{
    protected $table = 'obra_social_prestaciones';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_obra_social', 'descripcion', 'arancel', 'coseguro', 'turnos_reservados', 'observacion', 'activo', 'codigo', 'activo_web', 'limites_sesiones_dia', 'tipo', 'cantidad_sesiones_abono', 'total_abono', 'id_tasa_iva']; // Los nombre de los campos

    // Un Prestacion tiene una sola Empresa
    public function prestaciones_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un Prestacion tiene una sola Obra Social
    public function prestaciones_obra_social(){
    	return $this->belongsTo('app/Models/Obra_SocialModel');
    }

    // Prestacion puede tener muchos historiales
    public function prestaciones_historial(){
        return $this->hasMany('app/Models/Obra_Social_Prestaciones_HistorialModel');
    }

    // Un Prestacion puede estar en pacientes_abonos_lineas
    public function prestaciones_pacientes_abonos_lineas(){
        return $this->hasMany('app/Models/Pacientes_Abonos_LineasModel');
    }
}
