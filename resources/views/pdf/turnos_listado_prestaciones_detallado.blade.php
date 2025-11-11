<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
    <link rel="icon" href="img/SGT_Icono.ico" type="image/x-icon">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie-edge">
	<title>Listado de prestaciones</title>

	<style>
		body {
            margin: 0;
            font-size: 0.600rem;  
        }

        .table {
            display: table;
            width: 100%;
            max-width: 100%;
            margin-bottom: 1rem;
        }

        tbody {
            display: table-row-group;
            vertical-align: middle;
            border-color: inherit;
        }
        
	</style>
</head>
<body>
	<div>
		<h1 style="text-align: center;">LISTADO DE PRESTACIONES DETALLADO</h1>
	</div>
   
    <header>
        <div id="fact">
            <h2>
                <b>Desde Fecha: </b>{{ $desde_fecha }}
                <br>
                <b>Hasta Fecha: </b>{{ $hasta_fecha }}
                <br>
                @foreach ($listado_detallado as $lpr)
                    <b>Obra Social : </b>{{ $lpr->obra_social}}

                    @break
                @endforeach
            </h2> 
        </div>
    </header>
    <hr>
	<div>
        @php ($id_prestacion = 0)
        @foreach ($listado_detallado as $lpr)
            @if($id_prestacion != $lpr->id_prestacion)
                @php ($id_prestacion = $lpr->id_prestacion)
                <h3>
                    <strong>CODIGO PRESTACIÓN:  </strong>{{ $lpr->codigo_prestacion }}
                    <br>
                    <strong>DESCRIPCIÓN:  </strong>{{ $lpr->prestacion }}
                </h3>
                @php ($cantidad = 0)
                @if ($datos_monetarios == 1)
                    @php ($coseguro = 0)
                    @php ($arancel = 0)
                @endif
		        <table class="table table-sm">  
                    <thead style="background-color: rgb(47,60,84); color: rgb(255, 255, 255); text-align: center;">
                        <tr>
                            <th>Especialidad</th>
                            <th>Medico</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Paciente</th>
                            <th>Cantidad</th>
                            @if ($datos_monetarios == 1)
                                <th>Arancel</th>
                                <th>Coseguro</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                    	@foreach ($listado_detallado as $lpr_detalle)
                            @if($id_prestacion == $lpr_detalle->id_prestacion)
                                @php ($cantidad = $cantidad + $lpr_detalle->cantidad)
                                @if ($datos_monetarios == 1)
                                    @php ($coseguro = $coseguro + $lpr_detalle->coseguro)
                                    @php ($arancel = $arancel + $lpr_detalle->arancel)
                                @endif
                                <tr>
                                    <td>{{ $lpr_detalle->especialidad }}</td>
                                    <td>{{ $lpr_detalle->medico }}</td>
                                    <td style="text-align: center">{{ $lpr_detalle->fecha }}</td>
                                    <td style="text-align: center">{{ $lpr_detalle->hora }}</td>
                                    <td>{{ $lpr_detalle->paciente }}</td>
                                    <td style="text-align: center">{{ $lpr_detalle->cantidad }}</td>
                                    @if ($datos_monetarios == 1)
                                        <td style="text-align: right">{{ $lpr_detalle->arancel }}</td>
                                        <td style="text-align: right">{{ $lpr_detalle->coseguro }}</td>
                                    @endif
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
                <span>
                    <b>Cantidad Total: </b>{{ $cantidad }} &nbsp; &nbsp; &nbsp;
                    @if ($datos_monetarios == 1)
                        <b>Total Arancel: </b>{{ $arancel }} &nbsp; &nbsp; &nbsp;
                        <b>Total Coseguro: </b>{{ $coseguro }}
                    @endif
                </span>
                <br>
                <br>
                <hr>
                <br>
                <br>
            @endif
        @endforeach
	</div>
    <footer>
        <span class="derecha">FECHA DE EMISION {{ now() }}</span>
    </footer>
</body>
</html>