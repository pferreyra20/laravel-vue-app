<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsAppModel extends Model
{
    protected $table = 'whatsapp';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'id_empresa', 'id_user', 'type_message', 'status_message', 'id_message', 'id_message_answer', 'id_paciente', 'number_wa', 'number_sgt', 'text', 'id_turno_linea', 'leido', 'format_message', 'file_id', 'file_url', 'file_url_local', 'file_name']; // Los nombre de los campos

    // Un whatsapp tiene una sola Empresa
    public function whatsapp_empresas(){
        return $this->belongsTo('app/Models/EmpresasModel');
    }
}
