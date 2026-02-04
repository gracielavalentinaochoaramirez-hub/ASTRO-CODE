<!DOCTYPE html>
<head>
		<title>Conexion del Formulario X  a una BD</title>
</head>
	<body>
<style>
	body {
		
		 background-color:RGBA(232,192,252);
		 
		}
</style>
<?php 
      require('conexionastrocode.php');      //Manda llamar el programa  de CONEXION DEL FORMULARIO CON UNA BASE DE DATOS 
  	//Nombre: Miriam Guadalupe Flores Garcia
	//Desarrolla aplicaciones Web con conexión a bases de datos
    // Datos par la ACTUALIZAR datos en una  Base de Datos de HehidiSQL
	    $id = $_POST['id'];
        $nombre = $_POST['nombre'];
       $fnac = $_POST['fnac'];
       $hnac = $_POST['hnac'];
	   $estado = $_POST['estado'];
	   $municipio = $_POST['municipio'];
	   
          // Envia la informacion de los datos a la Base de Datos	
		  
	$query = "update registro SET `nombre`= '$nombre' ,`fnac`='$fnac' ,`hnac`= '$hnac' ,`estado`= '$estado', `municipio`= '$municipio' WHERE id = '$id' ";
	   
	   $resultado=$mysqli->query($query);		

		// Muestra los datos en pantalla		
	   echo "<br/> &nbsp; VERIFICACION DE DATOS";
	   echo "<br>"."<br>";
       	  
       echo "<br/> &nbsp; Tu Numero de registro es: ". $id;
	   echo "<br>";
	   echo "<br/> &nbsp; Tu nombre es: ". $nombre;
	   echo "<br>";
	   echo "<br/> &nbsp; Tu fecha de nacimiento es: ". $fnac;
	   echo "<br>";
	   echo "<br/> &nbsp; tu hora de nacimiento es: ". $hnac;
	   echo "<br>";
       echo "<br/> &nbsp; Tu estado es: ". $estado;
	   echo "<br>";
	   echo "<br/> &nbsp; Tu municipio  es: ". $municipio;
	   echo "<br>"."<br>";
	   
	   echo "<br/> &nbsp; Los datos  han en sido grabados en BD con exito";  
	   echo "<br>"."<br>";
	   echo "<br/> &nbsp; Tus datos  han sido actualizados";  
	   echo "<br>"."<br>";
?>
<h2><a href ="CAMBIOSAstroCode.php"> REGRESAR A REALIZAR OTRO CAMBIO<img src=""> </a></h2>
<h2><a href="index.php">REGRESAR A MENU PRINCIPAL </a></h2>	

</body> 
</html>	 
