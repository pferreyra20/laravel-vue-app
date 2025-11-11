<?php

namespace sgt\Http\Controllers\Auth;

use sgt\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use sgt\User;
use sgt\Models\users_logModel;
use sgt\Models\Parametros_GeneralesModel;

class LoginController extends Controller
{
    public function showLoginForm(){
        return view('auth.login');
    }

    public function login(Request $request){
        $this->validateLogin($request);

        if (Auth::attempt(['id_empresa' => $request->id_empresa, 'usuario' => $request->usuario, 'password' => $request->password, 'condicion' => 1])){

            // Parametro general
            $parametros_generales = Parametros_GeneralesModel::select('id_users_pronet')
                ->where('id_empresa', '=', \Auth::user()->id_empresa)
                ->get();
            
            // Registra el log si no es pronet
            if (\Auth::user()->id != $parametros_generales[0]->id_users_pronet) {
                $log = new users_logModel;
                $log->id_empresa = \Auth::user()->id_empresa;
                $log->id_user = \Auth::user()->id;

            $log->save();
            }
            
            return redirect()->route('main');
        }

        return back()
        ->withErrors(['usuario' => trans('auth.failed')])
        ->withInput(request(['usuario', 'id_empresa']));
    }

    protected function validateLogin(Request $request){
        $this->validate($request, [
            'id_empresa'  => 'required|not_in:0',
            'usuario'  => 'required|string',
            'password' => 'required|string'
        ]);
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();

        
        return redirect('/');
    }
}
