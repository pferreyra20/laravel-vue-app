<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\Obra_SocialModel;

class Obra_SocialController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = Obra_SocialModel::join('condicion_iva_empresas',function($join){
                    $join->on('obra_social.id_condicion_iva_empresa','=','condicion_iva_empresas.id')
                         ->on('obra_social.id_empresa','=','condicion_iva_empresas.id_empresa');
                })
            ->join('condicion_iva','condicion_iva_empresas.id_condicion_iva','=','condicion_iva.id')
            ->select('obra_social.*', 'condicion_iva.descripcion as condicion_iva_descricion')
            ->where('obra_social.id_empresa', '=', \Auth::user()->id_empresa)
            ->orderBy('obra_social.descripcion', 'asc')
            ->paginate(14);    
        } else {
            $table = Obra_SocialModel::join('condicion_iva_empresas',function($join){
                    $join->on('obra_social.id_condicion_iva_empresa','=','condicion_iva_empresas.id')
                         ->on('obra_social.id_empresa','=','condicion_iva_empresas.id_empresa');
                })
            ->join('condicion_iva','condicion_iva_empresas.id_condicion_iva','=','condicion_iva.id')
            ->select('obra_social.*', 'condicion_iva.descripcion as condicion_iva_descricion')
            ->where('obra_social.id_empresa', '=', \Auth::user()->id_empresa)
            ->whereraw('(UPPER(obra_social.descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR UPPER(obra_social.cuit) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).'))')
            ->orderBy('obra_social.descripcion','asc')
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
        
        Obra_SocialModel::destroy($request->id);
    }

    public function select(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $select = Obra_SocialModel::select('id', 'descripcion', 'cuit', 'id_condicion_iva_empresa')
            ->where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('activo', '=', '1')
            ->orderBy('descripcion', 'asc')
            ->get();    

        return [ 'select' => $select ];
    }

    public function get(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $obra_social = Obra_SocialModel::where('id_empresa', '=', \Auth::user()->id_empresa)
            ->where('id', '=', $request->id)->get();    

        return [ 'obra_social' => $obra_social ];
    }

    private function save($accion, $request){
        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'descripcion'=>'required',
            'id_condicion_iva_empresa' => 'required|not_in:0',
            'cuit' => 'required|max:11'
        ];

        $messages = [
            'descripcion.required'=>'La descripcion de la Obra Social es obligatoria',
            'id_condicion_iva_empresa.not_in' => 'La condicion de IVA no puede ser CERO',
            'cuit.required' => 'El CUIT es obligatorio'
        ];
        $this->validate($request, $rules, $messages);
        if ($accion==1){
            // Insert
            $table = new Obra_SocialModel;
            $table->id_empresa = \Auth::user()->id_empresa;

        } else {
            // Update
            $table = Obra_SocialModel::findOrFail($request->id);  
        }
        $table->descripcion = $request->descripcion;
        $table->id_condicion_iva_empresa = $request->id_condicion_iva_empresa;
        $table->cuit = $request->cuit;
        $table->activo = $request->activo;
        
        $table->save();
    }
}
