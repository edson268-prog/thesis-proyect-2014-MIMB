
   <?php

$link = mysql_connect("localhost", "root", "");

mysql_select_db("mimb", $link);

$sql = "INSERT INTO usuario (nombre,apellidos,usuario,contrasena, email, estado, puntos, nivel, nivel_eva) VALUES ('bbbbnom','ape', 'usu', 'passenc', 'email', 'habilitado', 0, 'usuario', 'Basico')";//Se insertan los datos a la base de datos y el usuario ya fue registrado con exito. 
                mysql_query($sql) or die ("Error de  en la BD: ". mysql_error());

//mysql_close($link); // Cerramos la conexion con la base de datos

?>