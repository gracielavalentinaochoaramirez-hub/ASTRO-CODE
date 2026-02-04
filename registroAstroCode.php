<!DOCTYPE html>
	<head>
		<title>Registro AstroCode</title>
		<meta charset="utf-8">
	</head>
	<body>
		
<style>
	body {
	     background-color: RGBA(187,143,206);
	}
</style>
<img src="AstroCode.png" width="300" height="300">
<form name="formularioDatos" method="post" action="DatosConexionRegistro.php"

 <table style="text-align: left; width: 100%;" cellpadding="3" rules="rows">
 <tbody>
    <h1> Registro AstroCode </h1>
      <label for="names">Escribe tu numero de registro</label>
     <input type="text" id="names" name="id" ></label><br><br>	
    <label for="names">Escribe tu nombre</label>
     <input type="text" id="names" name="nombre" ></label><br><br>
	 <label for="names">Escribe tu fecha de nacimiento</label>
     <input type="text" id="names" name="fnac" ></label><br><br>
	 <label for="names">Escribe tu hora de nacimiento</label>
     <input type="text" id="names" name="hnac" ></label><br><br>
	 <td> Selecciona tu estado: </td><br/><br/>
	 <td><select name="estado" id="estado"><br/><br/>
	 <option selected="selected"></option>
	 <option> Aguascalientes</option>
	 <option> Baja California</option>
	 <option> Baja California Sur</option>
	 <option> Campeche</option>
	 <option> Chiapas</option>
	 <option> Chihuahua</option>
	 <option> Coahuila</option>
	 <option> Colima</option>
	 <option> Durango</option>
	 <option> Guanajuato</option>
	 <option> Guerrero</option>
	 <option> Hidalgo</option>
	 <option> Jalisco</option>
	 <option> México</option>
	 <option> Michoacán</option>
	 <option> Morelos</option>
	 <option> Nayarit</option>
	 <option> Nuevo León</option>
	 <option> Oaxaca</option>
	 <option> Puebla</option>
	 <option> Querétaro</option>
	 <option> Quintana Roo</option>
	 <option> San Luis Potosí</option>
	 <option> Sinaloa</option>
	 <option> Sonora</option>
	 <option> Tabasco</option>
	 <option> Tamaulipas</option>
	 <option> Tlaxcala</option>
	 <option> Veracruz</option>
	 <option> Yucatán</option>
	 <option> Zacatecas</option>
	 <option> Ciudad de México</option>
	 </select></td>
	 <br/><br/>
	 <label for="names">Escribe tu municipio de nacimiento</label>
     <input type="text" id="names" name="municipio" ></label>	
	 <br/><br/>
	  <td>Buscas saber sobre:</td>
	 <br/>
<td><label><input type="radio" name="consultar" id="carta_natal" value="Carta Natal" /> 
      Carta Natal</label><br />
     <label><input type="radio" name="consultar" id="compatibilidad" value="Compatibilidad " /> 
      Compatibilidad</label><br />
     <label><input type="radio" name="consultar" id="elementos" value="Elementos" /> 
      Los 4 elementos</label></td> <br/>
	  <label><input type="radio" name="consultar" id="planetas" value="Planetas" /> 
      Planetas</label></td><br/>
	<label><input type="radio" name="consultar" id="modalidades" value="Modalidades" /> 
      Modalidades(Cualidades)</label></td> 
    <br/> <br/>
	 <input type="reset" value="Restablecer" /></td>
	 <input type="submit"  value="Guardar Registro" id="btnSend" >
</form>
	
 <?php 	
	//Registro para quienes vayan a ingresar a la pagina de AstroCode
	?>
	</body> 
</html>