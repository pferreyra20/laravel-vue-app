<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class NotasModel extends Model
{
    protected $table = 'notas';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_user', 'fecha', 'nota', 'tipo', 'visible', 'activo', 'id_user_destino', 'fecha_visible_desde', 'fecha_visible_hasta']; // Los nombre de los campos

    // Una Nota tiene una sola Empresa
    public function notas_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Una Nota tiene un solo Usuario
    public function notas_users(){
        return $this->belongsTo('app/User');
    }

     // Una Nota tiene un solo Usuario
    
}
