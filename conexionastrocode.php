<?php
//La información siguiente hay que verla de tu computadora  IP= localhost, Usuario=root, contraseña="    " y nombre base de datos=astrocode
	          $mysqli=new mysqli("localhost","root","","astrocode");   
		if(mysqli_connect_errno()){
		echo 'Conexion no responde : ', mysqli_connect_error();
		exit();
	}
?>