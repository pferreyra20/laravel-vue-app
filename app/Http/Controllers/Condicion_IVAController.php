<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Condicion_IVA_EmpresasModel;
use sgt\Models\Condicion_IVAModel;

class Condicion_IVAController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = Condicion_IVA_EmpresasModel::join('condicion_iva','condicion_iva_empresas.id_condicion_iva','=','condicion_iva.id')
                ->select('condicion_iva_empresas.*', 'condicion_iva.descripcion as descripcion')
                ->where('condicion_iva_empresas.id_empresa', '=', \Auth::user()->id_empresa)
                ->orderBy('condicion_iva_empresas.id', 'desc')
                ->paginate(14);    
        } else {
        	$table = Condicion_IVA_EmpresasModel::join('condicion_iva','condicion_iva_empresas.id_condicion_iva','=','condicion_iva.id')
                ->select('condicion_iva_empresas.*', 'condicion_iva.descripcion as descripcion')
                ->where('condicion_iva_empresas.id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw('UPPER(condicion_iva.descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).')')
                ->orderBy('condicion_iva_empresas.id', 'desc')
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
        Condicion_IVA_EmpresasModel::destroy($request->id);
    }

    private function save($accion, $request){
        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'id_condicion_iva'=>'required|not_in:0',
            'letra'=>'required|max:1'
        ];

        $messages = [
            'id_condicion_iva.required' => 'La condicion de IVA  obligatorio',
            'letra.required'=>'La Letra es obligatoria'
        ];
        $this->validate($request, $rules, $messages);

        if ($accion==1){
            // Insert
            $table = new Condicion_IVA_EmpresasModel;
            $table->id_empresa = \Auth::user()->id_empresa;
        } else {
            // Update
            $table = Condicion_IVA_EmpresasModel::findOrFail($request->id);  
        }
        $table->id_condicion_iva = $request->id_condicion_iva;
        $table->letra = $request->letra;
        
        $table->save();
    }

    public function select(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $select = Condicion_IVA_EmpresasModel::join('condicion_iva','condicion_iva_empresas.id_condicion_iva','=','condicion_iva.id')
            ->select('condicion_iva_empresas.id', 'condicion_iva.descripcion')
            ->where('condicion_iva_empresas.id_empresa', '=', \Auth::user()->id_empresa)
			->orderBy('descripcion', 'asc')
            ->get();    

        return [ 'select' => $select ];
    }

    public function select_general(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $select = Condicion_IVAModel::orderBy('descripcion', 'asc')->get();    

        return [ 'select' => $select ];
    }
}
