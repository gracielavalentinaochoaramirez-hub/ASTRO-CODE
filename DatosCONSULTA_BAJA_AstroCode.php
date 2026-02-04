<!DOCTYPE html>
	<head>
		<title> Consultas para la baja de un registro en  BD HehidiSQL</title>
		<meta charset="utf-8">
	</head>
	<body>
		
<style>
	body {
		background-color: RGBA(187,143,206);
	}
</style>
<?php
		
	   require('conexionastrocode.php');
       $ids = $_POST['id'];
		$query = "select * from  registro where id = '$ids' ;";

 $resultado=$mysqli->query($query);		
 $row4 = $resultado ->fetch_assoc();
 
  if ($row4['id'] == "")
 {
	 echo "NO EXISTE ESTE REGISTRO";
 }

?>
</html >
	<head>
		<title>Conexion consultas</title>
	</head>
<body>

<H3> CONSULTA REGISTRO PARA DAR DE BAJA</H3>
<?php
echo "NUMERO REGISTRO :";
echo $idr = $row4['id'];
echo  "<br/><br/>";

echo "NOMBRE :";
echo $name = $row4['nombre'];
echo  "<br/><br/>";
  
 echo "FECHA DE NACIMIENTO :";
 echo $fn= $row4['fnac'] ;
 echo  "<br/><br/>";
 
 echo "HORA DE NACIMIENTO :";
 echo $hn= $row4['hnac'] ;
 echo  "<br/><br/>";
 
 echo "ESTADO  :";
 echo $est = $row4['estado'];
 echo  "<br/><br/>";
	
?>
<h2><a href="BAJASAstroCode.php">PROGRAMA DE BAJAS DE UN REGISTRO EN  BD HehidiSQL </a></h2>	

<h2><a href="index.php">REGRESAR A MENU PRINCIPAL </a></h2>		

</body> 
</html>
