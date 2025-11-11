<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class users_logModel extends Model
{
    use HasFactory;

    protected $table = 'users_log';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_user']; // Los nombre de los campos

    // Un log de usuario tiene una sola empresa
    public function users_log_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un log de usuario tiene un solo usuarios
    public function users_log_users(){
    	return $this->belongsTo('app/User');
    }

}
