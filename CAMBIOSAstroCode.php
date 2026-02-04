<!DOCTYPE html>
	<head>
		<title>Cambios de  BD HehidiSQL con un Formulario </title>
		<meta charset="utf-8">
	</head>
	<body>
		
<style>
	body {
		
			background-color: RGBA(187,143,206);
	}
</style>
<form   action="DatosCAMBIOS_AstroCode.php" method="post" enctype = "multipart/form-data" >

 <table style="text-align: left; width: 100%;" cellpadding="3" rules="rows">
 <tbody>
     <h3> <label for="names">Ingresar id de la persona que deseas realizarle el cambios</label></h3>
	 <input type="text" id= "names" name ="id" ><br><br>
	 
	 <input type="submit"  value="Consultar" id="btnSend" >
	  <input type="reset" value="Restablecer" /></td>
               <br/> <br/>
	  <h2><a href="index.php">REGRESAR AL MENU</a></h2>
</form>
	 
<?php 	
	//Nombre: Miriam Guadalupe Flores Garcia
	//Desarrolla aplicaciones Web con conexión a bases de datos
    //Este programa es para hacer CAMBIOS de registros
	//Los cuales los va a mostrar y almacenar en la BD de AstroCode
?>
</body> 
</html>

