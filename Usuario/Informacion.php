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
<style type="text/css"></style>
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
    <td colspan="3"><!-- InstanceBeginEditable name="Contenido" -->Contenido
      <table width="1000" border="0" cellspacing="0" cellpadding="8">
        <tr>
          <td colspan="3" class="alternate2">Museo de Instrumentos Musicales de Bolivia</td>
        </tr>
        <tr>
          <td height="548" colspan="2"><h1><img src="../imagenes/Para Interfaz/c291d4d8-fe08-4ab9-be31-94163ec44b74_m.JPG" alt="" width="460" height="356" class="imageleft-border" />El Museo</h1>
            <p class="just">Fundado en 1962 por el Maestro del Charango Ernesto Cavour, el Museo de instrumentos Musicales de Bolivia, cuenta hoy con una muestra de más de 2500 instrumentos musicales,  repartidos en 6 salas de una casona colonial ubicada en la Calle Jaén de la ciudad de La Paz, Bolivia.</p>
            <p><span class="just">Dentro de la riqueza de este Museo se encuentran piezas prehispánicas, testimonio de la rica actividad musical y cultural de los pueblos que poblaron Bolivia. Posee una colección vasta de cordófonos, aerófonos, membranofonos, ideófonos, hidrófonos y mixtófonos;  los últimos dos órdenes corresponden a la inventiva de músicos bolivianos y Latinoamericanos, y en especial una muestra de instrumentos innovados y rescatados por el Maestro Cavour que van abriéndose espacio exitosamente en la música nacional y tomando </span>importancia a nivel internacional.</p>
            <p class="just">El Museo cuenta también con una sala instrumentos análogos del mundo, una biblioteca especializada, una pinacoteca, un taller de construcción de instrumentos y aulas para impartir clases de música. Actualmente estos cursos son personalizados e impartidos por importantes maestros de la música boliviana .Así mismo, el Museo cuenta con una bibliografía de apoyo escrita por Ernesto Cavour: Charango. Su Vida, Costumbres y desventuras: Instrumentos Musicales de Bolivia, Diccionario Enciclopédico de instrumentos Musicales, y apuntes sobre el Folklore de Bolivia.</p></td>
          <td rowspan="2"><h4>Enlaces</h4>
            <ul>
              <li><a href="http://www.boliviaweb.com/tours/TourDetails.aspx?TourId=35&lang=es">BoliviaWeb</a></li>
              <li><a href="http://www.comunidadandina.org/turismo/museos/instrumentos_musicales.htm">BoliviaEnTusManos</a></li>
              <li><a href="http://hotelesenlapazbolivia.com/turismo-la-paz/154-museo-de-instrumentos-musicales-de-bolivia.html">HotelesEnBolivia</a></li>
              <li><a href="http://www.fodors.com/world/south-america/bolivia/la-paz/review-445500.html">Fodors</a></li>
              <li><a href="http://www.viajeros.com/destinos/la-paz/3-que-hacer/museo-de-instrumentos-musicales-de-bolivia">Viajeros.com</a></li>
              <li><a href="http://www.lonelyplanet.com/bolivia/la-paz/sights/museums-galleries/museo-de-instrumentos-musicales">LonelyPlanet</a><a href="#"></a></li>
              <li><a href="http://es.wikipedia.org/wiki/Ernesto_Cavour">Wikipedia</a><a href="#"></a></li>
              <li><a href="http://www.ernestocavour.com/cavour.php">ErnestoCavour.com</a><a href="#"></a></li>
            </ul>
            <h4>Características:</h4>
            <p class="just"><img src="../imagenes/Para Interfaz/cara1.jpg" alt="" width="80" height="80" 
			class="imageright-border" />El museo cuenta con 17 ambientes de exposición donde se ilustra el contenido cultural musical de Bolivia.</p>
            <p><img src="../imagenes/Para Interfaz/cara2.jpg" alt="" width="80" height="80" 
			class="imageright-border" />También cuenta con servicios como ser cursos de charango,  guitarra y otros instrumentos además de tener productos de diversos tipos en  venta.</p>
<p><img src="../imagenes/Para Interfaz/cara3.jpg" alt="" width="80" height="80" 
			class="imageright-border" />En el &quot;Teatro del Charango&quot; se realizan varias presentaciones musicales, del propio maestro Cavour y sus invitados.</p></td>
        </tr>
        <tr>
          <td><span class="bignumber">1</span><span class="just">En sus salas se exhiben instrumentos nacionales e internacionales con singulares características, muchos de ellos creados por el compositor y charanguista Ernesto Cavour.</span><br /></td>
          <td><span class="bignumber">2 </span><span class="just">Muestra una interesante colección de instrumentos musicales que datan desde la época prehispánica hasta nuestros días, con más de 2,000 piezas representativas de todas las regiones del país, incluyendo zampoñas, quenas, charangos, tambores.</span></td>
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
