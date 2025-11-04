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
    if($_POST['txtnombre'] == '' or $_POST['txtapellidos'] == '' or $_POST['txtusuario'] == '' or $_POST['txtemail'] == '' or $_POST['txtpass'] == '' or $_POST['txtpass2'] == '') 
    { 
		?>
 				<script languaje="javascript">
 				alert("Por favor llene todos los campos.");
  				location.href = "CreaAdministrador.php";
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
            if($result['usuario'] == $_POST['txtusuario']) //Esta condición verifica si ya existe el usuario 
            { 
                $verificar_usuario = 1; 
            } 
        } 
  
        if($verificar_usuario == 0) 
        { 
            if($_POST['txtpass'] == $_POST['txtpass2'])//Si los campos son iguales, continua el registro y caso contrario saldrá un mensaje de error. 
            { 
              $nom = $_POST['txtnombre']; 
              $ape = $_POST['txtapellidos']; 
			  $usu = $_POST['txtusuario']; 
			  $pass = $_POST['txtpass']; 
			  $salt = '$bgr$/';
			  $passenc = sha1(md5($salt . $pass));
			  $email = $_POST['txtemail']; 
              $sql = "INSERT INTO usuario (nombre,apellidos,usuario,pass, email, estado, nivel, nivel_eva) VALUES ('$nom','$ape', '$usu', '$passenc', '$email', 'Habilitado', 'Administrador', 'Basico')";//Se insertan los datos a la base de datos y el usuario ya fue registrado con exito. 
                mysql_query($sql); 
  
                ?>
 				<script languaje="javascript">
 				alert("Registro de administrador creado correctamente");
  				location.href = "CreaAdministrador.php";
				 </script>
				<?php 
            } 
            else 
            { 
                ?>
 				<script languaje="javascript">
 				alert("Las claves no son iguales, intente nuevamente.");
  				location.href = "CreaAdministrador.php";
				 </script>
				<?php
            } 
        } 
        else 
        { 
			?>
 				<script languaje="javascript">
 				alert("Este usuario ya ha sido registrado anteriormente.");
  				location.href = "CreaAdministrador.php";
				 </script>
				<?php
        } 
    } 
}?>
<body>
</body>
</html>