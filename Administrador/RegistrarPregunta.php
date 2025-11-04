<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>
<?php
session_start();
include("conexion.php");
if(isset($_POST['btnRegistrar']))
{
	//verificar si los campos estan llenados
	if($_POST['lmdificultad'] == 'Seleccione una opción...' or $_POST['lmcategoria'] == 'Seleccione una opción...' or $_POST['txtdesc'] == '' or $_POST[	'txtresp1'] == '' or $_POST['txtresp2'] == '' or $_POST['txtresp3'] == '' or $_POST['txtresp4'] = '' or $_POST['lmcorrecta'] == 'Elija una respuesta') 
    { 
		?>
 				<script languaje="javascript">
 				alert("Pro favor llene todos los campos.");
  				location.href = "CreaPregunta.php";
				 </script>
		<?php //Si los campos están vacíos muestra el siguiente mensaje, caso contrario sigue el siguiente codigo. 
    } 
	else
	{
		//Extrer el id de la dificultad
		$difi = $_POST['lmdificultad'];
		$resultado = mysql_query("SELECT * FROM  dificultad where nivel_dificultad = '$difi'");
		if($resultado === FALSE) {die(mysql_error());}
		if($row = mysql_fetch_array($resultado))
		{
			$iddifi = $row['id_dificultad'];
		}
		//Estraer el id de la categoria
		$cate = $_POST['lmcategoria'];
		$resultado1 = mysql_query("SELECT * FROM  categoria where nombre_categoria = '$cate'");
		if($resultado1 === FALSE) {die(mysql_error());}
		if($row1 = mysql_fetch_array($resultado1))
		{
			$idcate = $row1['id_categoria'];
		}
		
		if((isset($_REQUEST['chbMultimedia'])))//Verifica si el checkbox esta marcado
            { 
				//Si esta marcado registrará con url del archivo multimedia multimedia
                ?>
 				<script languaje="javascript">
 				alert("Pregunta Multimedia Registrada exitosamente ");
  				location.href = "CreaPregunta.php";
				 </script>
				<?php 
            } 
            else 
            { 
			  //Si no esta marcado registrará sin url multimedia
			  $desc = $_POST['txtdesc']; 
              $r1 = $_POST['txtresp1']; 
			  $r2 = $_POST['txtresp2']; 
			  $r3 = $_POST['txtresp3']; 
			  $r4 = $_POST['txtresp4']; 
			  if ($_POST['lmcorrecta'] == 'Respuesta 1')
			  $rc = $r1;
			  if ($_POST['lmcorrecta'] == 'Respuesta 2')
			  $rc = $r2;
			  if ($_POST['lmcorrecta'] == 'Respuesta 3')
			  $rc = $r3;
			  if ($_POST['lmcorrecta'] == 'Respuesta 4')
			  $rc = $r4;
              $sql = "INSERT INTO pregunta(id_dificultad,id_categoria,descripcion,resp_1,resp_2,resp_3,resp_4,resp_correcta,tipo) VALUES ('$iddifi','$idcate', '$desc', '$r1', '$r2', '$r3', '$r4', '$rc', 'Teorico')";//Se insertan los datos a la base de datos y el usuario ya fue registrado con exito.
                mysql_query($sql); 
                ?>
 				<script languaje="javascript">
 				alert("Pregunta Teorica Registrada exitosamente");
  				location.href = "CreaPregunta.php";
				 </script>
				<?php
            }
		
	}
}
?>
<body>
</body>
</html>