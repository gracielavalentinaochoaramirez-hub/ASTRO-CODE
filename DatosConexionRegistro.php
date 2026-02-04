<!DOCTYPE html>
<head>
		<title>Conexion del registro AstroCode</title>
</head>
	<body>
<style>
	body {
		
		 background-color:RGBA(232,192,252);
		}
</style>
<?php 
      require('conexionastrocode.php');     
	  //Manda llamar el programa  de CONEXION DEL FORMULARIO CON UNA BASE DE DATOS 
      // Datos para  la Conexion a una Base de Datos del Registro AstroCode en HehidiSQL
       $Vid = $_POST['id'];
       $Vnombre = $_POST['nombre'];
       $Vfnac = $_POST['fnac'];
       $Vhnac = $_POST['hnac'];
       $Vestado = $_POST['estado'];
	   $Vmunicipio = $_POST['municipio'];
	   $Vconsultar = $_POST['consultar'];
	   
// Envia la informacion de los datos a la Base de Datos	
$query = "INSERT INTO registro (`id`,`nombre`,`fnac`,`hnac`,`estado`, `municipio`,`consultar`) values ('$Vid','$Vnombre','$Vfnac','$Vhnac','$Vestado','$Vmunicipio','$Vconsultar')";
	   $resultado=$mysqli->query($query);		

		// Muestra los datos en pantalla		
               echo "<br/> &nbsp; VERIFICACION DE DATOS";
               $Vid= strtoupper($_POST['id']);
	echo "<br>"."<br>";
	echo ("Su  numero de registro es:");
	echo $Vid;
	
	$Vnombre= strtoupper($_POST['nombre']);
	echo "<br>"."<br>";
	echo ("Su  nombre es:");
	echo $Vnombre;
		
	$Vfnac= strtoupper($_POST['fnac']);
	echo "<br>"."<br>";
	echo ("Su fecha de nacimiento es:");
	echo $Vfnac;
		
	$Vhnac= strtoupper($_POST['hnac']);
	echo "<br>"."<br>";
	echo ("Su hora de nacimiento es:");
	echo $Vhnac;
	
	$Vestado= strtoupper($_POST['estado']);
	echo "<br>"."<br>";
	echo ("Su estado de nacimiento es:");
	echo $Vestado;
	
	$Vmunicipio= strtoupper($_POST['municipio']);
	echo "<br>"."<br>";
	echo ("Su municipio de nacimiento es:");
	echo $Vmunicipio;
	
	$Vconsultar= strtoupper($_POST['consultar']);
	echo "<br>"."<br>";
	echo "<br/> &nbsp; Tu pregunta y los datos  han sido enviada con exito ";                                                           
?>
</center><h2><a href="registroAstroCode.php">REGRESAR A DAR DE ALTA OTRO REGISTRO</a></h2>
<center>
</center><h2><a href="index.php">REGRESAR AL MENU</a></h2>
<center>