<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
    <link rel="icon" href="img/SGT_Icono.ico" type="image/x-icon">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie-edge">
	<title>Reporte de Stock Resumido</title>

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
		<h1 style="text-align: center;">LISTADO DE STOCK RESUMIDO</h1>
	</div>
   
    <header>
        <div id="fact">
            <h2>
                <b>Hasta Fecha: </b>{{ $hasta_fecha }}
                <hr>
            </h2> 
        </div>
    </header>
    <br>
	<div>
        @php ($id_rubro = 0)
        @php ($valor_general = 0)
        @foreach ($stock_resumido as $stock_encabezado)
            @if($id_rubro != $stock_encabezado->id_rubro)
                @php ($id_rubro = $stock_encabezado->id_rubro)
                <h3>
                    <strong>RUBRO:  </strong>{{ $stock_encabezado->rubro }}
                </h3>

                @php ($valor = 0)
                <table class="table table-sm">  
                    <thead style="background-color: rgb(47,60,84); color: rgb(255, 255, 255); text-align: center;">
                        <tr>
                            <th>Codigo</th>
                            <th>Descripción</th>
                            <th>Costo</th>
                            <th>Stock</th>
                            <th>Valor</th>
                        </tr>
                    </thead>
                    <tbody>
                    	@foreach ($stock_resumido as $stock_detalle)
                            @if($id_rubro == $stock_detalle->id_rubro)
                                @php ($valor = $valor + $stock_detalle->valor)

                                <tr>
                                    <td>{{ $stock_detalle->codigo }}</td>
                                    <td>{{ $stock_detalle->articulo }}</td>
                                    <td style="text-align: right">{{ $stock_detalle->costo }}</td>
                                    <td style="text-align: right">{{ $stock_detalle->stock }}</td>
                                    <td style="text-align: right">{{ $stock_detalle->valor }}</td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
                <span>
                    <b>Total Valor: </b>{{ $valor }} &nbsp; &nbsp; &nbsp;
                    @php ($valor_general = $valor_general + $valor)
                </span>
            @endif
            <br>
            <br>
        @endforeach
	</div>
    <footer>
        <span>
            <b>Total Valor General: </b>{{ $valor_general }} &nbsp; &nbsp; &nbsp;
            
        </span>
        <br>
        <span class="derecha">FECHA DE EMISION {{ now() }}</span>
    </footer>
</body>
</html>