<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresas_Facturacion_WSModel extends Model
{
    protected $table = 'empresas_facturacion_ws';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_empresa_facturacion', 'certificado_digital', 'privada_key', 'desde_fecha', 'hasta_fecha']; // Los nombre de los campos

    // Una empresa facturacion ws tiene una sola Empresa
    public function empresas_facturacion_ws_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Una empresa facturacion ws tiene una sola Empresa Facturacion
    public function empresas_facturacion_ws_empresas_facturacion(){
        return $this->belongsTo('app/Models/Empresas_FacturacionModel');
    }
}
