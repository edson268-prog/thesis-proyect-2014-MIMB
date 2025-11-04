<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>
<?php  
include "conexion.php";  
//iniciamos session para el uso de variables session
session_start();

$total = "";
$id_usu = $_SESSION['id_Usuario'];
$corr=rand(1,5);
//Se calcula el puntaje de la evaluacion en una escala de 100
if($corr == 5)
{
	$punt = 100;
}
else 
{
	$punt = $corr * 20;
}

//Obtenemos el estado de la Evaluacion
if($punt > 51)
{
	$est = "Aprobado";
}
else
{
	$est = "Reprobado";
}

//Calculamos las preguntas incorrectas
$inc = 5 - $corr;

/*if(isset($_POST['btnCorregir']))//para saber si el botón corregir fue presionado. 
{ */
    $sql = "INSERT INTO evaluacion(id_usuario,id_dificultad,cant_correctas,cant_incorrectas,puntaje,estado_evalu) VALUES ('$id_usu',1, '$corr', '$inc', '$punt', '$est')";//Se insertan los datos a la base de datos.
    mysql_query($sql); 
	?>
	<script languaje="javascript">
	alert("Evaluacion Registrada exitosamente");
	location.href = "Evaluacion.php";
	 </script>
	<?php
/*}*/
?> 
<body>
</body>
</html>