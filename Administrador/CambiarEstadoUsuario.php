<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>
<?php
session_start();
include "conexion.php";

$id_usu=$_GET["Id_usu"];
echo $id_usu;

$resultado = mysql_query("SELECT * FROM usuario where id = '$id_usu'");
if($resultado === FALSE) {die(mysql_error());}

if($row = mysql_fetch_array($resultado))	
	{
		$est = $row['estado'];
	}
//Cambiamos la consulta en base al estado del usuario	
if ($est == 'Habilitado')
{
	$sql = "UPDATE usuario SET estado = 'Deshabilitado' where id = '$id_usu'";
    mysql_query($sql);
	?>
		<script languaje="javascript">
 		alert("Usuario Deshabilitado");
  		location.href = "AdmUsuarios.php";
		</script>
	<?php 
}
else
{
	$sql = "UPDATE usuario SET estado = 'Habilitado' where id = '$id_usu'";
    mysql_query($sql);
	?>
		<script languaje="javascript">
 		alert("Usuario Habilitado");
  		location.href = "AdmUsuarios.php";
		</script>
	<?php 
}
?>
<body>
</body>
</html>