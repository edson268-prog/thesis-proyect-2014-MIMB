<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>
<?php 
session_start();
unset($_SESSION['nomusu']);
unset($_SESSION['Busestado']);
if(isset($_POST['btnBuscar']))
{
	if($_POST['txtusuario'] != '')
	{
		$usu= $_POST['txtusuario'];
		$_SESSION['nomusu']=$usu;
	}
	else
	{
		$_SESSION['nomusu']='';
	}
	if($_POST['lmestado'] != '')
	{
		$estado= $_POST['lmestado'];
		$_SESSION['BusEstado']=$estado;
	}
	else
	{
		$_SESSION['BusEstado']='';
	}
header("location: AdmUsuarios.php");
}
?>
<body>
</body>
</html>