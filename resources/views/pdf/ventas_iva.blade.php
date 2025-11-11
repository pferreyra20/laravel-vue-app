<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
    <link rel="icon" href="img/SGT_Icono.ico" type="image/x-icon">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie-edge">
	<title>Listado de turnos</title>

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
		<h1 style="text-align: center;">LIBRO IVA VENTAS</h1>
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
        @php ($gravado_total = 0)
        @php ($iva_total = 0)
        @php ($exento_total = 0)
        @php ($total_total = 0)
        
        <div id="fact">
            <b>Razon Social: </b><?php echo $ventas[0]->razon_social; ?>
            <br>
            <b>CUIT: </b><?php echo $ventas[0]->cuit_empresa; ?>
        </div>
        <br>
		<table class="table table-bordered table-striped table-sm">
            <thead style="background-color: rgb(47,60,84); color: rgb(255, 255, 255); text-align: center;">
                <tr>
                    <th>Fecha</th>
                    <th>Comprobante</th>
                    <th>CAE</th>
                    <th>Razón social</th>
                    <th>CUIT / DNI</th>
                    <th>Gravado</th>
                    <th>IVA</th>
                    <th>Exento</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
            	@foreach ($ventas as $v)

                    @php ($gravado_total = $gravado_total + $v->gravado)
                    @php ($iva_total = $iva_total + $v->iva)
                    @php ($exento_total = $exento_total + $v->exento)
                    @php ($total_total = $total_total + $v->total)

                    <tr>
                        <td>{{ $v->fecha }}</td>
                        <td>{{ $v->comprobante }}</td>
                        <td>{{ $v->fe_cae }}</td>
                        <td>{{ $v->nombre }}</td>
                        <td>{{ $v->cuit }}</td>
                        <td style="text-align: right">{{ $v->gravado }}</td>
                        <td style="text-align: right">{{ $v->iva }}</td>
                        <td style="text-align: right">{{ $v->exento }}</td>
                        <td style="text-align: right">{{ $v->total }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p style="font-size: 15px"><strong>Total Gravado: $   </strong> {{ $gravado_total }}</p>
        <p style="font-size: 15px"><strong>Total IVA: $   </strong> {{ $iva_total }}</p>
        <p style="font-size: 15px"><strong>Total Exento: $   </strong> {{ $exento_total }}</p>
        <p style="font-size: 15px"><strong>Total: $   </strong> {{ $total_total }}</p>
	</div>
    <footer>
        <span class="derecha">FECHA DE EMISION {{ now() }}</span>
    </footer>
</body>
</html>