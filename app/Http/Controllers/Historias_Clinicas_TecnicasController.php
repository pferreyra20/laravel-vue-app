<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Historias_Clinicas_TecnicasModel;

class Historias_Clinicas_TecnicasController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = Historias_Clinicas_TecnicasModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->orderBy('id', 'asc')
            ->paginate(14);    
        } else {
            $table = Historias_Clinicas_TecnicasModel::where('id_empresa', '=', \Auth::user()->id_empresa)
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
        
        Historias_Clinicas_TecnicasModel::destroy($request->id);
    }

    public function select(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $select = Historias_Clinicas_TecnicasModel::select('id', 'descripcion', 'tipo_archivo')
            ->where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('activo', '=', '1')
            ->whereraw("id_historia_clinica_tecnica_etapa=(case when ".$request->tipo_sistema."<>3 then id_historia_clinica_tecnica_etapa else ".$request->id_etapa." end)")
            ->orderBy('id', 'asc')
            ->get();    

        return [ 'select' => $select ];
    }

    public function get(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $tecnica = Historias_Clinicas_TecnicasModel::where('id_empresa', '=', \Auth::user()->id_empresa)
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
            $table = new Historias_Clinicas_TecnicasModel;
            $table->id_empresa = \Auth::user()->id_empresa;

        } else {
            // Update
            $table = Historias_Clinicas_TecnicasModel::findOrFail($request->id);  
        }
        $table->descripcion = $request->descripcion;
        $table->path = $this->if_null($request->path);
        $table->tipo_archivo = $request->tipo_archivo;
        $table->id_historia_clinica_tecnica_etapa = $request->id_historia_clinica_tecnica_etapa;
        $table->activo = $request->activo;
        
        $table->save();
    }

    private function if_null($valor) {
    	$this->$valor = (is_null($valor) || empty($valor) || strlen($valor) < 1 ? '' : $valor);

    	return $this->$valor;
    }
}
