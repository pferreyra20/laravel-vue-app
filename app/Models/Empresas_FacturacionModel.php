<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Empresas_FacturacionModel extends Model
{
    protected $table = 'empresas_facturacion';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_user', 'razon_social', 'descripcion', 'id_localidad', 'domicilio', 'id_condicion_iva_empresa', 'cuit', 'dgr', 'fecha_actividad', 'activo', 'principal', 'facturacion_m', 'id_pais', 'tipo_actividad', 'sucursal_afip']; // Los nombre de los campos

    // Una empresa facturacion tiene una sola Empresa
    public function empresas_facturacion_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }
    
    // Una empresa facturacion tiene un solo usuarios
    public function empresas_facturacion_users(){
        return $this->belongsTo('app/User');
    }

    // Una Empresa facturacion puede estar en muchas ventas
    public function empresas_facturacion_ventas(){
        return $this->hasMany('app/Models/VentasModel');
    }

    // Una empresa facturacion tiene un solo Pais
    public function empresas_facturacion_paises(){
    	return $this->belongsTo('app/Models/PaisesModel');
    }

    // Una Empresa facturacion puede estar en Empresas Facturacion WS
    public function empresas_facturacion_empresas_facturacion_ws(){
        return $this->hasMany('app/Models/Empresas_Facturacion_WSModel');
    }
}
