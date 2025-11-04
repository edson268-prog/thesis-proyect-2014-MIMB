<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>

<?php
//incluimos procedimiento de conexion
include "conexion.php";
//iniciamos session para el uso de variables session
session_start();

$id_item=$_GET["Id_It"];
$_SESSION['id_item_vot']=$id_item;
//Id de Session del Usuario
$Usu = $_SESSION['id_Usuario'];

$consulta_vot = mysql_query("SELECT * FROM votaciones WHERE id_item = '$id_item' and id_usuario = '$Usu'");
if($consulta_vot === FALSE) {die(mysql_error());}

$numres = mysql_num_rows($consulta_vot);
/*echo $numres;*/

if($numres == 0)
{
	header("location: Item2.php");
}
else
{
	header("location: ItemNoVotacion2.php");
}
?>

<body>
</body>
</html>