<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Tasas_IVAModel;
use Illuminate\Support\Facades\DB;

class Tasas_IVAController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = Tasas_IVAModel::where('id_empresa', '=', \Auth::user()->id_empresa)
                ->orderBy('id', 'desc')
                ->paginate(15);    
        } else {
            $table = Tasas_IVAModel::where('id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw('UPPER(descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).')')
                ->orderBy('descripcion', 'asc')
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
        Tasas_IVAModel::destroy($request->id);
    }

    public function select(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $select = Tasas_IVAModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('activo', '=', '1')
            ->select('id', 'descripcion', 'tasa')
            ->orderBy('descripcion', 'asc')
            ->get();    

        return [ 'select' => $select ];
    }

    private function save($accion, $request){
        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'descripcion'=>'required'
        ];

        $messages = [
            'descripcion.required'=>'La descripcion es obligatoria'
        ];
        $this->validate($request, $rules, $messages);

        if ($accion==1){
            // Insert
            $table = new Tasas_IVAModel;
            $table->id_empresa = \Auth::user()->id_empresa;
        } else {
            // Update
            $table = Tasas_IVAModel::findOrFail($request->id);  
        }

        $table->id_user = \Auth::user()->id;
        $table->descripcion = $request->descripcion;
		$table->tasa = $request->tasa;
        $table->activo = $request->activo;
        
        $table->save();
    }

    private function if_null($valor) {
    	$this->$valor = (is_null($valor) || empty($valor) || strlen($valor) < 1 ? '' : $valor);

    	return $this->$valor;
    }
}
