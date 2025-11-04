<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"><!-- InstanceBegin template="/Templates/UsuarioPHP.dwt.php" codeOutsideHTMLIsLocked="false" -->
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<!-- InstanceBeginEditable name="doctitle" -->
<title>Documento sin título</title>
<?php
session_start();
include "conexion.php";
if (empty($_SESSION['BusCant']))
{
	$cantbus = 0;
}
else
{
	$cantbus = $_SESSION['BusCant'];
}

if(empty($_SESSION['BusScore']))
{
	$scorebus = 'Desc';
}
else if ($_SESSION['BusScore'] == 'Los Mas Altos')
{
	$scorebus = 'Desc';
}
else if ($_SESSION['BusScore'] == 'Los Mas Bajos')
{
	$scorebus = 'Asc';
}
$resultado = mysql_query("select * from item order by score_total $scorebus Limit $cantbus");
	if($resultado === FALSE) {die(mysql_error());}
	
	//CREA GRAFICOS INTERACTIVOS

	include "libchart/classes/libchart.php";

	$chart = new VerticalBarChart();

	$dataSet = new XYDataSet();
	
	while($row = mysql_fetch_array($resultado))
	{
		$nom = $row['nombre_item'];
		$sco = $row['score_total'];
		$dataSet->addPoint(new Point("$nom", $sco));
	}
	
	$chart->setDataSet($dataSet);

	$chart->setTitle("Reporte de Score");
	$chart->render("Reportes/demo1.png");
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
      <h1><a href="../index.html">Museo de Instrumentos Musicales de Bolivia</a></h1>
      <h2>Sesión Inicada como <?php echo $_SESSION['usu']?></h2>
    </div>
    </td>
  </tr>
  <tr>
    <td colspan="3">
    <nav id="mainnav">
      <ul id="nav">
        <li><a href="PerfilUsu.php">Perfil</a></li>
        <li><a href="Información.php">EL Museo &raquo;</a>
        <ul>
          <li><a href="Informacion.php">Información</a></li>
          <li><a href="SalasUsu.php">Salas</a></li>
          <li><a href="Mapa.php">Mapa</a></li>
        </ul>
        </li>
        <li><a href="VisitaVirtual.php">Visita Virtual &raquo;</a>
        <ul>
          <li><a href="PlantaBaja.php">Planta Baja</a></li>
          <li><a href="PrimerPiso.php">Primer Piso</a></li>
        </ul>
        </li>
        <li><a href="Descargas.php">Descargas &raquo;</a>
        <ul>
          <li><a href="DescargaFoto.php">Fotos</a></li>
          <li><a href="DescargaAudio.php">Audio</a></li>
          <li><a href="DescargaFlash.php">Animaciones</a></li>
        </ul>
        </li>
        <li><a href="">Evaluación &raquo;</a>
        <ul>
          <li><a href="Evaluacion.php">Tomar evaluación</a></li>
          <li><a href="MisNotas.php">Mis Notas</a></li>
        </ul>
        </li>
         <li><a href="Evaluaciones.php">Guias &raquo;</a>
        <ul>
          <li><a href="GVV1.php">Recorrido Virtual</a></li>
          <li><a href="GEV1.php">Evaluaciones</a></li>
          <li><a href="GDes1.php">Descargas</a></li>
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
    <td colspan="2" class="alternate2">Mejores Notas</td>
    </tr>
  <tr>
    <td colspan="2">
    <form id="form1" name="form1" method="post" action="">
    <center>
    Dificultad
      <select name="cbxdif" id="cbxdif">
      <option>Basico</option>
      <option>Medio</option>
	  <option>Avanzado</option>
      </select>
      <input type="submit" name="btnGenerar" id="btnGenerar" value="Enviar" />
    </center>
    </form></td>
    </tr>
  <tr>
    <td width="50%">
    <table border='1'>
	<tr class="Reportes">
	<th>Id Evaluacion</th>
	<th>Dificultad</th>
	<th>Correctas</th>
	<th>Incorrectas</th>
	<th>Puntaje</th>
<!--	<th>Descripción</th>-->
	<th>Estado</th>
	</tr>
	<?php 
	while($row = mysql_fetch_array($resultado))
	{
		echo "<tr>";
		echo "<td>" . $row['id_evaluacion'] . "</td>";
		if($row['id_dificultad'] == 1)
		{
			$difi = "Basico";
		}
		else if($row['id_dificultad'] == 2)
		{
			$difi = "Medio";
		}
		else if($row['id_dificultad'] == 3)
		{
			$difi = "Avanzado";
		}
		echo "<td>" . $difi . "</td>";
		echo "<td>" . $row['cant_correctas'] . "</td>";
		echo "<td>" . $row['cant_incorrectas'] . "</td>";
		echo "<td>" . $row['puntaje'] . "</td>";
		echo "<td>" . $row['estado_evalu'] . "</td>";
		echo "</tr>";
	}
	?>
    </table>
    </td>
    <td width="50%">
    <center>
      <img alt="Vertical bars chart" src="Reportes/demo1.png" style="border: 1px solid gray;"/>
    </center>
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
