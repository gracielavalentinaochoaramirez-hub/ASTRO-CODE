<!DOCTYPE html>
	<head>
		<title>DATOS CAMBIOS de  BD HehidiSQL</title>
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
		<title>Conexion consultas AstroCode</title>
	</head>
<body>
<H2>REGISTRO ENCONTRADO</H2>
<?php
  echo "NUMERO REGISTRO :";
  echo $idr = $row4['id'];
  echo  "<br/>";
  echo "NOMBRE :";
  echo $nom = $row4['nombre'];
  echo  "<br/>";
  echo "FECHA DE NACIMIENTO :";
  echo $fn= $row4['fnac'] ;
  echo  "<br/>";
  echo "HORA DE NACIMIENTO :";
  echo $hn= $row4['hnac'] ;
  echo  "<br/>";
  echo "ESTADO  :";
  echo $est = $row4['estado'];
  echo  "<br/>";
  echo "MUNICIPIO :";
  echo $mun = $row4['municipio'];
  echo  "<br/><br/>";
?>
 <form action="ActualizateregistroAstroCode.php" method="post" class="form_contact" onsubmit="return checkSubmit();" >
        <h2>ACTUALIZAR DATOS DE REGISTRO </h2>
	    <label for="NOM">No de registro</label>
	    <input type="text" id="nombre" name="id" value="<?php echo $idr ;?>"   >
		<br><br>
		<label for="NOM">Nombre </label>
        <input type="text" id="nombre" name="nombre" value="<?php echo $nom;?>"   >
		<br><br>
		<label for="FN">Fecha de Nacimiento </label>
		<input type="text" id="fnac" name="fnac" value="<?php echo $fn;?>"   >
		<br><br>
	    <label for="HN">Hora de Nacimiento</label>
		<input type="text" id="hnac" name="hnac" value="<?php echo $hn;?>"   >
	    <br><br>
		<label for="EST">Estado</label>
		<input type="text" id="estado" name="estado" value="<?php echo $est;?>"   >
		<br><br>
		<label for="EST">Municipio </label>
		<input type="text" id="municipio" name="municipio" value="<?php echo $mun;?>"   >
        <br><br>
        <input type="submit" onclick="alert(Espera tu registro esta siendo procesado presiona aceptar!')" value="Actualizar Registro" id="btnSend" ><br><br>
 </form>		
<h2><a href="CAMBIOSAstroCode.php">REGRESAR A CAMBIOS </a></h2>	
<h2><a href="index.php">REGRESAR A MENU PRINCIPAL </a></h2>	
</body> 
</html>
