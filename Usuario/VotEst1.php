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

$id_usu = $_SESSION['id_Usuario'];
$id_it = $_SESSION['id_item_vot'];
$fecha = date("l F d-m-Y H:i:s"); 

$sql = "INSERT INTO votaciones(id_item,id_usuario,fecha,score) VALUES ('$id_it', '$id_usu', '$fecha', 1)";//Se insertan los datos a la base de datos.
mysql_query($sql);
?>
<script languaje="javascript">
alert("Votacion Registrada exitosamente !!Muchas Gracias!!");
location.href = "Vitrina.php";
 </script>
 
<body>
</body>
</html>