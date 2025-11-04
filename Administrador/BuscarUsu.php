<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>
<?php 
session_start();
unset($_SESSION['BusNom']);
unset($_SESSION['BusApe']);
unset($_SESSION['BusUsu']);
if(isset($_POST['btnBuscar']))
{
	if($_POST['txtusuario'] != '')
	{
		$usuario = $_POST['txtusuario'];
		$_SESSION['BusUsu']=$usuario;
		header("location: Rep_Usuario.php");
	}
	else
	{
		$_SESSION['BusUsu']='';
	}
	if($_POST['txtnombre'] != '')
	{
		$nombre = $_POST['txtnombre'];
		$_SESSION['BusNom']=$nombre;
		header("location: Rep_Usuario.php");
	}
	else
	{
		$_SESSION['BusNom']='';
	}
	if($_POST['txtapellido'] != '')
	{
		$apellido = $_POST['txtapellido'];
		$_SESSION['BusApe']=$apellido;
	}
	else
	{
		$_SESSION['BusApe']='';
	}
header("location: Rep_Usuario.php");
}
?>
<body>
</body>
</html>