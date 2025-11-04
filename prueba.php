<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<?php
session_start();
?> 
<!-- InstanceBegin template="/Templates/Usuario.dwt" codeOutsideHTMLIsLocked="false" -->
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<!-- InstanceBeginEditable name="doctitle" -->
<title>MIMB - Usuario</title>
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
      <h1><a href="../index.html">Your Business Name</a></h1>
      <h2>Slogan or Tag Line Goes Here</h2>
    </div>
    </td>
  </tr>
  <tr>
    <td colspan="3">
    <nav id="mainnav">
      <ul id="nav">
        <li><a href="../Perfil.html">Perfil</a></li>
        <li><a href="../ElMuseo.html">EL Museo &raquo;</a>
        <ul>
          <li><a href="../Informacion.html">Información</a></li>
          <li><a href="../Salas.html">Salas</a></li>
          <li><a href="../Mapa.html">Mapa</a></li>
        </ul>
        </li>
        <li><a href="../VisitaVirtual.html">Visita Virtual &raquo;</a>
        <ul>
          <li><a href="../Inicial.html">Inicial</a></li>
          <li><a href="../Medio.html">Medio</a></li>
          <li><a href="../Avanzado.html">Avanzado</a></li>
        </ul>
        </li>
        <li><a href="../Servicios.html">Servicios &raquo;</a>
        <ul>
          <li><a href="../Descargas.html">Descargas</a></li>
          <li><a href="../Documentos.html">Documentos</a></li>
        </ul>
        </li>
        <li><a href="../Evaluacion.html">Evaluación &raquo;</a>
        <ul>
          <li><a href="../TomarEvaluacion.html">Tomar evaluación</a></li>
          <li><a href="../MisNotas.html">Mis Notas</a></li>
          <li><a href="../MejoresNotas.html">Mejores Notas</a></li>
        </ul>
        </li>
        <li><a href="../index.html">Salir</a></li>
        </li>
      </ul>
    </nav>
    </td>
  </tr>
  <tr>
    <td colspan="3"><!-- InstanceBeginEditable name="Contenido" -->
    <table width="1000" border="0" cellspacing="0" cellpadding="8">
      <tr>
        <td width="49%" class="alternate2">Perfil</td>
        <td width="51%">&nbsp;</td>
      </tr>
      <tr>
        <td><table width="1000" border="0" cellspacing="0" cellpadding="8">
          <tr>
            <td class="TexTabla">Codigo:</td>
            <td><?php echo "escribir aqui";?>&nbsp;</td>
          </tr>
          <tr>
            <td class="TexTabla">Nombre de Usuario: </td>
            <td><?php echo "Valor session es ".$_SESSION['usu']; ?>&nbsp;</td>
          </tr>
          <tr>
            <td class="TexTabla">Nivel de Aprendizaje</td>
            <td>&nbsp;</td>
          </tr>
        </table></td>
        <td><center><img src="../imagenes/Para Interfaz/Perfil1.jpg" width="350" height="263" alt="1" /></center></td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td class="alternate2">Datos</td>
      </tr>
      <tr>
        <td><center><img src="../imagenes/Para Interfaz/Perfil2.jpg" width="350" height="263" alt="1" /></center></td>
        <td><table width="1000" border="0" cellspacing="0" cellpadding="8">
          <tr>
            <td class="TexTabla">Nombres</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td class="TexTabla">Apellidos</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td class="TexTabla">Email</td>
            <td>&nbsp;</td>
          </tr>
        </table></td>
      </tr>
    </table>
    <!-- InstanceEndEditable --></td>
  </tr>
  <td width="50%" bgcolor="#666666"><p class="alternate2">Contactanos</p>
    <p class="menu1">Ubicación : Ciudad de La Paz<br />
      Altura : 3640 m.s.n.m<br />
      Direccion : c. Apolinar Jaén # 711<br />
    Telefono : (591-2) 2408177 </p></td>
    <td width="50%" bgcolor="#666666"><p class="alternate2">Horarios</p>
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