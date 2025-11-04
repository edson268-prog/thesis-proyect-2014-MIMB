<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"><!-- InstanceBegin template="/Templates/UsuarioPHP.dwt.php" codeOutsideHTMLIsLocked="false" -->
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<!-- InstanceBeginEditable name="doctitle" -->
<title>Documento sin título</title>
<?php
//incluimos procedimiento de conexion
include "conexion.php";
//iniciamos session para el uso de variables session
session_start();

$conpreg = mysql_query("SELECT * FROM pregunta where url_multimedia like '%Flash%' ORDER BY RAND() LIMIT 2;");
if($conpreg === FALSE) {
    die(mysql_error());
	}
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
    <td class="alternate2">Evaluacion Multimedia</td>
  </tr>
  <tr>
    <td>
      <form id="form1" name="form1" method="post" action="">
       <?php 
		  	$contador = 1;
			while($row = mysql_fetch_array($conpreg))
			{
				echo "<table width='1000' border='0' cellspacing='0' cellpadding='8'>";
				echo "<tr>";
				echo "<td colspan='2'>";
				//Insertar nuevo SWF
				echo "<center>";
				echo "<object classid='clsid:D27CDB6E-AE6D-11cf-96B8-444553540000' width='664' height='400' id='FlashID' title='CHA'>";
				  echo "<param name='movie'/>";
				  echo "<param name='quality' value='high' />";
				  echo "<param name='wmode' value='opaque' />";
				  echo "<param name='swfversion' value='8.0.35.0'/>";
				  
				  echo "<object type='application/x-shockwave-flash' data='". $row['url_multimedia'] ."' width='664' height='400'>";
					
					echo "<param name='quality' value='high' />";
					echo "<param name='wmode' value='opaque' />";
					echo "<param name='swfversion' value='8.0.35.0' />";
					echo "<param name='expressinstall' value='../Scripts/expressInstall.swf' />";
					
				echo "</object>";
				echo "</center>";
                //Fin SWF		
				echo "</td>";
				echo "</tr>";
				echo "<tr>";
				echo "<td colspan='2' class='Pregunta'>". $row['descripcion'] ."</td>";
				echo "</tr>";
                echo "<tr>";
				$name = "p".$contador;
				if ($row['resp_1']==$row['resp_correcta'])
				{
					$id = "P".$contador."V";
				}
				else
				{
					$id = "P".$contador."F";
				}
				echo $id;
                echo "<td><center><input type='radio' id='". $id ."' name='". $name ."' value='2' />". $row['resp_1'] ."</td></center>";
				if ($row['resp_2']==$row['resp_correcta'])
				{
					$id = "P".$contador."V";
				}
				else
				{
					$id = "P".$contador."F";
				}
				echo $id;
               	echo "<td><center><input type='radio' id='". $id ."' name='". $name ."' value='2' />". $row['resp_2'] ."</td></center>";
                echo "</tr>";
                echo "<tr>";
				if ($row['resp_3']==$row['resp_correcta'])
				{
					$id = "P".$contador."V";
				}
				else
				{
					$id = "P".$contador."F";
				}
				echo $id;
                echo "<td><center><input type='radio' id='". $id ."' name='". $name ."' value='3' />". $row['resp_3'] ."</td></center>";
				if ($row['resp_4']==$row['resp_correcta'])
				{
					$id = "P".$contador."V";
				}
				else
				{
					$id = "P".$contador."F";
				}
				echo $id;
                echo "<td><center><input type='radio' id='". $id ."' name='". $name ."' value='4' />". $row['resp_4'] ."</td></center>";
                echo "</tr>";
             	echo "</table>";
				
				$resp_corr = $row['resp_correcta'];
				$contador = $contador + 1;
			}
			?>
            <tr>
            <td colspan='2'><center><input name="btnCorregir" type="button" value="Corregir" onclick="resolver()"/></center></td>
            </tr>
      </form></td>
  </tr>
  <tr>
          <td colspan="2">
           <p id="demo"></p>
          	<script>
/*			var cont = "qqwe";*/
			function resolver()
			{
				var cont = 0;
				for(var i = 1; i <= 2; i++) 
				{
				var verdadero="P"+i+"V";
					  if (document.getElementById(verdadero).checked == true)
					  {
						  var cont = cont + 1;
					  }
				}
				  document.getElementById("demo").innerHTML = cont;
			}	
			</script>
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
