<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>
<?php
/****************************************
**establecemos conexion con el servidor.
**nombre del servidor: localhost.
**Nombre de usuario: root.
**Contraseña de usuario: root.
**Si la conexion fallara mandamos un msj 'ha fallado la conexion'**/
//mysql_connect('localhost','root','12345')or die ('Ha fallado la conexión: '.mysql_error());
/*Luego hacemos la conexión a la base de datos. 
**De igual manera mandamos un msj si hay algun error*/
//mysql_select_db('mimb')or die ('Error al seleccionar la Base de Datos: '.mysql_error());

include "conexion.php";  

/*caturamos nuestros datos que fueron enviados desde el formulario mediante el metodo POST
**y los almacenamos en variables.*/
//$usuario = $_POST["usuario"];   
//$password =md5($_POST["pass"]);

if (isset($_POST['usuario'])) {
$usuario = $_POST['usuario'];
} else {
$usuario = "";
}

if (isset($_POST['password'])) 
{
$password =md5($_POST['password']);
} else {
$password = "";
}

//$password =$_POST["pass"];
/*Consulta de mysql con la que indicamos que necesitamos que seleccione
**solo los campos que tenga como nombre_administrador el que el formulario
**le ha enviado*/
$result = mysql_query("SELECT * FROM usuario WHERE usuario = '$usuario'");

//Validamos si el nombre del administrador existe en la base de datos o es correcto
if($row = mysql_fetch_array($result)>0)
{     
//Si el usuario es correcto ahora validamos su contraseña

 if($row["pass"] == $password)
 {
//	 echo "ok" ;
  //Creamos sesión
  session_start();  
  //Almacenamos el nombre de usuario en una variable de sesión usuario
  $_SESSION['usuario'] = $usuario;   
  	 
 }
}
if (isset($_SESSION['usuario'])) {
$usuario = $_SESSION['usuario'];
} else {
$usuario = "";
}
echo $usuario."tttttttttttttt";
 ?>
<body>
</body>
</html>