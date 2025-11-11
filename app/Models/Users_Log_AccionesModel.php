<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Users_Log_AccionesModel extends Model
{
    use HasFactory;

    protected $table = 'users_log_acciones';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_user', 'tabla', 'id_tabla', 'accion', 'comentario']; // Los nombre de los campos

    // Un log de usuario tiene una sola empresa
    public function users_log_acciones_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un log de usuario tiene un solo usuarios
    public function users_log_acciones_users(){
    	return $this->belongsTo('app/User');
    }
}
