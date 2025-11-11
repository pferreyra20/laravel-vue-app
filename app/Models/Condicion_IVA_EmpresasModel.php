<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class Condicion_IVA_EmpresasModel extends Model
{
    protected $table = 'condicion_iva_empresas';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_condicion_iva', 'letra']; // Los nombre de los campos

    // Un condicion de iva tiene un solo empresa
    public function condicion_iva_empresas_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }

    // Un condicion de emporesa de iva tiene un solo condicion de iva
    public function condicion_iva_empresas_condicion_iva(){
        return $this->belongsTo('app/Models/Condicion_IVAModel');
    }

    // Una Condicion de IVA puede estar en muchas Obras Sociales
    public function condicion_iva_empresas_obra_social(){
        return $this->hasMany('app/Models/Obra_SocialModel');
    }

    // Una Condicion de IVA puede estar en muchas tarjetas de credito
    public function condicion_iva_empresas_tarjetas_creditos(){
        return $this->hasMany('app/Models/Tarjetas_CreditosModel');
    }

    // Una Condicion de IVA puede estar en muchos bancos
    public function condicion_iva_empresas_bancos(){
        return $this->hasMany('app/Models/BancosModel');
    }

    // Una Condicion de IVA puede estar en muchos medicos
    public function condicion_iva_empresas_medicos(){
        return $this->hasMany('app/Models/MedicosModel');
    }

    public $timestamps = false;
}
