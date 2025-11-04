<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"><!-- InstanceBegin template="/Templates/UsuarioPHP.dwt.php" codeOutsideHTMLIsLocked="false" -->
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<!-- InstanceBeginEditable name="doctitle" -->
<title>Documento sin título</title>
<?php 
//Iniciamos session para usar y guardar datos
session_start();
unset($_SESSION["id_salas"]);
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
              <img src="../imagenes/Mapa2.jpg" alt="PlantaBaja" width="764" height="468" usemap="#Map" border="0" />
              <map name="Map" id="Map">
                <area shape="rect" coords="53,255,139,363" href="1.php" />
                <area shape="rect" coords="102,136,139,255" href="2.php" />
                <area shape="rect" coords="54,136,95,253" href="3.php" />
                <area shape="poly" coords="55,37,229,36,229,95,143,97,140,135,56,133" href="4.php" />
                <area shape="rect" coords="232,36,370,101" href="5.php" />
                <area shape="rect" coords="374,33,533,96" href="6.php" />
                <area shape="rect" coords="537,35,688,97" href="7.php" />
                <area shape="rect" coords="603,100,685,261" href="8.php" />
                <area shape="rect" coords="601,266,687,345" href="9.php" />
                <area shape="poly" coords="583,368,601,367,604,350,685,348,688,439,582,439" href="10.php" />
                <area shape="rect" coords="241,369,578,438" href="11.php" />
              </map>
            </center>
            </td>
		    <td class="alternate2">Visita Virtual</td>
	    </tr>
		  <tr>
		    <td><table width="1000" border="0" cellspacing="0" cellpadding="8">
		      <tr>
		        <td bgcolor="#ED1B24">&nbsp;</td>
		        <td>Mapa InstruMusicoGrafico</td>
	          </tr>
		      <tr>
		        <td bgcolor="#FEF200">&nbsp;</td>
		        <td>Instrumentos Prehispanicos - I</td>
	          </tr>
		      <tr>
		        <td bgcolor="#FF7F26">&nbsp;</td>
		        <td>Instrumentos Prehispanicos - II</td>
	          </tr>
		      <tr>
		        <td bgcolor="#23B14D">&nbsp;</td>
		        <td>Cordófonos</td>
	          </tr>
		      <tr>
		        <td bgcolor="#00A3E8">&nbsp;</td>
		        <td>Idiófonos y Membranófonos</td>
	          </tr>
		      <tr>
		        <td bgcolor="#3F47CC">&nbsp;</td>
		        <td>Aerófonos</td>
	          </tr>
		      <tr>
		        <td bgcolor="#A349A3">&nbsp;</td>
		        <td>Instrumentos Inventados</td>
	          </tr>
		      <tr>
		        <td bgcolor="#9AD9EA">&nbsp;</td>
		        <td>Instrumentos del Mundo</td>
	          </tr>
		      <tr>
		        <td bgcolor="#7092BF">&nbsp;</td>
		        <td>Instrumentos Europeos</td>
	          </tr>
		      <tr>
		        <td bgcolor="#B5E51D">&nbsp;</td>
		        <td>Miniaturas</td>
	          </tr>
		      <tr>
		        <td bgcolor="#B97A57">&nbsp;</td>
		        <td>Teatro del Charango</td>
	          </tr>
	        </table></td>
	    </tr>
		  <tr>
		    <td class="alternate2">Zona Inaccesible</td>
	    </tr>
		  <tr>
		    <td><table width="1000" border="0" cellspacing="0" cellpadding="8">
		      <tr>
		        <td width="8%" bgcolor="#C7BFE6">&nbsp;</td>
		        <td width="92%">1 - Sala en creación</td>
	          </tr>
		      <tr>
		        <td bgcolor="#C7BFE6">&nbsp;</td>
		        <td>2 - Deposito</td>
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
