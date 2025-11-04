<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>
<?php
include "conexion.php";
session_start();
$resultado = mysql_query("SELECT * FROM usuario");
if($resultado === FALSE) {die(mysql_error());}

echo "<table border='1'>
<tr>
<th>Id</th>
<th>Nombre</th>
<th>Usuario</th>
</tr>";

while($row = mysql_fetch_array($resultado))
{
echo "<tr>";
echo "<td>" . $row['id'] . "</td>";
echo "<td>" . $row['nombre'] . "</td>";
echo "<td>" . $row['usuario'] . "</td>";
echo "</tr>";
}
echo "</table>";
?>
<body>
</body>
</html>