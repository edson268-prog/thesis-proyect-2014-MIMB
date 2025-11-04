<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>
<?php
/****************************************
**establecemos conexion con el servidor.

/*caturamos nuestros datos que fueron enviados desde el formulario mediante el metodo POST
**y los almacenamos en variables.*/
session_start();
include "conexion.php";  
if (isset($_REQUEST['usuario'])) {
$usuario = $_POST['usuario'];
} else {
$usuario = "";
}

if (isset($_POST['pass'])) 
{
$password =$_POST['pass'];
$salt = '$bgr$/';
$passenc = sha1(md5($salt . $password));
//$pass = md5($password);
} 
else
{
$password = "";
}
//$password =$_POST["pass"];
/*Consulta de mysql con la que indicamos que necesitamos que seleccione
**solo los campos que tenga como nombre_administrador el que el formulario
**le ha enviado*/

//Validamos si el nombre del usuario si es existe en la base de datos o es correcto
$result = mysql_query("SELECT * FROM usuario WHERE usuario = '$usuario'");

if($result === FALSE) {
    die(mysql_error());
	}

if($row = mysql_fetch_array($result))
{     
//Si el usuario es correcto ahora validamos su contraseña

 if($row["pass"] == $passenc)
 { 
	  //Almacenamos el nombre de usuario en una variable de sesión usuario
	  $_SESSION['usu']=$usuario;
	  $_SESSION['id_Usuario']=$row["id"];  
	  $_SESSION['niv_ap']=$row["nivel_eva"]; 
	  $_SESSION['nom']=$row["nombre"];
	  $_SESSION['ape']=$row["apellidos"]; 
	  $_SESSION['email']=$row["email"];     	 
	  //Redireccionamos a la pagina: index.php
	  if($row["nivel"] == "Usuario")
	  {
			header("location: Usuario/PerfilUsu.php"); 
	  }
	  else
	  {
			$_SESSION['adm']=$usuario;
			header("location: Administrador/PerfilAdm.php"); 
	  }
 }
 else
 {
  //En caso que la contraseña sea incorrecta enviamos un msj y redireccionamos a login.php
?>
   <script languaje="javascript">
    alert("Contraseña Incorrecta");
    location.href = "Login.html";
   </script>
<?php
 }
}
else
{
 //en caso que el nombre de administrador es incorrecto enviamos un msj y redireccionamos a login.php
?>
 <script languaje="javascript">
  alert("El nombre de usuario es incorrecto!");
  location.href = "Login.html";
 </script>
<?php
}
//Mysql_free_result() se usa para liberar la memoria empleada al realizar una consulta
mysql_free_result($result);
/*Mysql_close() se usa para cerrar la conexión a la Base de datos y es 
**necesario hacerlo para no sobrecargar al servidor, bueno en el caso de
**programar una aplicación que tendrá muchas visitas ;) .*/
mysql_close();
?>
<body>
</body>
</html>