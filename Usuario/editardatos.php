<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>
<?php
session_start();
include "conexion.php";

$id_usu = $_SESSION['id_Usuario'];

$resultado = mysql_query("SELECT * FROM usuario where id = '$id_usu'");
if($resultado === FALSE) {die(mysql_error());}

if($row = mysql_fetch_array($resultado))
{
	$nom_usu = $row["usuario"]; 
	$pass =  $row["pass"];    
}

if(isset($_POST['btnGuardar']))
{
	//verificar si los campos estan llenados
	if($_POST['txtusuario'] == '' or $_POST['txtcontant'] == '' or $_POST['contnue'] == '') 
    { 
		?>
 				<script languaje="javascript">
 				alert("Por favor llene todos los campos.");
  				location.href = "Mod_Datos_Usu.php";
				 </script>
		<?php //Si los campos están vacíos muestra el siguiente mensaje, caso contrario sigue el siguiente codigo. 
    } 
	else
	{
		$salt = '$bgr$/';
		$passant = $_POST['txtcontant'];
		$passenc = sha1(md5($salt . $passant));
		if ($pass != $passenc)
		{
			?>
 				<script languaje="javascript">
 				alert("Contraseña Incorrecta.");
  				location.href = "Mod_Datos_Usu.php";
				 </script>
			<?php 
		}
		else
		{
			//Si no esta marcado registrará sin url multimedia
		$usu = $_POST['txtusuario']; 
		$c1 = $_POST['contnue']; 
		$passenc1 = sha1(md5($salt . $c1));
        $sql = "UPDATE usuario SET usuario = '$usu' ,pass = '$passenc1' where id = '$id_usu'";//Se insertan los datos a la base de datos y el usuario ya fue registrado con exito.
        mysql_query($sql); 
		$_SESSION['usu']=$usu;  
		?>
		<script languaje="javascript">
 		alert("Datos Modificados exitosamente");
  		location.href = "PerfilUsu.php";
		</script>
		<?php	
		}
		
	}
}

?>
<body>
</body>
</html>