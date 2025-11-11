<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
    <link rel="icon" href="img/SGT_Icono.ico" type="image/x-icon">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie-edge">
	<title>Reporte de Turnos</title>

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
		<h1 style="text-align: center;">LISTADO DE TURNOS POR PROFESIONAL</h1>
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
        @php ($turnos_total = 0)
        @php ($turnos_reservados = 0)
        @php ($turnos_finalizados = 0)
        @php ($turnos_inasistencia = 0)
        @php ($finalizados_normal = 0)
        @php ($finalizados_abonos = 0)

        @php ($caja_total = 0)
        @php ($caja_saldo = 0)
        @php ($caja_efectivo = 0)
        @php ($caja_bancos = 0)
        @php ($caja_cheques = 0)
        @php ($caja_tarjetas = 0)
        @php ($caja_otros = 0)

        <div id="fact">
            @foreach ($turnos as $t)
                <b>Profesional: </b>{{ $t->medico }}
                <br>
                <b>Especialidad: </b>{{ $t->especialidad }}
                @break 
            @endforeach
        </div>
        <br>
		<table class="table table-bordered table-striped table-sm">
            <thead style="background-color: rgb(47,60,84); color: rgb(255, 255, 255); text-align: center;">
                <tr>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Paciente</th>
                    <th>DNI</th>
                    <th>Obra Social</th>
                    <th>Tipo de Turno</th>
                    <th>Estado</th>
                    <th>M. Caja</th>
                    <th>Total</th>
                    <th>Saldo</th>
                    <th>Efectivo</th>
                    <th>Bancos</th>
                    <th>Cheques</th>
                    <th>Tarjetas</th>
                    <th>Otros</th>
                </tr>
            </thead>
            <tbody>
            	@foreach ($turnos as $t)
                    @php ($turnos_total = $turnos_total + 1)

                    @if($t->estado==2)
                        @php ($turnos_reservados = $turnos_reservados + 1)
                    @endif

                    @if($t->estado==4)
                        @if ($t->inasistencia==1)
                            @php ($turnos_inasistencia = $turnos_inasistencia + 1)
                        @else
                            @php ($turnos_finalizados = $turnos_finalizados + 1)
                        @endif

                        @if($t->abono==0)
                            @php ($finalizados_normal = $finalizados_normal + 1)
                        @else
                            @php ($finalizados_abonos = $finalizados_abonos + 1)
                        @endif
                    @endif

                    @php ($caja_total = $caja_total + $t->total)
                    @php ($caja_saldo = $caja_saldo + $t->saldo)
                    @php ($caja_efectivo = $caja_efectivo + $t->efectivo)
                    @php ($caja_bancos = $caja_bancos + $t->bancos)
                    @php ($caja_cheques = $caja_cheques + $t->cheques)
                    @php ($caja_tarjetas = $caja_tarjetas + $t->tarjetas)
                    @php ($caja_otros = $caja_otros + $t->otros)

                    <tr>
                        <td>{{ $t->fecha }}</td>
                        <td>{{ $t->hora }}</td>
                        <td>{{ $t->paciente }}</td>
                        <td>{{ $t->dni }}</td>
                        <td>{{ $t->obra_social }}</td>
                        <td>
                            @if ($t->abono==0)
                                NORMAL
                            @else
                                ABONO
                            @endif
                        </td>
                        <td>{{ $t->estado_descripcion }}</td>
                        <td>{{ $t->movimiento_caja }}</td>
                        <td>{{ $t->total }}</td>
                        <td>{{ $t->saldo }}</td>
                        <td>{{ $t->efectivo }}</td>
                        <td>{{ $t->bancos }}</td>
                        <td>{{ $t->cheques }}</td>
                        <td>{{ $t->tarjetas }}</td>
                        <td>{{ $t->otros }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <b>Turnos Reservados: </b>{{ $turnos_reservados }} &nbsp; &nbsp;
        <b>Turnos Finalizados: </b>{{ $turnos_finalizados }} &nbsp; &nbsp;
        <b>Turnos C/Inasistencia: </b>{{ $turnos_inasistencia }} &nbsp; &nbsp;
        <b>Total de turnos: </b>{{ $turnos_total }}  
        <br>
        <b>Turnos Finalizados Normales: </b>{{ $finalizados_normal }} &nbsp; &nbsp;
        <b>Turnos Finalizados Abonos: </b>{{ $finalizados_abonos }} &nbsp; &nbsp;
        <br>
        <hr>
        <br>
        <b>$ General: </b>{{ $caja_total }} &nbsp; &nbsp;
        <b>$ Saldo: </b>{{ $caja_saldo }} &nbsp; &nbsp;
        <b>$ Efectivo: </b>{{ $caja_efectivo }} &nbsp; &nbsp;
        <b>$ Bancos: </b>{{ $caja_bancos }} &nbsp; &nbsp;
        <b>$ Cheques: </b>{{ $caja_cheques }} &nbsp; &nbsp;
        <b>$ Tarjetas: </b>{{ $caja_tarjetas }} &nbsp; &nbsp;
        <b>$ Otros: </b>{{ $caja_otros }}
	</div>
    <footer>
        <span class="derecha">FECHA DE EMISION {{ now() }}</span>
    </footer>
</body>
</html>