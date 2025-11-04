<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>
<?php
session_start();
unset($_SESSION['BusPre']);
if(isset($_POST['btnBuscar']))
{
	if($_POST['txtdesc'] == null)
	{
		$_SESSION['BusPre']='';
		header("location: EditarPregunta1.php");
	}
	else
	{
		$preg = $_POST['txtdesc'];
		$_SESSION['BusPre']=$preg;
		header("location: EditarPregunta1.php");
	}
}
?>
<body>
</body>
</html>