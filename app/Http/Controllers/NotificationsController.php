<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\NotificationsModels;
use Auth;

class NotificationsController extends Controller
{
    public function get(){
    	//return NotificationsModels::all();    
    	/*$unreadNotifications = Auth::user()->unreadNotifications;
    	$fechaActual = date('Y-m-d');
    	foreach ($unreadNotifications as $notification) {
    		if ($fechaActual != $notification->created_at->toDateString()){
    			$notification->markAsRead();
    		}
    	}*/

		//return Auth::user()->notifications;

		//  Lee las notificaciones no leidas
    	return Auth::user()->unreadNotifications;
    }

	public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        $table = Auth::user()->Notifications;
        return ['table' => $table];
    }

	public function read_at(Request $request)
    {
		if (!$request->ajax()) return redirect('/');
		
        auth()->user()->unreadNotifications()->find($request->id)->markAsRead();
        //$notification->markAsRead();
	}
}
