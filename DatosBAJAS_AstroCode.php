<!DOCTYPE html>
<head>
		<title>MUESTRA DE REGISTRO DADO DE  BAJAS</title>
	</head>
<body>

<H1>BAJAS</H1>

<?php
	//La informacion siguiente hay que verla de tu computadora  IP= localhost, 
	//Usuario=root,  contraseña="" y nombre base de datos=astrocode 
	$DB = require('conexionastrocode.php');
	$idss = $_POST['id'];
			
	$query = "DELETE FROM registro where id = '$idss' ;";
		    
 $resultado = $mysqli->query($query);		
  
 if ( $resultado > 0)
 {
	 echo "EL REGISTRO FUE BORRADO DE LA BASE DE DATOS" ."<br/>" ."<br/>";
 }
 
?>

<?php
 echo "NUMERO REGISTRO : " . "<br/>" ;
 echo $row4['id']. "<br/>";
 echo "NOMBRE: " . "<br/>" ;
 echo $row4['nombre']. "<br/>";
 echo "FECHA DE NACIMIENTO: ". "<br/>";
 echo $row4['fnac']. "<br/>";
 echo "HORA DE NACIMIENTO: ". "<br/>";
 echo $row4['hnac']. "<br/>";
 echo "ESTADO: ". "<br/>";
 echo $row4['estado']. "<br/>";
 
 ?>
  <h2><a href="BAJASAstroCode.php">PROGRAMA DE BAJAS DE UN REGISTRO EN  BD HehidiSQL </a></h2>	

<h2><a href="index.php">REGRESAR A MENU PRINCIPAL </a></h2>	
</body> 
</html>
