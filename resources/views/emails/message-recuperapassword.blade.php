<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="icon" href="assets/favicon/SGT_Icono.ico" type="image/x-icon">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Recupero de contraseña</title>
</head>
<body>
	<div>
    	<nav class="navbar navbar-expand-lg navbar-light" style="background-color: #2f6ca4;"></nav>
    </div>
    <h1 style="text-align: center; color: #6DB8A6;">SISTEMA DE GESTION DE TURNOS (SGT WEB)</h1>
    <h2 style="text-align: center; color: #6DB8A6;">CAMBIO DE CONTRASEÑA</h2>
    
    	<div class="container" style="background-color: #2f6ca4;">
    		<br>
			<div class="form-group">
				<label class="col-md-1"></label>
				<label class="col-md-1 form-control-label font-weight-bold" style="color: #FAFAFA">Empresa: </label>
				<label class="col-md-3 form-control-label" style="color: #FAFAFA">{{ $message_mail['empresa'] }}</label>
			</div>
			<div class="form-group">
				<label class="col-md-1"></label>
				<label class="col-md-1 form-control-label font-weight-bold" style="color: #FAFAFA">Usuario: </label>
				<label class="col-md-3 form-control-label" style="color: #FAFAFA">{{ $message_mail['user'] }}</label>
			</div>
			<div class="form-group">
				<label class="col-md-1"></label>
				<label class="col-md-1 form-control-label font-weight-bold" style="color: #FAFAFA">Password: </label>
				<label class="col-md-3 form-control-label" style="color: #FAFAFA">{{ $message_mail['password'] }}</label>
			</div>
			<br>	
		</div>	
		<div class="form-group">
			<p>NO RESPONDAS A ESTE MENSAJE YA QUE EL REMITENTE ES UNA CASILLA AUTOMATICA.<br> PARA COMUNICARTE CON NOSOTROS UTILIZA LOS CANALES HABILITADOS.</p>
		</div>	

</body>
</html>