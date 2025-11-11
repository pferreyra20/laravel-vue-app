<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\PersonasModels;
use sgt\Models\ProveedoresModels;
use sgt\Http\Requests\PersonasRequest;
use Illuminate\Support\Facades\DB;

class ProveedoresController extends Controller
{
	public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;
        $critbusqueda = $request->critbusqueda;

        if ($busqueda==''){
            $table = ProveedoresModels::join('personas','proveedores.id','=','personas.id')
            	->select('proveedores.id', 'personas.nombre', 'personas.tipo_documento', 'personas.num_documento', 'personas.direccion', 'personas.telefono', 'personas.email', 'proveedores.contacto', 'proveedores.telefono_contacto')
            	->orderBy('proveedores.id', 'desc')
            	->paginate(7);    
        } else {
            $table = ProveedoresModels::join('personas','proveedores.id','=','personas.id')
            	->select('proveedores.id', 'personas.nombre', 'personas.tipo_documento', 'personas.num_documento', 'personas.direccion', 'personas.telefono', 'personas.email', 'proveedores.contacto', 'proveedores.telefono_contacto')
            	->where('personas.'.$critbusqueda, 'like', '%'.$busqueda.'%')
            	->orderBy('proveedores.id', 'desc')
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

    public function store(PersonasRequest $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        try{
        	//Inicio transaccion
        	DB::beginTransaction();

        	$this->save(1, $request);

        	DB::commit();
        } catch (Exception $e){
        	DB::rollBack();
        }

    }

    public function update(PersonasRequest $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        try{
        	//Inicio transaccion
        	DB::beginTransaction();

        	$this->save(2, $request);

        	DB::commit();
        } catch (Exception $e){
        	DB::rollBack();
        }
    }


    private function save($accion, $request){
    	// Guardo la Persona
        if ($accion==1){
            // Insert
            $personas = new PersonasModels;
        } else {
            // Update
            $proveedores = ProveedoresModels::findOrFail($request->id);  
            $personas = PersonasModels::findOrFail($proveedores->id);  
        }
        $personas->nombre         = $request->nombre;
        $personas->tipo_documento = $request->tipo_documento;
        $personas->num_documento  = $request->num_documento;
        $personas->direccion      = $request->direcion;
        $personas->telefono       = $request->telefono;
        $personas->email          = $request->email;
        $personas->save();

        // Guardo el Proveedor
		if ($accion==1){
            // Insert
            $proveedores = new ProveedoresModels;
            $proveedores->id = $personas->id;
        }

        $proveedores->contacto          = $request->contacto;
        $proveedores->telefono_contacto = $request->telefono_contacto;
        $proveedores->save();        
    }

    public function select(Request $request){
        if (!$request->ajax()) return redirect('/');

        $filtro = $request->filtro;
        $proveedores = ProveedoresModels::join('personas','proveedores.id','=','personas.id')
            ->select('personas.id','personas.nombre','personas.num_documento')
            ->where('personas.nombre', 'like', '%'.$filtro.'%')
            ->orwhere('personas.num_documento', 'like', '%'.$filtro.'%')
            ->orderBy('personas.nombre', 'asc')->get();

        return ['proveedores' => $proveedores];
    }
}
