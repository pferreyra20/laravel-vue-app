<?php

namespace sgt\Http\Controllers;

use Illuminate\Http\Request;
use sgt\Models\BancosModel;

//use sgt\User;
//use sgt\Notifications\NotifyAdmin;

class BancosController extends Controller
{
    public function index(Request $request)
    {
        // Si la peticion es diferente de AJAX redirije todo al raiz
        if (!$request->ajax()) return redirect('/');

        $busqueda = $request->busqueda;

        if ($busqueda==''){
            $table = BancosModel::join('condicion_iva_empresas',function($join){
                    $join->on('bancos.id_condicion_iva_empresa','=','condicion_iva_empresas.id')
                         ->on('bancos.id_empresa','=','condicion_iva_empresas.id_empresa');
                })
                ->join('condicion_iva','condicion_iva_empresas.id_condicion_iva','=','condicion_iva.id')
                ->select('bancos.*', 'condicion_iva.descripcion as condicion_iva_descricion')
                ->where('bancos.id_empresa', '=', \Auth::user()->id_empresa)
                ->orderBy('bancos.id', 'asc')
                ->paginate(14);    
        } else {
        	$table = BancosModel::join('condicion_iva_empresas',function($join){
                    $join->on('bancos.id_condicion_iva_empresa','=','condicion_iva_empresas.id')
                         ->on('bancos.id_empresa','=','condicion_iva_empresas.id_empresa');
                })
                ->where('bancos.id_empresa', '=', \Auth::user()->id_empresa)
                ->whereraw('(UPPER(bancos.descripcion) LIKE UPPER('.chr(39).'%'.$busqueda.'%'.chr(39).') OR CAST(numero as varchar) LIKE '.chr(39).$busqueda.chr(39).')')
                ->orderBy('bancos.descripcion', 'asc')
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
        
        BancosModel::destroy($request->id);
    }

    private function save($accion, $request){
        // El nombre no es el de la base de datos sino del objeto en la vista
        $rules = [
            'descripcion'=>'required|max:40',
            'numero'=>'required|not_in:0',
            'cuit'=>'required|max:11'
        ];

        $messages = [
            'numero.required' => 'El numero es obligatorio',
            'descripcion.required'=>'La Descripcion es obligatoria',
            'cuit.required'=>'El CUIT es obligatorio',
        ];
        $this->validate($request, $rules, $messages);

        if ($accion==1){
            // Insert
            $table = new BancosModel;
            $table->id_empresa = \Auth::user()->id_empresa;
        } else {
            // Update
            $table = BancosModel::findOrFail($request->id);  
        }
        $table->numero = $request->numero;
        $table->descripcion = $request->descripcion;
        $table->id_condicion_iva_empresa = $request->id_condicion_iva_empresa;
        $table->cuit = $request->cuit;
        $table->activo = $request->activo;
        
        $table->save();

        /*if($accion==1) {
            $arrayNotificacion = [
                'notification' => 'Buenas días, nos comunicamos de PRONET SI para informar que se hizo una actualización de sistema, por lo que recomendamos actualizar el portal con las teclas CTRL + F5.
                Los cambios realizados son:
                •	Calendario se agregó la opción de limitar la agenda hasta una fecha determinada, esto va permitir abrir la agenda de un profesional hasta una fecha configurada y evitar dar turnos a una fecha equivocada. Por defecto la fecha limite va ser 31/12/2999, de esta forma el funcionamiento va ser exactamente igual hasta como venían trabajando. 
                •	Se agregó la opción de inasistencia a la hora de confirmar un turno. Esta opción va permitir descontar abonos con la opción de inasistencia y quedar registrado como tal. Para los turnos normales, la inasistencia va finalizar el turno pero NO va afectar caja.
                •	Se agregó la opción de personalizar el límite de atenciones por día (Por profesional/Especialidad) en PRESTACIONES. Esto va permitir restringir el uso de alguna prestación en un solo día.',
                'from_to' => 'PRONET SI',
                'subject' => 'Importante actualizacion de sistema'
            ]; 
        } else {
            $arrayNotificacion = [
                'notification' => 'Buenas días, nos comunicamos de PRONET SI para informar que se hizo una actualización de sistema, por lo que recomendamos actualizar el portal con las teclas CTRL + F5.
                Los cambios realizados son:
                •	Calendario se agregó la opción de limitar la agenda hasta una fecha determinada, esto va permitir abrir la agenda de un profesional hasta una fecha configurada y evitar dar turnos a una fecha equivocada. Por defecto la fecha limite va ser 31/12/2999, de esta forma el funcionamiento va ser exactamente igual hasta como venían trabajando. 
                •	Se agregó la opción de inasistencia a la hora de confirmar un turno. Esta opción va permitir descontar abonos con la opción de inasistencia y quedar registrado como tal. Para los turnos normales, la inasistencia va finalizar el turno pero NO va afectar caja.
                •	Se agregó la opción de personalizar el límite de atenciones por día (Por profesional/Especialidad) en PRESTACIONES. Esto va permitir restringir el uso de alguna prestación en un solo día.',
                'from_to' => 'PRONET SI',
                'subject' => 'Actualizacion de sistema'
            ]; 
        }

        User::findOrFail(\Auth::user()->id)->notify(new NotifyAdmin($arrayNotificacion));*/
    }

    public function select(Request $request){
        if (!$request->ajax()) return redirect('/');

        $filtro = $request->filtro;;
        $bancos = BancosModel::selectraw("bancos.id, bancos.numero, bancos.descripcion, CONCAT(descripcion, ' (', numero, ')')  as banco")
            ->where('id_empresa', '=', \Auth::user()->id_empresa)
            ->whereraw('activo=1 AND (UPPER(descripcion) LIKE UPPER('.chr(39).'%'.$filtro.'%'.chr(39).') OR CAST(numero as varchar) LIKE '.chr(39).$filtro.chr(39).')')
            ->orderBy('descripcion', 'asc', 'numero', 'asc')->get();

        return ['bancos' => $bancos];
    }

    private function if_null($valor) {
        $this->$valor = (is_null($valor) || empty($valor) || strlen($valor) < 1 ? '' : $valor);

        return $this->$valor;
    }
}
