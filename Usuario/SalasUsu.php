<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"><!-- InstanceBegin template="/Templates/UsuarioPHP.dwt.php" codeOutsideHTMLIsLocked="false" -->
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<!-- InstanceBeginEditable name="doctitle" -->
<title>Documento sin título</title>
<?php
session_start();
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
	<p class="alternate2">Salas</p>
      <table width="1000" border="0" cellspacing="0" cellpadding="8">
        <tr>
          <td class="tabla"><p class="alternate2">Sala 1</p>
          <p><center><img src="../imagenes/Fotos/Salas/Sala1_1.jpg" width="300" height="225" alt="1" /></center></p></td>
          <td class="tabla"><p class="alternate2">Sala 2</p>
          <p><center><img src="../imagenes/Fotos/Salas/Sala2_1.jpg" width="300" height="225" alt="2" /></center></p></td>
          <td class="tabla"><p class="alternate2">Sala 3</p>
          <p><center><img src="../imagenes/Fotos/Salas/Sala3_1.jpg" width="300" height="225" alt="3" /></center></p></td>
        </tr>
        <tr>
          <td class="tabla"><p class="alternate2">Sala 4</p>
          <p><center><img src="../imagenes/Fotos/Salas/Sala4_1.jpg" width="300" height="225" alt="4" /></center></p></td>
          <td class="tabla"><p class="alternate2">Sala 5</p>
          <p><center><img src="../imagenes/Fotos/Salas/Sala5_1.jpg" width="300" height="225" alt="5" /></center></p></td>
          <td class="tabla"><p class="alternate2">Sala 6</p>
          <p><center><img src="../imagenes/Fotos/Salas/Sala6_1.jpg" width="300" height="225" alt="6" /></center></p></td>
        </tr>
        <tr>
          <td class="tabla"><p class="alternate2">Sala 7</p>
          <p><center><img src="../imagenes/Fotos/Salas/Sala7_1.jpg" width="300" height="225" alt="7" /></center></p></td>
          <td class="tabla"><p class="alternate2">Sala 8</p>
          <p><center><img src="../imagenes/Fotos/Salas/Sala8_1.jpg" width="300" height="225" alt="8" /></center></p></td>
          <td class="tabla"><p class="alternate2">Sala 14</p>
          <p><center><img src="../imagenes/Fotos/Salas/Sala14_1.jpg" width="300" height="225" alt="14" /></center></p></td>
        </tr>
        <tr>
          <td class="tabla"><p class="alternate2">Sala 15</p>
          <p><center><img src="../imagenes/Fotos/Salas/Sala15_1.jpg" width="300" height="225" alt="7+" /></center></p></td>
          <td class="tabla"><p class="alternate2">Sala 17</p>
          <p><center><img src="../imagenes/Fotos/Salas/Sala17_1.jpg" width="300" height="225" alt="8" /></center></p></td>
          <td class="tabla"><p class="alternate2">Teatro</p>
          <p><center><img src="../imagenes/Fotos/Salas/Teatro0.jpg" width="300" height="225" alt="14" /></center></p></td>
        </tr>
         <tr>
          <td class="tabla"><p>&nbsp;</p>
          <p>&nbsp;</p></td>
          <td class="tabla"><p class="alternate2">Mapa InstruMusicoGrafico</p>
          <p><center><img src="../imagenes/Fotos/Salas/Sala0_1.jpg" width="300" height="225" alt="8" /></center></p></td>
          <td class="tabla"><p>&nbsp;</p>
          <p>&nbsp;</p></td>
        </tr>
      </table>
      <p>&nbsp;</p>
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
