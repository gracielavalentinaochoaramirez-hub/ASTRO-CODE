<!DOCTYPE html>
	<head>
	<title>PROGRAMA DE BAJAS DE UN REGISTRO EN  BD HehidiSQL</title>
	<meta charset="utf-8">
	</head>
	<body>
<style>
	body {
		background-color: RGBA(187,143,206);
	}
</style>
<form   action="DatosBAJAS_AstroCode.php" method="post" enctype = "multipart/form-data" >
 <table style="text-align: left; width: 100%;" cellpadding="3" rules="rows">
 <tbody>
 	<h3> <label for="names">Ingresar id del registro que deseas borrar</label></h3>
	 <input type="text" name = "id" ><br><br>
 	  "ESTAS SEGURO DE BORRAR EL REGISTRO"  <img src="eliminar2.png"> </a>
<br><br>
	 <input type="submit"  value="SI  BORRAR " id="btnSend" >
	   <input type="reset" value="NO  BORRAR" /></td>
<h2><a href="CONSULTABAJA_AstroCode.php">DAR CLIC PARA CONSULTAR DATOS REGISTRO ANTES DE BORRAR </a></h2>   
</form>
     <?php 	
     ?>
</body> 
</html>
