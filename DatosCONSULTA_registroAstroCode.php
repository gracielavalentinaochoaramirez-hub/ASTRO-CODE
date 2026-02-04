<!DOCTYPE html>
	<head>
		<title>Consultas de  BD HehidiSQL</title>
		<meta charset="utf-8">
	</head>
	<body>
		
<style>
	body {
		 background-color:RGBA(232,192,252);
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
<H3>CONSULTAS PARA LA PÁGINA DE AstroCode</H3>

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
  echo "MUNICIPIO :";
  echo $mun = $row4['municipio'];
  echo  "<br/><br/>";
?>
 
<h2><a href="CONSULTAregistroAstroCode.php">REGRESAR A CONSULTAS </a></h2>	
<h2><a href="index.php">REGRESAR A MENU PRINCIPAL </a></h2>	
</body> 
</html> 
