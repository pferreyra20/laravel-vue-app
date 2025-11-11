<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Tarjetas_CreditosModel;

class Tarjetas_CreditosController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = Tarjetas_CreditosModel::join('condicion_iva_empresas',function($join){
                    $join->on('tarjetas_creditos.id_condicion_iva_empresa','=','condicion_iva_empresas.id')
                         ->on('tarjetas_creditos.id_empresa','=','condicion_iva_empresas.id_empresa');
                })
            ->join('condicion_iva','condicion_iva_empresas.id_condicion_iva','=','condicion_iva.id')
            ->select('tarjetas_creditos.*', 'condicion_iva.descripcion as condicion_iva_descricion')
            ->where('tarjetas_creditos.id_empresa', '=', \Auth::user()->id_empresa)
            ->orderBy('tarjetas_creditos.descripcion', 'asc')
            ->paginate(14);    
        } else {
            $table = Tarjetas_CreditosModel::join('condicion_iva_empresas',function($join){
                    $join->on('tarjetas_creditos.id_condicion_iva_empresa','=','condicion_iva_empresas.id')
                         ->on('tarjetas_creditos.id_empresa','=','condicion_iva_empresas.id_empresa');
                })
            ->join('condicion_iva','condicion_iva_empresas.id_condicion_iva','=','condicion_iva.id')
            ->select('tarjetas_creditos.*', 'condicion_iva.descripcion as condicion_iva_descricion')
            ->where('tarjetas_creditos.id_empresa', '=', \Auth::user()->id_empresa)
            ->whereraw('(UPPER(tarjetas_creditos.descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR UPPER(tarjetas_creditos.cuit) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).'))')
            ->orderBy('tarjetas_creditos.descripcion','asc')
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
        
        Tarjetas_CreditosModel::destroy($request->id);
    }

    public function select(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $select = Tarjetas_CreditosModel::select('id', 'descripcion')
            ->where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('activo', '=', '1')
            ->orderBy('descripcion', 'asc')
            ->get();    

        return [ 'select' => $select ];
    }
    
    public function get(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $tarjetas_creditos = Tarjetas_CreditosModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('id', '=', $request->id)
            ->get();    

        return [ 'tarjetas_creditos' => $tarjetas_creditos ];
    }

    private function save($accion, $request){
        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'descripcion'=>'required',
            'id_condicion_iva_empresa' => 'required|not_in:0',
            'cuit' => 'required|max:11'
        ];

        $messages = [
            'descripcion.required'=>'La descripcion de la Tarjeta es obligatoria',
            'id_condicion_iva_empresa.not_in' => 'La condicion de IVA no puede ser CERO',
            'cuit.required' => 'El CUIT es obligatorio'
        ];
        $this->validate($request, $rules, $messages);
        if ($accion==1){
            // Insert
            $table = new Tarjetas_CreditosModel;
            $table->id_empresa = \Auth::user()->id_empresa;
        } else {
            // Update
            $table = Tarjetas_CreditosModel::findOrFail($request->id);  
        }
        $table->descripcion = $request->descripcion;
        $table->id_condicion_iva_empresa = $request->id_condicion_iva_empresa;
        $table->cuit = $request->cuit;
        $table->activo = $request->activo;
        
        $table->save();
    }
}
