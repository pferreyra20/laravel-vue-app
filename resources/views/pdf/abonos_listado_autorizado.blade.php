<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
    <link rel="icon" href="img/SGT_Icono.ico" type="image/x-icon">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie-edge">
	<title>Reporte de Autorizaciones O. S. (Abonos)</title>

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
        @if($tipo_listado==1)
		    <h1 style="text-align: center;">LISTADO DE ABONOS CON ORDENES MEDICAS AUTORIZADAS</h1>
        @else
            @if($tipo_listado==2)
                <h1 style="text-align: center;">LISTADO DE ABONOS CON ORDENES MEDICAS PENDIENTES DE AUTORIZAR</h1>
            @else
            <h1 style="text-align: center;">LISTADO DE ABONOS/AUTORIZACIONES</h1>
            @endif
        @endif
	</div>
   
    <header>
        <div id="fact">
            <p>
                <b>Fecha - Desde: </b>{{ $desde_fecha }}
                <br>
                <b>Fecha - Hasta: </b>{{ $hasta_fecha }} 
            </p> 
        </div>
    </header>
    <hr>
	<div>
        <br>
		<table class="table table-bordered table-striped table-sm">
            <thead style="background-color: rgb(47,60,84); color: rgb(255, 255, 255); text-align: center;">
                <tr>
                    <th>Fecha</th>
                    <th>Numero</th>
                    <th>Paciente</th>
                    <th>DNI</th>
                    <th>Profesional</th>
                    <th>Especialidad</th>
                    <th>Obra Social</th>
                    <th>Prestación</th>
                    @if($tipo_listado==3) 
                        <th>Estado</th> 
                    @endif
                    @if($tipo_listado!=2)
                        <th>Fecha A.</th>
                        <th>Token A.</th>
                        <th>S. Autorizadas</th>
                    @endif
                </tr>
            </thead>
            <tbody>
            	@foreach ($abonos as $a)
                    <tr>
                        <td>{{ $a->fecha }}</td>
                        <td>{{ $a->numero }}</td>
                        <td>{{ $a->apellido_nombre }}</td>
                        <td>{{ $a->dni }}</td>
                        <td>{{ $a->medico }}</td>
                        <td>{{ $a->especialidad }}</td>
                        <td>{{ $a->obra_social }}</td>
                        <td>{{ $a->prestacion }}</td>
                        @if($tipo_listado==3) 
                            <td>{{ $a->autorizado_descripcion }}</td> 
                        @endif
                        @if($tipo_listado!=2)
                            @if($a->autorizado == 1)
                                <td>{{ $a->autorizado_fecha }}</td>
                                <td>{{ $a->autorizado_token }}</td>
                                <td>{{ $a->autorizado_sesiones }}</td>
                            @else
                                <td></td>
                                <td></td>
                                <td></td>
                            @endif
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
	</div>
    <footer>
        <span class="derecha">FECHA DE EMISION {{ now() }}</span>
    </footer>
</body>
</html>