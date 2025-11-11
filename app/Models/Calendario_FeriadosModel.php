<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Calendario_FeriadosModel extends Model
{
    protected $table = 'calendario_feriados';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_user', 'descripcion', 'desde_fecha', 'hasta_fecha']; // Los nombre de los campos

    // Un Feriado tiene una sola Empresa
    public function calendario_feriados_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un Calendariotiene un solo usuarios
    public function calendario_feriado_users(){
        return $this->belongsTo('app/User');
    }

    // Un Calendario puede estar en muchas Lineas de Calendario
    public function calendario_feriado_calendario_feriado_lineas(){
    	return $this->hasMany('app/Models/Calendario_Feriados_LineasModel');
    }

}
