<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo $venta[0]->numero; ?></title>
    <style>
        /* Estilos generales */
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            position: relative; /* Contenedor principal con posición relativa */
        }

        /* Clases CSS para los bloques */
        .block-container {
            width: 100%;
            margin: 0 auto;
            position: absolute; /* Posición absoluta */
        }

        .block {
            height: 16%;
            border: 1px solid black;
            padding: 10px;
            margin-bottom: 20px;
            position: absolute; /* Posición absoluta */
            
        }

        .table-block {
            width: 100%;
            margin: 0 auto;
            padding: 10px;
            margin-bottom: 20px;
            position: absolute; /* Posición absoluta */
            top: 27%; /* Ajuste de la posición vertical */
            left: 0%; /* Ajuste de la posición horizontal */
            
        }

        .center-block {
            width: 8%;
        }

        .altura-block {
            height: 40px; /* Ajusta el valor de altura según tus necesidades */
        }

        .line-vertical {
            position: absolute;
            height: 12%;
            border-left: 1px solid black; /* Estilo de la línea */
            left: 51%; /* Centrar la línea horizontalmente */
            top: 46; /* Posicionar la línea en la parte superior */
            transform: translateX(-50%); /* Ajustar para centrar */
        }

        .block-cliente {
            top: 190px;
            height: 7%;
            border: 1px solid black;
            padding: 10px;
            margin-bottom: 20px;
            position: absolute; /* Posición absoluta */
        }

    </style>
</head>

