<!DOCTYPE html>
	<head>
		<title>Consultas de REGISTRO PARA BORRAR DE UNA BD HehidiSQL</title>
		<meta charset="utf-8">
	</head>
	<body>
<style>
	body {
	background-color: RGBA(187,143,206);
	}
</style>
<form   action="DatosCONSULTA_BAJA_AstroCode.php" method="post" enctype = "multipart/form-data" >
 <table style="text-align: left; width: 100%;" cellpadding="3" rules="rows">
 <tbody>
     <h3> <label for="names">Ingresar id del registro que deseas Consultar para la BAJA</label></h3>
	 <input type="text" id= "names" name ="id" ><br><br>
	 <input type="submit"  value="Consultar" id="btnSend" >
	  <input type="reset" value="Restablecer" /></td>
                   <br/> <br/>
	  <h2><a href="BAJASAstroCode.php">REGRESAR A PANTALLA DE BAJAS </a></h2>	
</form>
	<?php 	
	//Nombre:Miriam Guadalupe Flores Garcia
	//Desarrolla aplicaciones Web con conexión a bases de datos
    //Este programa es un ejemplo de CONSULTA de registros para ser borrados
	//Los cuales los va a mostrar o borrar de la BD creada en HeidiSQL
	?>
	</body> 
</html>
