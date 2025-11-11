<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="SGT - Sistema de Gestion de Turnos">
        <meta name="author" content="www.pronetsi.com.ar">
        <meta name="keyword" content="SGT - Sistema de Gestion de Turnos">
        <title>Historia clinica</title>

        <meta name="csrf-token" content="{{ csrf_token() }}">
        <style>
            body {
                margin: 0;
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                font-size: 0.875rem;
                font-weight: normal;
                line-height: 1.5;
                color: #151b1e;           
            }
            .izquierda{
                float:left;
            }
            .derecha{
                float:right;
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                font-size: 0.875rem;
                font-weight: normal;
                line-height: 1.5;
            }
        </style>
    </head>
    <body>
        <br><br><br><br>
        <div>
            <pre>Apellido y nombres:  {{ $historia[0]->apellido_nombre }}</pre>
        </div>
        <div>
            <pre style="white-space: pre-wrap; word-wrap: break-word; top: 200px; left: 5px; width: 100%;">{{ $historia[0]->historia }}</pre>
        </div>
        <br><br><br>
        <div>
            <img src="{{ asset('/storage/' . $historia[0]->firma_digital ) }}"  alt="" width="234" style="display:block; float:right;"/> 
        </div>
    </body>
    <!--<footer>
        <span class="derecha">FECHA DE EMISION {{ now() }}</span>
    </footer>-->
</html>