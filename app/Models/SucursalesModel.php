<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class SucursalesModel extends Model
{
    protected $table = 'sucursales';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_tipo_comprobante', 'letra', 'sucursal', 'tipo_numeracion', 'ultimo_numero', 'imprime', 'copias', 'id_empresa_facturacion', 'id_tipo_comprobante_afip']; // Los nombre de los campos

    // Un tipo de comprobante tiene una sola Empresa
    public function sucursales_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Una sucursal tiene una solo tipo de comprobnate
    public function sucursales_tipo_comprobantes(){
    	return $this->belongsTo('app/Models/Tipo_ComprobantesModel');
    }
}
