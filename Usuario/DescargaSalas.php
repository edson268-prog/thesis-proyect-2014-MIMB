<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>
<? 
//obtiene el nombre del archivo a descargar pasado por 'url' 
$file = $_GET["Salas.zip"]; 
//seencuentra en el directorio 'export/' en el servidor 
$url = "Descargas/".$file; 

header ("Content-Disposition: attachment; filename=".$file.";" ); 
header ("Content-Type: application/force-download"); 
readfile($url); 
exit; 
?> 
<body>
</body>
</html>