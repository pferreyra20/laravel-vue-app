<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\MedicosModel;
use Illuminate\Support\Facades\DB;

class MedicosController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = MedicosModel::where('id_empresa', '=', \Auth::user()->id_empresa)
                ->orderBy('id', 'desc')
                ->paginate(15);    
        } else {
            $table = MedicosModel::where('id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw('UPPER(apellido) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).')')
                ->orwhereraw('UPPER(nombre) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).')')
                ->orderBy('apellido', 'asc', 'nombre', 'asc')
                ->paginate(15);    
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

    public function destroy(Request $request)
    {
    	// Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');
        MedicosModel::destroy($request->id);
    }

    public function select(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $select = MedicosModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('activo', '=', '1')
            ->selectraw("id, CONCAT(apellido, ' ', nombre) as nombre, domicilio, id_condicion_iva_empresa, cuit")
            ->orderBy('apellido', 'asc', 'nombre', 'asc')
            ->get();    

        return [ 'select' => $select ];
    }

    public function select_all(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $select = MedicosModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->selectraw("id, CONCAT(apellido, ' ', nombre) as nombre, domicilio, id_condicion_iva_empresa, cuit")
            ->orderBy('apellido', 'asc', 'nombre', 'asc')
            ->get();    

        return [ 'select' => $select ];
    }

    public function select_e(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $select = MedicosModel::join('medicos_especialidades',function($join){
                $join->on('medicos.id','=','medicos_especialidades.id_medico')
                     ->on('medicos.id_empresa','=','medicos_especialidades.id_empresa');
            })
            ->join('especialidades',function($join){
                $join->on('medicos_especialidades.id_especialidad','=','especialidades.id')
                     ->on('medicos_especialidades.id_empresa','=','especialidades.id_empresa');
            })
            ->select(DB::raw('medicos.id, (medicos.apellido || chr(32) || medicos.nombre) as medico, medicos_especialidades.id as id_medico_especialidad'))
            ->where('medicos.id_empresa', '=', \Auth::user()->id_empresa)
            ->where('medicos.activo', '=', '1')
            ->where('especialidades.activo', '=', '1')
            ->where('medicos_especialidades.activo', '=', '1')
            ->where('medicos_especialidades.id_especialidad', '=', $request->id_especialidad)
            ->orderBy('medicos.apellido', 'asc', 'medicos.nombre', 'asc')
            ->get();    

        return [ 'select' => $select ];
    }

    private function save($accion, $request){
        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'apellido'=>'required',
            'nombre'=>'required',
            'matricula'=>'required|not_in:0'
        ];

        $messages = [
            'apellido.required'=>'El APELLIDO del medico es obligatorio',
            'nombre.required' => 'El NOMBRE del medico es obligatorio',
            'matricula.required' => 'La MATRICULA del medico es obligatoria',
            'matricula.not_in' => 'La MATRICULA del medico no puede ser CERO'
        ];
        $this->validate($request, $rules, $messages);

        if ($accion==1){
            // Insert
            $table = new MedicosModel;
            $table->id_empresa = \Auth::user()->id_empresa;
        } else {
            // Update
            $table = MedicosModel::findOrFail($request->id);  
        }

        $table->apellido = $request->apellido;
		$table->nombre = $request->nombre;
		$table->matricula = $request->matricula;
        $table->id_condicion_iva_empresa = $request->id_condicion_iva_empresa;
		$table->cuit = $this->if_null($request->cuit);
		$table->id_localidad = $request->id_localidad;
		$table->domicilio = $this->if_null($request->domicilio);
		$table->e_mail = $this->if_null($request->e_mail);
		$table->telefono = $this->if_null($request->telefono);
		$table->porcentaje = $request->porcentaje;
		$table->activo = $request->activo;
        $table->id_pais = $request->id_pais;

        // Controla la Imagen
        if ($request->hasFile('firma_digital')){
            // Controla que solo suba una imagen
            $rules = ['firma_digital'=>'image'];
            $messages = ['firma_digital.image'=>'Solo se deben subir imagenes como firma digital'];
            $this->validate($request, $rules, $messages);

            $table->firma_digital = $request->file('firma_digital')->store(\Auth::user()->id_empresa . '/medicos/firma_digital');

            // Elimina la imgen anterior
            if ($accion != 1 && $request->firma_digital_ant != '' &&  $request->firma_digital_ant != null && $request->firma_digital_ant != 'firma_default.jpg'){
                unlink(storage_path("app\public/". $request->firma_digital_ant));
            }
        }
        
        $table->save();
    }

    private function if_null($valor) {
    	$this->$valor = (is_null($valor) || empty($valor) || strlen($valor) < 1 ? '' : $valor);

    	return $this->$valor;
    }
}

