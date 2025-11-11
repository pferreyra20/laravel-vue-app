<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
    <link rel="icon" href="img/SGT_Icono.ico" type="image/x-icon">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie-edge">
	<title>Reporte de Stock Detallado</title>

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
		<h1 style="text-align: center;">LISTADO DE STOCK DETALLADO</h1>
	</div>
   
    <header>
        <div id="fact">
            <h2>
                <b>Desde Fecha: </b>{{ $desde_fecha }}
                <br>
                <b>Hasta Fecha: </b>{{ $hasta_fecha }}
                <hr>
            </h2> 
        </div>
    </header>
    <br>
	<div>
        <!-- FOR DE RUBRO -->
        @php ($id_rubro = 0)
        @foreach ($stock_detallado as $stock_rubro)
            @if($id_rubro != $stock_rubro->id_rubro)
                @php ($id_rubro = $stock_rubro->id_rubro)
                <h1 style="text-align: center;">
                    <strong>RUBRO:  </strong>{{ $stock_rubro->rubro }}
                </h1>

                <!-- FOR DE ARTICULO -->
                @php ($id_articulo = 0)
                @foreach ($stock_detallado as $stock_articulo)
                    @if($id_rubro == $stock_articulo->id_rubro && $id_articulo != $stock_articulo->id_articulo)       
                        @php ($id_articulo = $stock_articulo->id_articulo)
                        <h2>
                            <strong>Cod. Articulo:  </strong>{{ $stock_articulo->codigo }}
                            <br>
                            <strong>Descripción:  </strong>{{ $stock_articulo->articulo }}
                        </h2>

                        @php ($stock = 0)
                        <table class="table table-sm">  
                            <thead style="background-color: rgb(47,60,84); color: rgb(255, 255, 255); text-align: center;">
                                <tr>
                                    <th>Fecha</th>
                                    <th>Comprobante</th>
                                    <th>Paciente</th>
                                    <th>Observación</th>
                                    <th>Ingreso</th>
                                    <th>Egreso</th>
                                    <th>Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- FOR DE DETALLE DEL ARTICULO -->
                                @foreach ($stock_detallado as $stock_detalle)
                                    @if($id_articulo == $stock_detalle->id_articulo)
                                        @php ($stock = $stock + $stock_detalle->cantidad)

                                        <tr>
                                            <td>{{ $stock_detalle->fecha }}</td>
                                            <td>{{ $stock_detalle->comprobante }}</td>
                                            <td>{{ $stock_detalle->paciente }}</td>
                                            <td>{{ $stock_detalle->observacion }}</td>
                                            @if($stock_detalle->cantidad >= 0)
                                                <td style="text-align: right">{{ $stock_detalle->cantidad }}</td>
                                            @else
                                                <td></td>
                                            @endif
                                            @if($stock_detalle->cantidad < 0)
                                                <td style="text-align: right">{{ $stock_detalle->cantidad }}</td>
                                            @else
                                                <td></td>
                                            @endif
                                            <td style="text-align: right">{{ $stock }}</td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                        <b>Total Stock: </b>{{ $stock }}
                        <hr>
                        <br>
                    @endif
                @endforeach
            @endif
            <br>
            <br>
        @endforeach
	</div>
    <footer>
        <span class="derecha">FECHA DE EMISION {{ now() }}</span>
    </footer>
</body>
</html>