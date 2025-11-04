<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>
<?php  
include "conexion.php";  

if(isset($_POST['btnregistrar']))//para saber si el botón registrar fue presionado. 
{ 
    if($_POST['nombre'] == '' or $_POST['apellidos'] == '' or $_POST['usuario'] == '' or $_POST['pass1'] == '' or $_POST['pass2'] == '' or $_POST['email'] == '') 
    { 
		?>
 				<script languaje="javascript">
 				alert("Pro favor llene todos los campos.");
  				location.href = "Registro.html";
				 </script>
		<?php //Si los campos están vacíos muestra el siguiente mensaje, caso contrario sigue el siguiente codigo. 
    } 
    else 
    { 
        $sql = 'SELECT * FROM usuario'; 
        $rec = mysql_query($sql); 
        $verificar_usuario = 0;
		//Creamos la variable $verificar_usuario que empieza con el valor 0 y si la condición que verifica el usuario(abajo), entonces la variable toma el valor de 1 que quiere decir que ya existe ese nombre de usuario por lo tanto no se puede registrar 
  
        while($result = mysql_fetch_array($rec)) 
        { 
            if($result['usuario'] == $_POST['usuario']) //Esta condición verifica si ya existe el usuario 
            { 
                $verificar_usuario = 1; 
            } 
        } 
  
        if($verificar_usuario == 0) 
        { 
            if($_POST['pass1'] == $_POST['pass2'])//Si los campos son iguales, continua el registro y caso contrario saldrá un mensaje de error. 
            { 
              $nom = $_POST['nombre']; 
              $ape = $_POST['apellidos']; 
			  $usu = $_POST['usuario']; 
			  $pass = $_POST['pass1']; 
			  $salt = '$bgr$/';
			  $passenc = sha1(md5($salt . $pass));
			  //echo	$passenc = md5($pass);
			  echo $email = $_POST['email']; 
                $sql = "INSERT INTO usuario (nombre,apellidos,usuario,pass, email, estado, nivel, nivel_eva) VALUES ('$nom','$ape', '$usu', '$passenc', '$email', 'Habilitado', 'Usuario', 'Basico')";//Se insertan los datos a la base de datos y el usuario ya fue registrado con exito. 
                mysql_query($sql); 
  
                ?>
 				<script languaje="javascript">
 				alert("Usted se registro correctamente");
  				location.href = "Registro.html";
				 </script>
				<?php 
            } 
            else 
            { 
                ?>
 				<script languaje="javascript">
 				alert("Las claves no son iguales, intente nuevamente.");
  				location.href = "Registro.html";
				 </script>
				<?php
            } 
        } 
        else 
        { 
			?>
 				<script languaje="javascript">
 				alert("Este usuario ya ha sido registrado anteriormente.");
  				location.href = "Registro.html";
				 </script>
				<?php
        } 
    } 
}?> 
<body>
</body>
</html>