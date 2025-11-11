<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie-edge">
	<title>RECIBO POR ABONO</title>

	<style>
		body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 0.875rem;
            font-weight: normal;
            line-height: 1.5;
            color: #151b1e;           
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            position: relative; /* Contenedor principal con posición relativa */
        }
        .block-cliente {
            height: 10%;
            border: 1px solid black;
            padding: 1px;
            margin-bottom: 5px;
            position: absolute; /* Posición absoluta */
            left: 0; 
            right: 0;   
        }

        .line-vertical {
        position: absolute;
        height: 44.5%;
        border-left: 1px solid black; /* Estilo de la línea */
        left: 45%; /* Centrar la línea horizontalmente */
        top: 158; /* Posicionar la línea en la parte superior */
        transform: translateX(-50%); /* Ajustar para centrar */
        }
   
    

	</style>
</head>
<body> 
	<div style="position: absolute; top: 20px; left:10px;">
        <!--<img src="{{ public_path('/assets/img/logopronet.jpg') }}" alt="Pronet logo" width="155">-->
        <h1>{{ $consulta[0]->descripcion_empresa }}</h1>
	</div>
<div>    
    <!-- Bloques superiores -->
    
    <div>
        <div style="position: absolute; top: 10px; border: 1px solid black; padding: 46px; left: 0; right: 0;">
            <!--<p style="position:absolute; top: 40px; left:5px;"><strong>Tel:</strong> {{ $consulta[0]->descripcion_empresa }}</p>-->
            <p style="position:absolute; top: 57px; left:5px;display: inline-block;"><strong>Domicilio:</strong> <span>{{ $consulta[0]->domicilio_empresa }}</span></p>
            <p style="position:absolute; top: 57px; left:5px;display: inline-block;margin-left: 450px;"><strong>CUIT:</strong>{{ $consulta[0]->cuit_empresa }}</p>
        </div>
    
        <div style="margin-left: 50%;position: absolute; top: 10px; border: 1px solid black; padding: 25px;width: 48px;">
            <p style="position:absolute; top: -20px; left:35px;"><span style="font-size: 28px;">X </span></p>
            <p style="position:absolute; top: -4px;"><strong>RECIBO</strong></p>
        </div>

        <!-- PRUEBA 
        <div style="margin-left: 10%;position: absolute; top: 10px; border: 1px solid black; padding: 10px;width: 10px;">
        </div> 
        <div style="margin-left: 14.5%;position: absolute; top: 10px; border: 1px solid black; padding: 10px;width: 10px;">
        </div> 
        <div style="margin-left: 18.9%;position: absolute; top: 10px; border: 1px solid black; padding: 10px;width: 10px;">
        </div> 

        <div style="margin-left: 10%;position: absolute; top: 31px; border: 1px solid black; padding: 10px;width: 10px;">
        </div> 
        <div style="margin-left: 14.5%;position: absolute; top: 31px; border: 1px solid black; padding: 10px;width: 10px;">
        </div> 
        <div style="margin-left: 18.9%;position: absolute; top: 31px; border: 1px solid black; padding: 10px;width: 10px;">
        </div> 
        
        FIN PRUEBA -->
    
        <div style="margin-left: 64%;position: absolute; top: 10px; border: 1px solid black; padding: 25px; width: 200px">
            <p style="position:absolute; top: -12px; left:5px; "><strong>Nro. Comp.:</strong> {{ $consulta[0]->comprobante }}</p>   
            <p style="position:absolute; top: 4px;left:5px;" ><strong>Fecha:</strong> {{ $consulta[0]->fecha }}</p>
            <p style="position:absolute; top: 19px;left:5px;" ><strong>Nro. Abono:</strong> {{ $consulta[0]->numero }}</p>
        </div>
    </div>

    <!-- Bloque cliente -->
    <div >
        <div class="block-cliente" style="top: 104px;">
            <p style="position:absolute; top: -5px; left:5px; display: inline-block;"><strong>Paciente:</strong>{{ $consulta[0]->nombre }}</p>
            <p style="position:absolute; top: -5px;display: inline-block; margin-left: 370px;"><strong>DNI:</strong> {{ $consulta[0]->dni }}</p>
            <br>
            <b><p style="position:absolute; top: 20px; left:5px; display: inline-block;"><strong>Domicilio:</strong> {{ $consulta[0]->domicilio }}</p>
            <br>
            <b><p style="position:absolute; top: 40px; left:5px;"><strong>Localidad:</strong> {{ $consulta[0]->localidad }}</p>
            <br>
            <b><p style="position:absolute; top: 63px; left:5px;"><strong>Telefono:</strong> {{ $consulta[0]->telefono }}</p>
            @if ($consulta[0]->condicion == 1)
                <p style="position:absolute; top: 63px;display: inline-block; margin-left: 370px;"><strong>Condicion:</strong>CONTADO</p>
            @else
                @if ($consulta[0]->condicion == 2)
                    <p style="position:absolute; top: 63px;display: inline-block; margin-left: 370px;"><strong>Condicion:</strong>CUENTA CORRIENTE</p>
                @else
                <p style="position:absolute; top: 63px;display: inline-block; margin-left: 370px;"><strong>Condicion:</strong>CONTADO CON ENTREGA</p>
                @endif
            @endif
        </div>
    </div>
    
    <!-- Bloques del medio -->
    <div style="position: absolute; top: 210px;border: 1px solid black; padding: 230px; left: 0; right: 0; center;"> </div> <!-- para el recuadro grande -->
    
    <!-- Los dos bloques grandes -->
    <div>
        <div style="position: absolute; top: 210px;border: 0.5px solid black; padding: 10px; left: 0; right: 0; center;">
            <h3 style="position:absolute; top: -15px;left:25px;">PRESTACIONES</h3>
                <div>
                    @for ($i = 1; $i <= 30; $i++)
                        <p style="position:absolute; top: {{ 15 * ($i - 1) + 5 }}px;">{{ $consulta[0]->{'prestacion'.$i} ?? '' }}</p>
                    @endfor
                </div>
        </div>

        <!--@if (($consulta[0]->tipo_forma_pago == 2))
            <div style="position: absolute; top: 210px;border: 0.5px solid black; padding: 10px; left: 0; right: 0; center;">
                <h3 style="position:absolute; top: -15px;left: 350px;">DETALLES DE VALORES</h3>
                    <div>
                        <div>
                            @for ($i = 1; $i <= 30; $i++)
                                <p style="position:absolute; top: {{ 15 * ($i - 1) +25 }}px; left: 330px;">{{ $consulta[0]->{'cheque'.$i} ?? '' }}</p>
                            @endfor
                        </div>
                    </div>
            </div>

            <div class="line-vertical"></div> <!-- liñea divisora de los bloques grandes -->
        @endif-->
    </div>

    <!-- Bloques inferiores -->
    <div style="position: absolute; top: 650px;border: 1px solid black; padding: 10px; left: 0; right: 0;">
        <p style="position:absolute; top: -15px; font-size: 14px; left: 5;" ><strong> Concepto: </strong></p>
    </div> 

    <div style="position: absolute; top: 670px;border: 1px solid black; padding: 45px; left: 0; right: 0;">    
        @if ($consulta[0]->condicion == 1 || $consulta[0]->condicion == 3)
            <div style="position: absolute; bottom: 330px;">
                <p style="position:absolute; top: 15px;left:-40px;"><strong>Efectivo:</strong> {{ $consulta[0]->pago_efectivo }}</p>   
                <p style="position:absolute; top: 35px;left:-40px;"><strong>Bancos:</strong> {{ $consulta[0]->pago_bancos }}</p>
                <p style="position:absolute; top: 55px;left:-40px;"><strong>Tarjetas de Crédito:</strong> {{ $consulta[0]->pago_tarjetas }}</p>   
            </div>

            <div style="position: absolute; bottom: 235px; left: 270px">
                <p style="position:absolute; top: -33px;" ><strong>Cheques T.:</strong> {{ $consulta[0]->pago_cheques }}</p>
                <p style="position:absolute; top: -13px;"><strong>Otros:</strong> {{ $consulta[0]->pago_otros }}</p>  
                @if ($consulta[0]->condicion == 3)
                    <p style="position:absolute; top: 8px; color:red"><strong>Saldo:</strong> {{ $consulta[0]->saldoh }}</p>  
                @endif
            </div>
        @endif
        
        <div style="position: absolute; bottom: 269px; left: 500px; width: 200px">
            <p style="position:absolute; top: 15px; font-size: 16px;"><strong>Total:</strong> {{ $consulta[0]->total }}</p>
        </div>
    </div>

    <div style="position: absolute; top: 760px;border: 1px solid black; padding: 8px; left: 0; right: 0;">
        <p style="position:absolute; top: -8px; font-size: 9px; left: 10px; color: #808080;"> PRONET-Soluciones Informáticas- Software de Gestión para Pymes y Empresas: Contacto:  +54 353-4405218 info@pronetsi.com.ar Web: www.pronetsi.com.ar </p>
    </div>  
          
</div>    

</body>
</html>