<?php

namespace sgt\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationsModels extends Model
{
	protected $table = 'notifications';
    //protected $primaryKey = 'ciden'; // Se usa si el campo identidad no se llama id
    protected $fillable = ['id', 'type', 'notifiable_type', 'notifiable_id', 'data']; 
}
