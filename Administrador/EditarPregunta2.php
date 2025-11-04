<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"><!-- InstanceBegin template="/Templates/AdministradorPHP.dwt.php" codeOutsideHTMLIsLocked="false" --><head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<!-- InstanceBeginEditable name="doctitle" -->
<title>Documento sin título</title>
<?php
session_start();
include "conexion.php";

//Consultas para cargar los comboboxs
$resultado3 = mysql_query("select * from dificultad");
if($resultado3 === FALSE) {die(mysql_error());}

$resultado4 = mysql_query("select * from categoria");
if($resultado4 === FALSE) {die(mysql_error());}

$id=$_GET["Id"];
$resultado = mysql_query("SELECT * FROM pregunta where id_pregunta = '$id'");
$_SESSION['Id_Preg'] = $id;
if($resultado === FALSE) {die(mysql_error());}

if($row = mysql_fetch_array($resultado))
{
	$desc=$row['descripcion'];
	$r1=$row['resp_1'];
	$r2=$row['resp_2'];
	$r3=$row['resp_3'];
	$r4=$row['resp_4'];
}

$resultado1 = mysql_query("SELECT * FROM dificultad");
if($resultado1 === FALSE) {die(mysql_error());}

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
    <table width="1000" border="1">
          <tr>
            <td class="alternate2">Crea Pregunta</td>
          </tr>
          <tr>
            <td><form action="EditarPregunta.php" method="post" enctype="multipart/form-data" name="form1" id="form1">
              <table width="200" border="1">
                <tr>
                  <td>Dificultad :
                    <select name="lmdificultad" id="lmdificultad">
                      <option>Seleccione una opción...</option>
                      <?php 
                    while($row3 = mysql_fetch_array($resultado3))
                    {
                    echo"<option>".$row3['nivel_dificultad']."</option>";
                    }
                  ?>
                  </select></td>
                  <td>Categoria :
                    <select name="lmcategoria" id="lmcategoria">
                      <option>Seleccione una opción...</option>
                      <?php 
                    while($row4 = mysql_fetch_array($resultado4))
                    {
                    echo"<option>".$row4['nombre_categoria']."</option>";
                    }
                  ?>
                  </select></td>
                </tr>
                <tr>
                  <td colspan="2">Descripción
                    <label for="txtdesc2"></label>
                  <textarea name="txtdesc" cols="60" id="txtdesc2"><?php echo $desc?></textarea></td>
                </tr>
                <tr>
                  <td>Respuesta 1 :
                    <label for="txtresp2"></label>
                  <input name="txtresp1" type="text" id="txtresp2" value=<?php echo $r1?> size="40" /></td>
                  <td>Respuesta 2 :
                  <input name="txtresp2" type="text" id="txtresp2" value=<?php echo $r2?> size="40" /></td>
                </tr>
                <tr>
                  <td>Respuesta 3 :
                  <input name="txtresp3" type="text" id="txtresp3" value=<?php echo $r3?> size="40" /></td>
                  <td>Respuesta 4 :
                  <input name="txtresp4" type="text" id="txtresp4" value=<?php echo $r4?> size="40" /></td>
                </tr>
                <tr>
                  <td>Respuesta Correcta
                    <label for="lmcorrecta"></label>
                    <select name="lmcorrecta" id="lmcorrecta">
                      <option>Elija una respuesta</option>
                      <option>Respuesta 1</option>
                      <option>Respuesta 2</option>
                      <option>Respuesta 3</option>
                      <option>Respuesta 4</option>
                  </select></td>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td><input type="submit" name="btnRegistrar" id="btnRegistrar" value="Registrar" /></td>
                </tr>
              </table>
            </form></td>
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
