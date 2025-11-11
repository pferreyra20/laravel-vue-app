<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Historias_Clinicas_Tecnicas_EtapasModel;

class Historias_Clinicas_Tecnicas_EtapasController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = Historias_Clinicas_Tecnicas_EtapasModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->orderBy('id', 'asc')
            ->paginate(14);    
        } else {
            $table = Historias_Clinicas_Tecnicas_EtapasModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->whereraw('UPPER(descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).')')
            ->orderBy('id','asc')
            ->paginate(14);    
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
        
        Historias_Clinicas_Tecnicas_EtapasModel::destroy($request->id);
    }

    public function select(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $select = Historias_Clinicas_Tecnicas_EtapasModel::select('id', 'descripcion')
            ->where('id_empresa', '=', \Auth::user()->id_empresa)
            ->orderBy('orden', 'asc')
            ->get();    

        return [ 'select' => $select ];
    }

    public function get(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $tecnica = Historias_Clinicas_Tecnicas_EtapasModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('id', '=', $request->id)
            ->get();    

        return [ 'tecnica' => $tecnica ];
    }

    private function save($accion, $request){
        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'descripcion'=>'required'
        ];

        $messages = [
            'descripcion.required'=>'La descripcion de la Tecnica es obligatoria'
        ];
        $this->validate($request, $rules, $messages);
        if ($accion==1){
            // Insert
            $table = new Historias_Clinicas_Tecnicas_EtapasModel;
            $table->id_empresa = \Auth::user()->id_empresa;

        } else {
            // Update
            $table = Historias_Clinicas_Tecnicas_EtapasModel::findOrFail($request->id);  
        }
        $table->descripcion = $request->descripcion;
        $table->orden = $request->orden;
        
        $table->save();
    }

    private function if_null($valor) {
    	$this->$valor = (is_null($valor) || empty($valor) || strlen($valor) < 1 ? '' : $valor);

    	return $this->$valor;
    }
}
