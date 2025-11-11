<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use sgt\Mail\RecuperarPassword;

class UsersController extends Controller
{
	public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = User::join('roles','users.id_rol','=','roles.id')
                ->join('parametros_generales','users.id_empresa','=','parametros_generales.id_empresa')
                ->select('users.id', 'users.usuario', 'users.nombre', 'users.e_mail', 'users.condicion', 'users.id_rol', 'roles.nombre as rol', 'users.id_medico', 'users.fecha_cierre_caja', 'users.avatar','users.finalizar_turnos', 'users.agregar_prestaciones_turnos', 'users.reservar_turnos', 'users.detalle_caja_consultar_turnos', 'users.modulo_consultorio_secretaria')
                ->where('users.id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw('users.id <> parametros_generales.id_users_pronet')
            	->orderBy('users.id', 'desc')
            	->paginate(7);    
        } else {
            $table = User::join('roles','users.id_rol','=','roles.id')
            ->join('parametros_generales','users.id_empresa','=','parametros_generales.id_empresa')
                ->select('users.id', 'users.usuario', 'users.nombre', 'users.e_mail', 'users.condicion', 'users.id_rol', 'roles.nombre as rol', 'users.id_medico', 'users.fecha_cierre_caja', 'users.avatar', 'users.finalizar_turnos', 'users.agregar_prestaciones_turnos', 'users.reservar_turnos', 'users.detalle_caja_consultar_turnos', 'users.modulo_consultorio_secretaria')
            	->where('users.id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw('users.id <> parametros_generales.id_users_pronet')
                ->whereraw('(UPPER(users.usuario) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR UPPER(users.nombre) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).'))')
            	->orderBy('users.id', 'desc')
            	->paginate(7);    
        }
        

