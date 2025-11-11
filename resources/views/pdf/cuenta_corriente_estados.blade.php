<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
    <link rel="icon" href="img/SGT_Icono.ico" type="image/x-icon">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie-edge">
	<title>Reporte de Estado de cuenta</title>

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
		    <h1 style="text-align: center;">LISTADO DE ESTADO DE CUENTA DE PACIENTES</h1>
        @endif

        @if (($origen) == 2)
		    <h1 style="text-align: center;">LISTADO DE ESTADO DE CUENTA DE PROFESIONAL</h1>
        @endif

        @if (($origen) == 3)
		    <h1 style="text-align: center;">LISTADO DE ESTADO DE CUENTA DE OBRA SOCIAL</h1>
        @endif
	</div>
   
    <header>
        <div id="fact">
            <p>
                <b>Desde Fecha: </b>{{ $desde_fecha }}
                <br>
                <b>Hasta Fecha: </b>{{ $hasta_fecha }}
            </p> 
        </div>
    </header>
    <hr>
	<div>
        @php ($numero = 0)
        @foreach ($cuenta_corriente_estados as $cc)
            @if($numero != $cc->numero)
                @php ($numero = $cc->numero)

                <p>
                    @if (($origen) == 1)
                        <strong>Paciente:  </strong>{{ $cc->apellido }}<strong>-</strong>{{ $cc->nombre }}
                        <br>
                        <strong>DNI:  </strong>{{ $cc->numero }}
                    @endif

                    @if (($origen) == 2)
                        <strong>Profesional:  </strong>{{ $cc->apellido }}<strong>-</strong>{{ $cc->nombre }}
                        <br>
                        <strong>Matricula:  </strong>{{ $cc->numero }}
                    @endif

                    @if (($origen) == 3)
                        <strong>Obra Social:  </strong>{{ $cc->apellido }}
                        <br>
                        <strong>Matricula:  </strong>{{ $cc->numero }}
                    @endif
                </p>
                @php ($saldo = 0)
                <table class="table table-sm">
                    <thead style="background-color: rgb(47,60,84); color: rgb(255, 255, 255); text-align: center;">
                        <tr>
                            <th>Fecha</th>
                            <th>Movimiento</th>
                            @if (($origen) == 1)
                                <th>Prestación</th>
                            @endif
                            <th>Debe</th>
                            <th>Haber</th>
                            <th>Saldo</th>
                            <th>Observacion</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cuenta_corriente_estados as $cc_detalle)
                            @if($numero == $cc_detalle->numero)
                                @php ($saldo = $saldo + $cc_detalle->total)
                                <tr>
                                    <!-- Fecha -->
                                    @if($cc_detalle->turno_abono == 0)
                                        <td>{{ $cc_detalle->fecha }}</td>
                                    @else
                                        @if($cc_detalle->turno_abono == 1)
                                            <td style="color: #36A2EB;">{{ $cc_detalle->fecha }}</td>
                                        @else
                                            <td style="color: #FF6384;">{{ $cc_detalle->fecha }}</td>
                                        @endif
                                    @endif

                                    <!-- Comprobante -->
                                    @if($cc_detalle->turno_abono == 0)
                                        <td>{{ $cc_detalle->comprobante }}</td>
                                    @else
                                        @if($cc_detalle->turno_abono == 1)
                                            <td style="color: #36A2EB;">{{ $cc_detalle->comprobante }}</td>
                                        @else
                                            <td style="color: #FF6384;">{{ $cc_detalle->comprobante }}</td>
                                        @endif
                                    @endif

                                    <!-- Prestacion -->
                                    @if (($origen) == 1)
                                        @if($cc_detalle->turno_abono == 0)
                                            <td>{{ $cc_detalle->prestacion }}</td>
                                        @else
                                            @if($cc_detalle->turno_abono == 1)
                                                <td style="color: #36A2EB;">{{ $cc_detalle->prestacion }}</td>
                                            @else
                                                <td style="color: #FF6384;">{{ $cc_detalle->prestacion }}</td>
                                            @endif
                                        @endif
                                    @endif

                                    <!-- Debe -->
                                    @if($cc_detalle->total > 0)
                                        @if($cc_detalle->turno_abono == 0)
                                            <td>{{ $cc_detalle->total }}</td>
                                        @else
                                            @if($cc_detalle->turno_abono == 1)
                                                <td style="color: #36A2EB;">{{ $cc_detalle->total }}</td>
                                            @else
                                                <td style="color: #FF6384;">{{ $cc_detalle->total }}</td>
                                            @endif
                                        @endif
                                    @else 
                                        <td></td>
                                    @endif

                                    <!-- Haber -->
                                    @if($cc_detalle->total < 0)
                                        @if($cc_detalle->turno_abono == 0)
                                            <td>{{ $cc_detalle->total }}</td>
                                        @else
                                            @if($cc_detalle->turno_abono == 1)
                                                <td style="color: #36A2EB;">{{ $cc_detalle->total }}</td>
                                            @else
                                                <td style="color: #FF6384;">{{ $cc_detalle->total }}</td>
                                            @endif
                                        @endif
                                    @else 
                                        <td></td>
                                    @endif
                                    
                                    <!-- Saldo -->
                                    @if($cc_detalle->turno_abono == 0)
                                        <td>{{ $saldo }}</td>
                                    @else
                                        @if($cc_detalle->turno_abono == 1)
                                            <td style="color: #36A2EB;">{{ $saldo }}</td>
                                        @else
                                            <td style="color: #FF6384;">{{ $saldo }}</td>
                                        @endif
                                    @endif

                                    <!-- Observacion -->
                                    @if($cc_detalle->turno_abono == 0)
                                        <td>{{ $cc_detalle->observacion }}</td>
                                    @else
                                        @if($cc_detalle->turno_abono == 1)
                                            <td style="color: #36A2EB;">{{ $cc_detalle->observacion }}</td>
                                        @else
                                            <td style="color: #FF6384;">{{ $cc_detalle->observacion }}</td>
                                        @endif
                                    @endif
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
                <span>
                    <b>Saldo: </b>{{ $saldo }}
                </span>
                <div style="page-break-after:always;"></div>
            @endif
            
        @endforeach
	</div>
    <footer>
        <span class="derecha">FECHA DE EMISION {{ now() }}</span>
    </footer>
</body>
</html>