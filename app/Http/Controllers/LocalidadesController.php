<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\LocalidadesModel;
use Illuminate\Support\Facades\DB;

class LocalidadesController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = LocalidadesModel::join('partidos','localidades.id_partido','=','partidos.id')
            ->join('provincias','partidos.id_provincia','=','provincias.id')
            ->select('localidades.id', 'localidades.id_partido', 'localidades.descripcion', 'localidades.codigo_postal', 'partidos.descripcion as partido_descripcion', 'partidos.id_provincia', 'provincias.descripcion as provincia_descripcion')
            ->orderBy('localidades.descripcion', 'asc', 'partidos.descripcion', 'asc', 'provincias.descripcion', 'asc')
            ->paginate(14);    
        } else {
            $table = LocalidadesModel::join('partidos','localidades.id_partido','=','partidos.id')
            ->join('provincias','partidos.id_provincia','=','provincias.id')
            ->select('localidades.id', 'localidades.id_partido', 'localidades.descripcion', 'localidades.codigo_postal', 'partidos.descripcion as partido_descripcion', 'partidos.id_provincia', 'provincias.descripcion as provincia_descripcion')
            ->whereraw('UPPER(localidades.descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).')')
            ->orwhereraw('UPPER(partidos.descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).')')
            ->orwhereraw('UPPER(provincias.descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).')')
            ->orderBy('localidades.descripcion', 'asc', 'partidos.descripcion', 'asc', 'provincias.descripcion', 'asc')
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
        
        LocalidadesModel::destroy($request->id);
    }

    private function save($accion, $request){
        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'id_partido' => 'required|not_in:0',
            'descripcion'=>'required|max:200',
            'codigo_postal'=>'required|max:10'
        ];

        $messages = [
            'id_partido.not_in' => 'Debe elegir el partido de la localidad',
            'descripcion.required'=>'La Descripcion de la localidad es obligatoria',
            'codigo_postal.required' => 'El codigo postal es obligatorio'
        ];
        $this->validate($request, $rules, $messages);

        if ($accion==1){
            // Insert
            $table = new LocalidadesModel;
        } else {
            // Update
            $table = LocalidadesModel::findOrFail($request->id);  
        }
        $table->id_partido   = $request->id_partido;
        $table->descripcion   = $request->descripcion;
        $table->codigo_postal   = $request->codigo_postal;
        
        $table->save();
    }

    public function select(Request $request){
        if (!$request->ajax()) return redirect('/');

        $filtro = $request->filtro;
        $localidades =  $table = LocalidadesModel::join('partidos','localidades.id_partido','=','partidos.id')
            ->join('provincias','partidos.id_provincia','=','provincias.id')
            ->select(DB::raw("localidades.id, CONCAT(localidades.descripcion, ' (', partidos.descripcion, '), ', provincias.descripcion) as descripcion, localidades.descripcion as localidad, localidades.codigo_postal, partidos.descripcion as partido, provincias.descripcion as provincia"))
            ->where('id_pais', '=', $request->id_pais)
            ->whereraw('UPPER(localidades.descripcion) LIKE UPPER('.chr(39).'%'.$filtro.'%'.chr(39).')')
            ->orderBy('localidades.descripcion', 'asc')->get();

        return ['localidades' => $localidades];
    }

    public function get(Request $request){
        if (!$request->ajax()) return redirect('/');

        $localidad =  $table = LocalidadesModel::join('partidos','localidades.id_partido','=','partidos.id')
            ->join('provincias','partidos.id_provincia','=','provincias.id')
            ->select(DB::raw("localidades.id, CONCAT(localidades.descripcion, ' (', partidos.descripcion, '), ', provincias.descripcion) as descripcion"))
            ->where('localidades.id', '=', $request->id_localidad)
            ->get();

        return ['localidad' => $localidad];
    }
}