        return [
            'pagination' => [
                'total'        => $table->total(),
                'current_page' => $table->currentPage(),
                'per_page'     => $table->perPage(),
                'last_page'    => $table->lastPage(),
                'first_item'   => $table->firstItem(),
                'last_item'    => $table->lastItem(),
            ],
            'table' => $table
        ];
    }

    public function store(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $this->save(1, $request);
    }

    public function update(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

      	$this->save(2, $request);
    }

    public function update_usuario(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $this->save(3, $request);
    }

    public function desactivar(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $table = User::findOrFail($request->id);
        $table->condicion = 'false';
        $table->update();
    }

    public function activar(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $table = User::findOrFail($request->id);
        $table->condicion = 'true';
        $table->update();
    }

    public function get(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $get = User::select('id', 'nombre', 'e_mail', 'id_rol', 'fecha_cierre_caja', 'avatar')
            ->where('id_empresa', '=', \Auth::user()->id_empresa)
        	->where('id', '=', \Auth::user()->id)
            ->get();

        return [ 'get' => $get ];
    }

    public function select(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $select = User::select('id', 'nombre', 'e_mail', 'id_rol', 'fecha_cierre_caja')
            ->where('id_empresa', '=', \Auth::user()->id_empresa)
            ->orderBy('nombre', 'asc')
            ->get();

        return [ 'select' => $select ];
    }

    public function select_no_actual(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $select = User::select('id', 'nombre')
            ->where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('condicion', '=', true)
        	->where('id', '!=', \Auth::user()->id)
            ->get();

        return [ 'select' => $select ];
    }

    public function updatePassword(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
    
        // El nombre no es el de la base de datos sino del objeto en la vista
        $user = \Auth::user();
        $rules = [
            'password_confirmation' => 'required_with:password|same:password|min:8',
            'current_password' => ['required', function ($attribute, $value, $fail) use ($user) {
                if (!\Hash::check($value, $user->password)) {
                    return $fail(__('La contraseña actual no es corresta'));
                }
            }]
        ];
    
        $messages = [
            'current_password.required' => 'Se debe ingresar la contraseña actual!!!',
            'password_confirmation.required' => 'Se debe ingresar la nueva contraseña!!!'
        ];
        $this->validate($request, $rules, $messages);
    
        $table = User::findOrFail(\Auth::user()->id); 
    
        $table->password = bcrypt($request->password_confirmation);
        $table->save();
    }

    public function select_rol_medico(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        return [ 'rol' => \Auth::user()->id_rol, 'id_medico' => \Auth::user()->id_medico, 'finalizar_turnos' => \Auth::user()->finalizar_turnos, 'agregar_prestaciones_turnos' => \Auth::user()->agregar_prestaciones_turnos, 'reservar_turnos' => \Auth::user()->reservar_turnos, 'detalle_caja_consultar_turnos' => \Auth::user()->detalle_caja_consultar_turnos];
    }

    private function save($accion, $request){
        if ($accion != 3) {
            $rules = [
                'usuario'=>'required',
                'nombre'=>'required',
                'e_mail'=>'required|email:rfc,dns',
                'id_rol' => 'required|not_in:0',
                'finalizar_turnos' => 'required|not_in:0',
                'reservar_turnos' => 'required|not_in:0',
                'detalle_caja_consultar_turnos' => 'required|not_in:0',
                'agregar_prestaciones_turnos' => 'required|not_in:0',
                'password_confirmation' => 'required_with:password|same:password|min:8'
            ];
            
            $messages = [
                'usuario.required'=>'El usuario es obligatorio',
                'nombre.required'=>'El nombre es obligatorio',
                'email.required'=>'El email es obligatorio',
                'email.email'=>'El email es invalido',
                'id_rol.not_in' => 'El Rol de usuario es obligatorio',
                'finalizar_turnos.not_in' => 'Se debe indicar si el usuario puede finalizar turnos',
                'reservar_turnos.not_in' => 'Se debe indicar si el usuario puede reservar turnos',
                'detalle_caja_consultar_turnos.not_in' => 'Se debe indicar si el usuario pude ver datos de caja en los turnos finalizados',
                'agregar_prestaciones_turnos.not_in' => 'Se debe indicar si el usuario puede agregar prestaciones al turno!!!',
                'password_confirmation.required' => 'Se debe ingresar la nueva contraseña!!!'
            ];
        } else {
            $rules = [
                'nombre'=>'required',
                'e_mail'=>'required|email:rfc,dns'
            ];
            
            $messages = [
                'nombre.required'=>'El nombre es obligatorio',
                'email.required'=>'El email es obligatorio',
                'email.email'=>'El email es invalido'
            ];
        }
        $this->validate($request, $rules, $messages);

        if ($accion==1){
            // Insert
            $table = new User;
            $table->id_empresa = \Auth::user()->id_empresa;
            $table->condicion = 'true';
            $table->password  = bcrypt($request->password_confirmation);
        } else {
            // Update
            if ($accion==2) {
                $table = User::findOrFail($request->id);  
            } else {
                $table = User::findOrFail(\Auth::user()->id);  
            }

            if ($request->tipo_cierre_caja == 2 && $request->id_rol != 3 && $accion==2) {
                $table->fecha_cierre_caja = $request->fecha_cierre_caja;
            }
        }

        // Controla la Imagen
        if ($request->hasFile('avatar')){
            // Controla que solo suba una imagen
            $rules = ['avatar'=>'image'];
            $messages = ['avatar.image'=>'Solo se deben subir imagenes como avatar'];
            $this->validate($request, $rules, $messages);

            $table->avatar = $request->file('avatar')->store(\Auth::user()->id_empresa . '/avatars/users');

            // Elimina la imgen anterior
            if ($accion != 1 && $request->avatar_ant != '' &&  $request->avatar_ant != null && $request->avatar_ant != 'avatar_default.jpg'){
                unlink(storage_path("app\public/". $request->avatar_ant));
            }
        }

        $table->nombre = $request->nombre;
        $table->e_mail = $request->e_mail;

        if ($accion != 3) {
            $table->usuario = $request->usuario;
            $table->id_rol = $request->id_rol;

            // Permisos de Secretaria
            if ($request->id_rol == 2) {
                $table->modulo_consultorio_secretaria = $request->modulo_consultorio_secretaria;
            } else {
                if ($request->id_rol == 1) {
                    $table->modulo_consultorio_secretaria = 1;
                } else {
                    $table->modulo_consultorio_secretaria = 2;
                }
            }

            // Permisos de Medicos
            if ($request->id_rol == 3) {
                $table->id_medico = $request->id_medico;
                $table->finalizar_turnos = $request->finalizar_turnos;
                $table->reservar_turnos = $request->reservar_turnos;
                $table->agregar_prestaciones_turnos = $request->agregar_prestaciones_turnos;
                $table->detalle_caja_consultar_turnos = $request->detalle_caja_consultar_turnos;
            } else {
                $table->id_medico = 0;
                $table->finalizar_turnos = 1;
                $table->reservar_turnos = 1;
                $table->agregar_prestaciones_turnos = 1;
                $table->detalle_caja_consultar_turnos = 1;
            }
        }
        $table->save();        
    }

    public function recuperar_password(Request $request){
        if (!$request->ajax()) return redirect('/');

        $id = 0;
        $empresa = '';
        $nombre = '';
        $user = '';

        try{
            //Inicio transaccion
            DB::beginTransaction();

            $clave = User::join('empresas','users.id_empresa','=','empresas.id')
                ->selectraw("empresas.descripcion, users.id, users.usuario, users.nombre, (case when users.condicion then 'ACTIVO' else 'INACTIVO' end) as condicion, (case when users.condicion then users.password else '' end) as password")
                ->where('users.id_empresa', '=', $request->id_empresa)
                ->where('users.e_mail', '=', $request->e_mail)
                ->get(); 
            
            foreach ($clave as $key => $value) {
                $id = $value->id;
                $empresa = $value->descripcion;
                $nombre = $value->nombre;
                $user = $value->usuario;
            }

            if ($id!=0) {
                $password = strtoupper(substr(md5(rand()),0,8));  

                $table = User::findOrFail($id); 
                $table->password = bcrypt($password);
                $table->save();

                $message_mail = [
                    'empresa' => $request->id_empresa,
                    'user' => $user,
                    'password' => $password];
                
                Mail::to($request->e_mail)->send(new RecuperarPassword($message_mail));

                DB::commit();
                return ['success'=>'true'];
            } else {
                DB::rollBack();

                return ['success'=>'false'];
            }
            
        } catch (Exception $e){
            DB::rollBack();

            return ['success'=>'false'];

        }
    }
}
