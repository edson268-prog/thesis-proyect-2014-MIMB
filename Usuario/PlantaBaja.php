<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"><!-- InstanceBegin template="/Templates/UsuarioPHP.dwt.php" codeOutsideHTMLIsLocked="false" -->
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<!-- InstanceBeginEditable name="doctitle" -->
<title>Documento sin título</title>
<?php 
//Iniciamos session para usar y guardar datos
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
	  <table width="1000" border="0" cellspacing="0" cellpadding="8">
		  <tr>
		    <td colspan="2" class="alternate2">Mapa (Planta Baja)</td>
	    </tr>
		  <tr>
		    <td rowspan="6">
            <center>
              <img src="../imagenes/Mapa1.jpg" alt="PlantaBaja" width="764" height="468" usemap="#Map" border="0" />
              <map name="Map" id="Map">
                <area shape="rect" coords="92,215,172,338" href="14.php" />
                <area shape="rect" coords="287,33,399,92" href="15.php" />
                <area shape="rect" coords="405,33,511,90" href="16.php" />
                <area shape="rect" coords="280,364,329,435" href="12.php" />
                <area shape="rect" coords="177,365,276,435" href="13.php" />
              </map>
            </center>
            </td>
		    <td class="alternate2">Visita Virtual</td>
	    </tr>
		  <tr>
		    <td><table width="1000" border="0" cellspacing="0" cellpadding="8">
		      <tr>
		        <td bgcolor="#00A6F1">&nbsp;</td>
		        <td>Folkloristas Notables I</td>
	          </tr>
		      <tr>
		        <td bgcolor="#00A6F1">&nbsp;</td>
		        <td>Folkloristas Notables II</td>
	          </tr>
		      <tr>
		        <td bgcolor="#880016">&nbsp;</td>
		        <td>Recepción</td>
	          </tr>
		      <tr>
		        <td bgcolor="#FEF200">&nbsp;</td>
		        <td>Somos de la Misma cuerda</td>
	          </tr>
		      <tr>
		        <td bgcolor="#23B14D">&nbsp;</td>
		        <td>Taller de restauración</td>
	          </tr>
	        </table></td>
	    </tr>
		  <tr>
		    <td class="alternate2">Zona Accesible</td>
	    </tr>
		  <tr>
		    <td><table width="1000" border="0" cellspacing="0" cellpadding="8">
		      <tr>
		        <td width="8%" bgcolor="#ED1B24">&nbsp;</td>
		        <td width="92%">Taller de Musica</td>
	          </tr>
		      <tr>
		        <td bgcolor="#E98740">&nbsp;</td>
		        <td>Infantiles</td>
	          </tr>
		      <tr>
		        <td bgcolor="#BA7A57">&nbsp;</td>
		        <td>Baño</td>
	          </tr>
	        </table></td>
	    </tr>
		  <tr>
		    <td class="alternate2">Zona Inaccesible</td>
	    </tr>
		  <tr>
		    <td><table width="1000" border="0" cellspacing="0" cellpadding="8">
		      <tr>
		        <td bgcolor="#C7BFE6">&nbsp;</td>
		        <td>1 - Area Privada</td>
	          </tr>
		      <tr>
		        <td bgcolor="#C7BFE6">&nbsp;</td>
		        <td>2 - Taller de Musica</td>
	          </tr>
		      <tr>
		        <td rowspan="3" bgcolor="#C7BFE6">&nbsp;</td>
		        <td>3 - Deposito</td>
	          </tr>
		      <tr>
		        <td>4 - Deposito</td>
	          </tr>
		      <tr>
		        <td>5 - Deposito</td>
	          </tr>
		      <tr>
		        <td bgcolor="#C7BFE6">&nbsp;</td>
		        <td>6 - Taller de Restauración</td>
	          </tr>
		      <tr>
		        <td bgcolor="#C7BFE6">&nbsp;</td>
		        <td>7 - Deposito</td>
	          </tr>
	        </table></td>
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
