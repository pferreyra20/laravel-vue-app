<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tipo_Comprobantes_AFIPModel extends Model
{
    protected $table = 'tipo_comprobantes_afip';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'descripcion', 'desde_fecha', 'hasta_fecha', 'activo']; // Los nombre de los campos

    public $timestamps = false;
}
