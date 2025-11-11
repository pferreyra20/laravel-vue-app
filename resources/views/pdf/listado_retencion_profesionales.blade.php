<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
    <link rel="icon" href="img/SGT_Icono.ico" type="image/x-icon">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie-edge">
	<title>Listado de Retencion por Profesional</title>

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
		<h1 style="text-align: center;">LISTADO DE RETENCION POR PROFESIONAL</h1>
	</div>
   
    <header>
        <div id="fact">
            <p>
                <b>Desde Fecha: </b>{{ $desde_fecha }} &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                <b>Hasta Fecha: </b>{{ $hasta_fecha }}
                <br>
                @foreach ($consulta as $cons)
                    <b>Profesional: </b>{{ $cons->medico}}
                    <br>
                    <b>% Retención: </b>{{ $cons->porcentaje}}
                    @break
                @endforeach
            </p> 
        </div>
    </header>
    <hr>
	<div>
        @php ($total_general = 0)
        @php ($total_retencion = 0)
        @php ($total_liquidacion = 0)
		<table class="table table-sm">  
            <thead style="background-color: rgb(47,60,84); color: rgb(255, 255, 255); text-align: center;">
                <tr>
                    <th style="text-align: center">Origen</th>
                    <th style="text-align: center">Fecha</th>
                    <th>Especialidad</th>
                    <th>Paciente</th>
                    <th>Obras Social</th>
                    <th style="text-align: center">Hora Turno</th>
                    <th style="text-align: center">Nro. Abono</th>
                    <th style="text-align: center">Comp. Caja</th>
                    <th style="text-align: right">Total</th>
                    <th style="text-align: right">Retención</th>
                    <th style="text-align: right">Liquidación</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($consulta as $detalle)                    
                    @php ($total_general = $total_general + $detalle->total)
                    @php ($total_retencion = $total_retencion + $detalle->importe_retencion)
                    @php ($total_liquidacion = $total_liquidacion + $detalle->importe_liquidacion)

                    <tr>
                        <td>{{ $detalle->origen }}</td>
                        <td>{{ $detalle->fecha }}</td>
                        <td>{{ $detalle->especialidad }}</td>
                        <td>{{ $detalle->paciente }}</td>
                        <td>{{ $detalle->obra_social }}</td>
                        <td>{{ $detalle->hora_turno }}</td>
                        <td>{{ $detalle->numero_abono }}</td>
                        <td>{{ $detalle->comprobante }}</td>
                        <td>{{ $detalle->total }}</td>
                        <td>{{ $detalle->importe_retencion }}</td>
                        <td>{{ $detalle->importe_liquidacion }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <hr>
        <span>
            <b>Total General: </b>{{ $total_general }} &nbsp; &nbsp; &nbsp;
            <b>Total Retención: </b>{{ $total_retencion }} &nbsp; &nbsp; &nbsp;
            <b>Total Liquidacion: </b>{{ $total_liquidacion }}
            <br><br>
        </span>
	</div>
    <footer>
        <span class="derecha">FECHA DE EMISION {{ now() }}</span>
    </footer>
</body>
</html>