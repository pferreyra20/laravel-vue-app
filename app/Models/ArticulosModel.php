<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArticulosModel extends Model
{
    protected $table = 'articulos';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_rubro', 'codigo', 'descripcion', 'costo', 'id_tasa_iva', 'utilidad', 'precio_venta', 'activo']; // Los nombre de los campos


    // Un Articulo tiene una sola Empresa
    public function articulos_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un Articulos tiene una sola Rubro
    public function articulos_rubros(){
        return $this->belongsTo('app/Models/RubrosModel');
    }

    // Un Articulos tiene una tasa de iva
    public function articulos_tasas_iva(){
        return $this->belongsTo('app/Models/Tasas_IVAModel');
    }
}
