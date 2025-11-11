<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
    <link rel="icon" href="img/SGT_Icono.ico" type="image/x-icon">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie-edge">
	<title>Reporte de Caja</title>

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

        .derecha{
            float:right;
        }
        
    </style>
</head>
<body>
	<div>
		<h1 style="text-align: center;">LISTADO DE MOVIMIENTOS DE CAJA</h1>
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
    <br>
	<div>
        <h3 style="text-align: center;">INGRESOS</h3>
		<table class="table table-bordered table-striped table-sm">
            <thead style="background-color: rgb(47,60,84); color: rgb(255, 255, 255); text-align: center;">
                <tr>
                    <th>Fecha</th>
                    <th>Movimiento</th>
                    <th>Comprobante</th>
                    <th>Paciente</th>
                    <th>Medico</th>
                    <th>O. S.</th>
                    <th>Total</th>
                    <th>Efectivo</th>
                    <th>Bancos</th>
                    <th>Cheques</th>
                    <th>Tarjetas</th>
                    <th>Otros</th>
                    <th>Observacion</th>
                </tr>
            </thead>
            <tbody>
            	@foreach ($caja_listado_ingresos as $cli)
                <tr>
                    <td>{{ $cli->fecha }}</td>
                    <td>{{ $cli->descripcion_tipo_comprobante }}</td>
                    <td>{{ $cli->comprobante }}</td>
                    <td>{{ $cli->paciente }}</td>
                    <td>{{ $cli->medico }}</td>
                    <td>{{ $cli->obra_social }}</td>
                    <td style="text-align: right;"><strong>{{ $cli->total }}</strong></td>
                    @if($cli->efectivo!=0) 
                        <td style="color: #36A2EB; text-align: right;">{{ $cli->efectivo }}</td>
                    @else
                        <td></td>
                    @endif
                    @if($cli->bancos!=0) 
                        <td style="color: #FF6384; text-align: right;">{{ $cli->bancos }}</td>
                    @else
                        <td></td>
                    @endif
                    @if($cli->cheques!=0) 
                        <td style="color: #FFCE56; text-align: right;">{{ $cli->cheques }}</td>
                    @else
                        <td></td>
                    @endif
                    @if($cli->tarjetas!=0) 
                        <td style="color: #4BC0C0; text-align: right;">{{ $cli->tarjetas }}</td>
                    @else
                        <td></td>
                    @endif
                    @if($cli->otros!=0) 
                        <td style="color: #9085F3; text-align: right;">{{ $cli->otros }}</td>
                    @else
                        <td></td>
                    @endif
                    <td>{{ $cli->observacion }}</td>
                </tr>
                    
                @endforeach
            </tbody>
        </table>
	</div>
    <div class="izquierda">
        @foreach ($caja_listado_ingresos as $cli)
            <p><strong>Total Ingresos:  {{ $cli->ingresos }} </strong></p>
            <p>
                <strong style="color: #36A2EB;">Total Efectivo:  {{ $cli->ingresos_efectivo }} </strong>
                <strong>&nbsp; - &nbsp;</strong>
                <strong style="color: #FF6384;">Total Tarjetas:  {{ $cli->ingresos_tarjetas }} </strong>
                <strong>&nbsp; - &nbsp;</strong>
                <strong style="color: #FFCE56;">Total Bancos:  {{ $cli->ingresos_bancos }} </strong>
                <strong>&nbsp; - &nbsp;</strong>
                <strong style="color: #4BC0C0;">Total Cheques:  {{ $cli->ingresos_cheques }} </strong>
                <strong>&nbsp; - &nbsp;</strong>
                <strong style="color: #9085F3;">Total otros:  {{ $cli->ingresos_otros }} </strong>
            </p>
            @break
        @endforeach
    </div>
    <br><br><br><br><br>
    <div>
        <h3 style="text-align: center;">EGRESOS</h3>
		<table class="table table-bordered table-striped table-sm">
            <thead style="background-color: rgb(47,60,84); color: rgb(255, 255, 255); text-align: center;">
                <tr>
                    <th>Fecha</th>
                    <th>Movimiento</th>
                    <th>Comprobante</th>
                    <th>Paciente</th>
                    <th>Medico</th>
                    <th>O. S.</th>
                    <th>Total</th>
                    <th>Efectivo</th>
                    <th>Bancos</th>
                    <th>Cheques</th>
                    <th>Tarjetas</th>
                    <th>Otros</th>
                    <th>Observacion</th>
                </tr>
            </thead>
            <tbody>
            	@foreach ($caja_listado_egresos as $cli)
                <tr>
                    <td>{{ $cli->fecha }}</td>
                    <td>{{ $cli->descripcion_tipo_comprobante }}</td>
                    <td>{{ $cli->comprobante }}</td>
                    <td>{{ $cli->paciente }}</td>
                    <td>{{ $cli->medico }}</td>
                    <td>{{ $cli->obra_social }}</td>
                    <td style="text-align: right;"><strong>{{ $cli->total }}</strong></td>
                    @if($cli->efectivo!=0) 
                        <td style="color: #36A2EB; text-align: right;">{{ $cli->efectivo }}</td>
                    @else
                        <td></td>
                    @endif
                    @if($cli->bancos!=0) 
                        <td style="color: #FF6384; text-align: right;">{{ $cli->bancos }}</td>
                    @else
                        <td></td>
                    @endif
                    @if($cli->cheques!=0) 
                        <td style="color: #FFCE56; text-align: right;">{{ $cli->cheques }}</td>
                    @else
                        <td></td>
                    @endif
                    @if($cli->tarjetas!=0) 
                        <td style="color: #4BC0C0; text-align: right;">{{ $cli->tarjetas }}</td>
                    @else
                        <td></td>
                    @endif
                    @if($cli->otros!=0) 
                        <td style="color: #9085F3; text-align: right;">{{ $cli->otros }}</td>
                    @else
                        <td></td>
                    @endif
                    <td>{{ $cli->observacion }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
	</div>
    <div class="izquierda">
        @foreach ($caja_listado_ingresos as $cli)
            <p><strong>Total Egresos: {{ $cli->egresos }} </strong></p>
            <p>
                <strong style="color: #36A2EB;">Total Efectivo:  {{ $cli->egresos_efectivo }} </strong>
                <strong>&nbsp; - &nbsp;</strong>
                <strong style="color: #FF6384;">Total Tarjetas:  {{ $cli->egresos_tarjetas }} </strong>
                <strong>&nbsp; - &nbsp;</strong>
                <strong style="color: #FFCE56;">Total Bancos:  {{ $cli->egresos_bancos }} </strong>
                <strong>&nbsp; - &nbsp;</strong>
                <strong style="color: #4BC0C0;">Total Cheques:  {{ $cli->egresos_cheques }} </strong>
                <strong>&nbsp; - &nbsp;</strong>
                <strong style="color: #9085F3;">Total otros:  {{ $cli->egresos_otros }} </strong>
            </p>
            @break
        @endforeach
    </div>
    <br><br><br><br><br>
    <hr>
    <div class="izquierda">
        @foreach ($caja_listado_ingresos as $cli)
            <p><strong>Total General:  {{ $cli->ingresos - $cli->egresos}} </strong></p>
            <p>
                <strong style="color: #36A2EB;">Total General Efectivo:  {{ $cli->ingresos_efectivo - $cli->egresos_efectivo}} </strong>
                <strong>&nbsp; - &nbsp;</strong>
                <strong style="color: #FF6384;">Total General Tarjetas:  {{ $cli->ingresos_tarjetas - $cli->egresos_tarjetas }} </strong>
                <strong>&nbsp; - &nbsp;</strong>
                <strong style="color: #FFCE56;">Total General Bancos:  {{ $cli->ingresos_bancos - $cli->egresos_bancos }} </strong>
                <strong>&nbsp; - &nbsp;</strong>
                <strong style="color: #4BC0C0;">Total General Cheques:  {{ $cli->ingresos_cheques - $cli->egresos_cheques }} </strong>
                <strong>&nbsp; - &nbsp;</strong>
                <strong style="color: #9085F3;">Total General otros:  {{ $cli->ingresos_otros - $cli->egresos_otros}} </strong>
            </p>
            @break
        @endforeach
    </div>
    <footer>
        <span class="derecha">FECHA DE EMISION {{ now() }}</span>
    </footer>
</body>
</html>