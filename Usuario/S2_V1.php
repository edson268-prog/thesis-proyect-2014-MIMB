<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>
<?php
session_start();
$idsala = 2;

$_SESSION['id_sala']=$idsala;
$_SESSION['id_vitrina']=1;

header("location: Vitrina.php");
?>
<body>
</body>
</html>