<body>
    <!-- Bloques superiores -->
    <div style="position: absolute; top: -15px; border: 1px solid black; padding: 7px; left: 0; right: 0; center;">
        <h3 style="position: absolute; top: -15px; left: 330px">ORIGINAL</h3> 
    </div>
    <div class="block-container">
        <div class="block">
            <p style="margin-left: -5px; position: absolute; top: -15px; font-size: 23px;"><strong><?php echo $venta[0]->nombre_fantasia; ?></strong></p>  
            <br>
            <div>
                <p style="position: absolute; top: 28px;"><strong>Razon Social:    </strong><?php echo $venta[0]->razon_social; ?></p>  
                <p style="position: absolute; top: 36px;"><strong>Condicion de IVA:    </strong> <?php echo $venta[0]->condicion_iva_ef; ?></p>
                <p style="position: absolute; top: 56px;"><strong>CUIT:    </strong> <?php echo $venta[0]->cuit_ef; ?></p>
                <p style="position: absolute; top: 76px;"><strong>Domicilio:    </strong><?php echo $venta[0]->domicilio_ef; ?></p>
                <p style="position: absolute; top: 95px;"><strong>Localidad:    </strong> <?php echo $venta[0]->localidad_ef; ?></p>
                <p style="position: absolute; top: 115px;"><strong>Fecha inicio de Actividad:    </strong><?php echo $venta[0]->fecha_actividad_ef; ?></p>
            </div>
        </div>

        <div class="block center-block altura-block" style="margin-left: 45%;" >
            <p style="position:absolute; top: -45px; font-size: 40px; left: 25px;"><?php echo $venta[0]->letra; ?></p>
            <p style="position:absolute; top: 30px; left: 25px;">COD:<?php echo $venta[0]->id_tipo_comprobante_afip; ?></p>
        </div>

        <div  style="margin-left: 65%;">
            <h2 style="position: absolute; top:-5; font-size: 25px;"><?php echo $venta[0]->tipo_comprobante_afip; ?></h2>
            <div style="position: absolute; top: 30px;">
                <div style="position:absolute; top: 0px; left:-50px; font-size: 18px;">
                    <p><strong>Punto de venta:    </strong> <?php echo $venta[0]->sucursal_1; ?> </p>
                </div>
                <div style="position:absolute; top: 35px; left: -50px; font-size: 18px;">
                    <p><strong>Comp. Nro:    </strong><?php echo $venta[0]->numero_1; ?></p>
                </div>
                <div style="position: absolute; top: 70px; left: -50px; font-size: 18px;">
                    <p><strong>Fecha de emision:    </strong> <?php echo $venta[0]->fecha; ?></p>
                </div>
            </div>
        </div>
        <div class="line-vertical"></div>
    </div>

    <!-- Bloque medio -->
    <div >
        <div class="block-cliente">

                    <p style="position:absolute; top:-18px;"><strong>Cliente:    </strong><?php echo $venta[0]->nombre; ?></p>
                    <p style="position:absolute; top:2px;"><strong>Domicilio:</strong> <?php echo $venta[0]->domicilio; ?></p>
                    <p style="position:absolute; top:23px;"><strong>Condicion de venta frente al IVA:</strong> <?php echo $venta[0]->condicion_iva_ve; ?></p>  
                    <p style="position:absolute; top:23px;; margin-left: 400px; "><strong>CUIT:</strong> <?php echo $venta[0]->cuit; ?></p>
                    <p style="position:absolute; top:45px;"><strong>Condicion de Venta:</strong> <?php echo $venta[0]->condicion_descripcion; ?></p>
                    <p style="position:absolute; top:45px;; margin-left: 400px;"><strong>Fecha de vencimiento:</strong> <?php echo $venta[0]->vencimiento; ?></p>
                    <!--<b><p style="display: inline-block;margin-left: 400px; position: absolute; top:80px; "><strong>Comprobante asociado:</strong><?php echo $venta[0]->venta_dcomprobante; ?></p>-->
                    <p></p>
        </div>
    </div>

    <!-- Tabla -->
    <div class="table table-block table-sm">
        <table >
            <thead >
                <tr>
                    <th style="background-color: #9c9c9a; color: #000; border: 1px solid black;width: 350px;">Descripción</th>
                    <th style="background-color: #9c9c9a; color: #000; border: 1px solid black;width: 100px;">Cantidad</th>
                    <th style="background-color: #9c9c9a; color: #000; border: 1px solid black;width: 100px;">Precio Unitario</th>
                    <th style="background-color: #9c9c9a; color: #000; border: 1px solid black;width: 100px;">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($venta as $dato): ?>
                <tr>
                    <td style="width: 350px;"><?php echo $dato->lineas_descripcion; ?></td>
                    <td style="width: 100px; text-align: right"><?php echo $dato->lineas_cantidad; ?></td>
                    <td style="width: 100px; text-align: right;"><?php echo $dato->lineas_precio; ?></td>
                    <td style="width: 100px; text-align: right;"><?php echo $dato->lineas_total; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Bloque inferior -->
    <div style="position: absolute; top: 762px; border: 0.5px solid black; padding: 0px; left: 0; right: 0;"></div>
    <div>
        <div style="position: absolute; top: 765px; left: 10px;">
            <div id="qrCodeContainer">
                <img id="qrCodeImage" src="https://api.qrserver.com/v1/create-qr-code/?data=https://www.afip.gob.ar/fe/qr/?p={{ $qrCode }}&size=130x130" style="position: absolute; top: 5px;">
            </div>
        </div>

        <div style="position: absolute; top: 765px; left: 200px;">
            <p style="position:absolute; top: 70px;"><strong>CAE:</strong> <?php echo $venta[0]->fe_cae; ?></p>
            <p style="position:absolute; top: 90px;"><strong>Fecha de vencimiento del CAE:</strong> <?php echo $venta[0]->fe_vencimiento; ?></p>
            <img src="{{ url('/assets/img/logoAFIP.jpg') }}" alt="Logo Afip" width="144" style="position: absolute; top: -5px;"  >
        </div>

        <div>
             <div style="position: absolute; top: 678px; left: 450px; width: 200px">
                <!--<p style="position:absolute; top: 10px;"><strong>Neto Gravado:</strong> <?php echo $venta[0]->venta_gravado; ?></p>-->
                <!--<p style="position:absolute; top: 30px;"><strong>IVA 27%:</strong> <?php echo $venta[0]->venta_iva1; ?></p>-->
                <!--<p style="position:absolute; top: 50px;"><strong>IVA 21%:</strong> <?php echo $venta[0]->venta_iva2; ?></p>-->
                <!--<p style="position:absolute; top: 70px;"><strong>IVA 10.5%:</strong> <?php echo $venta[0]->venta_iva3; ?></p>-->
                <!--<p style="position:absolute; top: 90px;"><strong>IVA 0%:</strong> <?php echo $venta[0]->venta_iva; ?></p>-->
                <p style="position:absolute; top: 80px;"><strong>Subtotal: $ </strong></p><p style="position:absolute; top: 80px; left: 170px"><?php echo $venta[0]->total; ?></p>
                <p style="position:absolute; top: 98px;"><strong>Importe Otros Tributos: $</strong></p><p style="position:absolute; top: 98px; left: 170px">0.00</p>
                <p style="position:absolute; top: 117px;"><strong>Subtotal: $ </strong></p><p style="position:absolute; top: 117px; left: 170px"><?php echo $venta[0]->total; ?></p>
                
            </div>
        </div>
    </div> 
    <div>
        <div style="position: absolute; top: 910px; border: 0.5px solid black; padding: 0px; left: 0; right: 0;"></div>
        <p style="position: absolute; top: 903px;"><strong>Observacion:    </strong><?php echo $venta[0]->observacion_general; ?></p>
    </div> 
    <div style="position: absolute; top: 1010px;border: 1px solid black; padding: 8px; left: 0; right: 0;">
        <p style="position:absolute; top: -8px; font-size: 9px; left: 10px; color: #808080;"> PRONET-Soluciones Informaticas- Software de Gestion para Pymes y Empresas: Contacto: +54 353-4405218 info@pronetsi.com.ar Web: www.pronetsi.com.ar </p>
    </div> 
</body>

</html>
