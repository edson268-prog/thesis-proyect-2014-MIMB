<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>
<?php 
session_start();

session_start();
include "conexion.php";
$id= $_SESSION['id_Usuario'];
$result = mysql_query("SELECT * FROM usuario WHERE id = '$id'");

if($result === FALSE) {
    die(mysql_error());
	}

if($row = mysql_fetch_array($result))
{
	  $niv_acc= $row["nivel_eva"];
}


if($niv_acc == "Medio")
{
	$_SESSION['id_salas']=6;
	header("location: Salas.php");
}
else if( $niv_acc == "Avanzado")
{
	$_SESSION['id_salas']=6;
	header("location: Salas.php");
}
else
{
?>
   <script languaje="javascript">
    alert("Debe ser de nivel Medio o Avanzado para ingresar");
    location.href = "PrimerPiso.php";
   </script>
<?php
}

?>
<body>
</body>
</html>