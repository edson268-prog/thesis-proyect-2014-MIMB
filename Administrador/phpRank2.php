<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>
<?php 
session_start();
unset($_SESSION['BusCant']);
unset($_SESSION['BusValor']);
unset($_SESSION['BusTipo']);

if(isset($_POST['btnBuscar']))
{
	if($_POST['txtcant'] != '')
	{
		$cant = $_POST['txtcant'];
		$_SESSION['BusCant']=$cant;
	}
	else
	{
		$_SESSION['BusCant']='';
	}
	if($_POST['lmvalor'] != '')
	{
		$val= $_POST['lmvalor'];
		$_SESSION['BusValor']=$val;
	}
	else
	{
		$_SESSION['BusValor']='';
	}
	if($_POST['lmtipo'] != '')
	{
		$tipo = $_POST['lmtipo'];
		$_SESSION['BusTipo']=$tipo;
	}
	else
	{
		$_SESSION['BusTipo']='';
	}
header("location: Rank2.php");
}
?>
<body>
</body>
</html>