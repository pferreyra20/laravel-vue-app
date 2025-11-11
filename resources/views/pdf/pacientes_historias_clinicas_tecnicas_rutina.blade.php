<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
    <link rel="icon" href="img/SGT_Icono.ico" type="image/x-icon">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie-edge">
	<title>Rutina</title>

	<style>
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 0.600rem;
            font-weight: normal;
            line-height: 1.5;
            color: #151b1e;           
        }
        .table {
            display: table;
            width: 100%;
            max-width: 100%;
            margin-bottom: 1rem;
            background-color: transparent;
            border-collapse: collapse;
        }
        .table-bordered {
            border: 1px solid #c2cfd6;
        }
        thead {
            display: table-header-group;
            vertical-align: middle;
            border-color: inherit;
        }
        tr {
            display: table-row;
            vertical-align: inherit;
            border-color: inherit;
        }
        .table th, .table td {
            padding: 0.75rem;
            vertical-align: top;
            border-top: 1px solid #c2cfd6;
        }
        .table thead th {
            vertical-align: bottom;
            border-bottom: 2px solid #c2cfd6;
        }
        .table-bordered thead th, .table-bordered thead td {
            border-bottom-width: 2px;
        }
        .table-bordered th, .table-bordered td {
            border: 1px solid #c2cfd6;
        }
        th, td {
            display: table-cell;
            vertical-align: inherit;
        }
        th {
            font-weight: bold;
            text-align: -internal-center;
            text-align: left;
        }
        tbody {
            display: table-row-group;
            vertical-align: middle;
            border-color: inherit;
        }
        tr {
            display: table-row;
            vertical-align: inherit;
            border-color: inherit;
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, 0.05);
        }
        .izquierda{
            float:left;
        }
        .derecha{
            float:right;
        }
    </style>
</head>
<body>
	<div>
		<h1 style="text-align: center;">RUTINA</h1>
	</div>
    <hr>
    <header>
        <div id="fact">
            <p>
                <b>Paciente: </b> {{ $rutina[0]->paciente }}
                <br>
                <b>Descripción: </b> {{ $rutina[0]->descripcion_historias_clinicas }}
                <br>
                <b>Fecha: </b>{{ $rutina[0]->fecha }}
            </p> 
        </div>
    </header>
    <hr>
	<div>
        <div style="display:none;">
            {{ $dia = 0 }}
            {{ $etapa = 0 }}
        </div>
        <br>
		<table class="table table-bordered table-sm">
            <thead style="background-color: rgb(47,60,84); color: rgb(255, 255, 255); text-align: center;">
                <tr>
                    <th>Dia</th>
                    <th>Etapa</th>
                    <th>Ejercicio</th>
                    <th>Nota</th>
                </tr>
            </thead>
            <tbody>
            	@foreach ($rutina as $rut)
                    <tr>
                        @if (($dia != $rut->dia))
                            {{ $dia = $rut->dia }}
                            {{ $etapa = 0 }}
                            <td><b>{{ $rut->dia_descripcion }}</b></td>
                        @else
                            <td></td>
                        @endif

                        @if (($etapa != $rut->etapa_orden))
                            {{ $etapa = $rut->etapa_orden }}
                            <td><b>{{ $rut->etapa_descripcion }}</b></td>
                        @else
                            <td></td>
                        @endif

                        <td>{{ $rut->rutina }}</td>
                        <td>{{ $rut->nota_rutina }}</td>
                    </tr>
                @endforeach
            </tbody>
            <br>
        </table>
        <br>
        <b>Observacion General: </b> {{ $rutina[0]->observacion_historia_clinica }}
	</div>
    <footer>
        <span class="derecha">FECHA DE EMISION {{ now() }}</span>
    </footer>
</body>
</html>