<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"><!-- InstanceBegin template="/Templates/AdministradorPHP.dwt.php" codeOutsideHTMLIsLocked="false" --><head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<!-- InstanceBeginEditable name="doctitle" -->
<title>Documento sin título</title>
<?php
session_start();
include "conexion.php";
//Verificar que la variable session no este vacia
if (empty($_SESSION['nomusu']))
{
	$_SESSION['nomusu'] = '';
	$usuario = '';
}
else
{
	$usuario = $_SESSION['nomusu'];
}
if (empty($_SESSION['BusEstado']))
{
	$_SESSION['BusEstado'] = '';
	$estadobus = '';
}
//Extraer el estado del usuario

if ($_SESSION['BusEstado'] == 'Habilitado')
{
	$estadobus = 'Habilitado';
	$accion = 'Deshabilitar';
}
else if ($_SESSION['BusEstado'] == 'Deshabilitado')
{
	$estadobus = 'Deshabilitado';
	$accion = 'Habilitar';
}

$resultado = mysql_query("SELECT * FROM usuario where estado = '$estadobus' and usuario like '%$usuario%'");
	if($resultado === FALSE) {die(mysql_error());}
?>
<!-- InstanceEndEditable -->
<!-- InstanceBeginEditable name="head" -->
<!-- InstanceEndEditable -->

<meta content="IE=Edge" http-equiv="X-UA-Compatible">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="http://fonts.googleapis.com/css?family=Muli" rel="stylesheet" type="text/css">
<link href="http://fonts.googleapis.com/css?family=Open+Sans+Condensed:300" rel="stylesheet" type="text/css">
<link href="../css/default.css" rel="stylesheet" type="text/css" media="screen">
<!--[if lt IE 9]>
<script>
      document.createElement('header');
      document.createElement('nav');
      document.createElement('section');
      document.createElement('article');
      document.createElement('aside');
      document.createElement('footer');
   </script>
<link href="../css/ie.css" rel="stylesheet" type="text/css" media="screen">
<![endif]-->
<link href="../css/lightbox.css" media="screen" rel="stylesheet" type="text/css">
<style type="text/css">
body,td,th {
	font-family: Muli, Verdana, Verdana, Geneva, sans-serif;
}
body {
	background-image: url(../imagenes/fondo.jpg);
}
.pie {
	font-family: "Bell MT";
	color: #FFF;
	text-align: center;
}
</style>
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script>
<script src="../javascripts/lightbox.js" type="text/javascript"></script>
<script src="../javascripts/menu.js" type="text/javascript"></script>
<script src="../javascripts/tabbedcontent.js" type="text/javascript"></script>

</head>

<body>
<table width="1000" border="0" cellspacing="0" cellpadding="8">
  <tr>
    <td colspan="3">
    <div id="logo">
      <h1><a href="../index.html">Museo de Instrumetos Musicales de Bolivia</a></h1>
      <h2>Sesión Inicada como <?php echo $_SESSION['usu']?></h2>
    </div>
    </td>
  </tr>
  <tr>
    <td colspan="3">
    <nav id="mainnav">
      <ul id="nav">
        <li><a href="PerfilAdm.php">Perfil</a></li>
        <li><a>Reportes</a>
        <ul>
          <li><a href="Rep_Usuario.php">Usuarios</a></li>
          <li><a href="Rep_Rank.php">Rankings</a></li>
          <li><a href="Rep_Notas.php">Notas</a></li>
          <li><a href="Rep_Item.php">Items</a></li>
        </ul>
        </li>
        <li><a>Preguntas</a>
        <ul>
          <li><a href="CreaPregunta.php">Crear</a></li>
          <li><a href="EditarPregunta1.php">Editar</a></li>
        </ul>
        </li>
        <li><a>Rankings &raquo;</a>
        <ul>
          <li><a href="Rank1.php">Instrumentos</a></li>
          <li><a href="Rank2.php">Esculturas</a></li>
          <li><a href="Rank3.php">Cuadros</a></li>
        </ul>
        </li>
        <li><a>Usuarios &raquo;</a>
        <ul>
          <li><a href="AdmUsuarios.php">Administrar Usuarios</a></li>
          <li><a href="CreaAdministrador.php">Crear Administrador</a></li>
        </ul>
        </li>
        <li><a href="../CerrarSesion.php">Salir</a></li>
        </li>
      </ul>
    </nav>
    </td>
  </tr>
  <tr>
    <td colspan="3"><!-- InstanceBeginEditable name="Contenido" -->
    <table width="1000" border="0" cellspacing="0" cellpadding="8">
  <tr>
    <td class="alternate2">Inhabilitar Usuario</td>
    </tr>
  <tr>
    <td><form id="form1" name="form1" method="post" action="BuscarRegUsu.php">
      <table width="1000" border="0" cellspacing="0" cellpadding="8">
        <tr>
          <td>Nombre de Usuario: 
            <input type="text" name="txtusuario" id="txtusuario" /> 
            de estado 
            <select name="lmestado" id="lmestado">
              <option>Habilitado</option>
              <option>Deshabilitado</option>
            </select></td>
          <td><input type="submit" name="btnBuscar" id="btnBuscar" value="Buscar" /></td>
        </tr>
      </table>
    </form></td>
    </tr>
  <tr>
    <td>
	<table border='1'>
	<tr class="Reportes">
	<th>Id</th>
	<th>Nombre</th>
	<th>Apellidos</th>
	<th>Usuario</th>
	<th>Email</th>
	<th>Estado</th>
    <th><?php echo $accion?></th>
	</tr>
    <?php 

	while($row = mysql_fetch_array($resultado))
	
	{
		echo "<tr>";
		echo "<td>" . $row['id'] . "</td>";
		echo "<td>" . $row['nombre'] . "</td>";
		echo "<td>" . $row['apellidos'] . "</td>";
		echo "<td>" . $row['usuario'] . "</td>";
		echo "<td>" . $row['email'] . "</td>";
		echo "<td>" . $row['estado'] . "</td>";
		echo "<td><center><a href = 'CambiarEstadoUsuario.php?Id_usu=".$row['id']."'>$accion</a></center></td>";
		echo "</tr>";
	}
	?>

    </table>
    </td>
    </tr>
</table>

    <!-- InstanceEndEditable --></td>
  </tr>
  <td width="50%" bgcolor="#666666"><p class="Pie">Contactanos</p>
    <p class="menu1">Ubicación : Ciudad de La Paz<br />
      Altura : 3640 m.s.n.m<br />
      Direccion : c. Apolinar Jaén # 711<br />
    Telefono : (591-2) 2408177 </p></td>
    <td width="50%" bgcolor="#666666"><p class="Pie">Horarios</p>
    <p class="menu1">Lunes a Domingos<br />
      09:30 a 18:30<br />
      Costo<br />
    5 Bs</p></td>
  <tr>
    <td colspan="3" bgcolor="#333333" class="pie">Museo Nacional de Instrumentos Musicales de Bolivia| Derechos reservados</td>
  </tr>
</table>
</body>
<!-- InstanceEnd --></html>
