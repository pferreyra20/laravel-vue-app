<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Tasas_IVAModel extends Model
{
    protected $table = 'tasas_iva';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'fecha', 'id_user', 'descripcion', 'tasa', 'activo']; // Los nombre de los campos

    public $timestamps = false;
    
    // Un movimiento de caja tiene una sola Empresa
    public function tasas_iva_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un turno tiene un solo usuarios
    public function tasas_iva_users(){
        return $this->belongsTo('app/User');
    }

    // Un Tasad IVA puede estar en muchos articulos
    public function tasas_iva_articulos(){
        return $this->hasMany('app/Models/ArticulosModel');
    }
}
