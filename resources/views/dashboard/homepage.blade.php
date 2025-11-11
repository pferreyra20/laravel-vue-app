@extends('dashboard.base')
@section('content')
     @if(Auth::check()) 
        <template v-if="menu==0">
            <escritorio :ruta="ruta"></escritorio>
        </template>
    
        <template v-if="menu==1">
            <pacientes :ruta="ruta" :general_tipo_sistema="general_tipo_sistema"></pacientes>
        </template>
    
        <template v-if="menu==2">
            <pacientes_abonos :ruta="ruta"></pacientes_abonos>
        </template>

        <template v-if="menu==3">
            <pacientes_abonos_listado :ruta="ruta"></pacientes_abonos_listado>
        </template>
    @endif 
@endsection
