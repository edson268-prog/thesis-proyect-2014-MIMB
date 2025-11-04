<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>
<?php 
session_start();
unset($_SESSION['BusScore']);
unset($_SESSION['BusCant']);

if(isset($_POST['btnBuscar']))
{
	if($_POST['txtcantidad'] != '')
	{
		$cant= $_POST['txtcantidad'];
		$_SESSION['BusCant']=$cant;
	}
	else
	{
		$_SESSION['BusCant']=2;
	}
	if($_POST['menuscore'] != '')
	{
		$score= $_POST['menuscore'];
		$_SESSION['BusScore']=$score;
	}
	else
	{
		$_SESSION['BusScore']='';
	}
header("location: Rep_Rank.php");
}
?>
<body>
</body>
</html>