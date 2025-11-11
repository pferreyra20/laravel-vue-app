<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
    <link rel="icon" href="img/SGT_Icono.ico" type="image/x-icon">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie-edge">
	<title>Reporte de Saldos</title>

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
        @if (($origen) == 1)
		    <h1 style="text-align: center;">LISTADO DE SALDOS DE PACIENTES</h1>
        @endif

        @if (($origen) == 2)
		    <h1 style="text-align: center;">LISTADO DE SALDOS DE PROFESIONAL</h1>
        @endif

        @if (($origen) == 3)
		    <h1 style="text-align: center;">LISTADO DE SALDOS DE OBRA SOCIAL</h1>
        @endif
	</div>
   
    <header>
        <div id="fact">
            <p>
                <b>Hasta Fecha: </b>{{ $hasta_fecha }}
            </p> 
        </div>
    </header>
    <br>
	<div>
		<table class="table table-bordered table-striped table-sm">
            <thead style="background-color: rgb(47,60,84); color: rgb(255, 255, 255); text-align: center;">
                <tr>
                    <th>
                        @if (($origen) == 1)
                            DNI
                        @endif

                        @if (($origen) == 2)
                            Matricula
                        @endif

                        @if (($origen) == 3)
                            CUIT
                        @endif
                    </th>
                    <th>
                        @if (($origen) != 3)
                            Apellido
                        @else
                            Descripción
                        @endif
                    </th>
                    @if (($origen) != 3)
                        <th>Nombre</th>
                    @endif
                    <th>Saldo</th>
                </tr>
            </thead>
            <tbody>
            	@foreach ($cuenta_corriente_saldos as $cc)
                <tr>
                    <td>{{ $cc->numero }}</td>
                    <td>{{ $cc->apellido }}</td>
                    @if (($origen) != 3)
                        <td>{{ $cc->nombre }}</td>
                    @endif
                    <td>{{ $cc->saldo}}</td>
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