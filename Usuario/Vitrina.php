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
//recuperamos la variable de session de ids

$id_sala = $_SESSION['id_sala'];
$id_num = $_SESSION['num'];

/*Consulta de mysql con la que indicamos que necesitamos que seleccione todos
los campos de la tabla sala para su respectivo uso*/
$conitems = mysql_query("SELECT * FROM item WHERE id_sala = '$id_sala' and id_vitrina = '$id_num'");
$consvitrina = mysql_query("SELECT * FROM vitrina WHERE id_sala = '$id_sala' and numero_en_sala = '$id_num'");

if($conitems === FALSE) {
    die(mysql_error());
	}
	
if($row = mysql_fetch_array($conitems) and $row1 = mysql_fetch_array($consvitrina))
{
	$imagen = $row1["url_imagen"];
}
else
{
	//en caso no se encuentre la id en la base de datos redireccionar al Mapa.php
?>
 <script src="../Scripts/swfobject_modified.js" type="text/javascript"></script>
 <script languaje="javascript">
  alert("ID de sala no encontrada");
  location.href = "Usuario/Mapa.php";
 </script>
<?php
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
          <td colspan="2">Vitrina</td>
        </tr>
        <tr class="alternate2">
          <td>Vista</td>
          <td>Items</td>
        </tr>
        <tr>
          <td>
          <center>
          <img src="<?php echo $imagen?>"/>
          </center>
          </td>
          <td><table width="1000" border="0" cellspacing="0" cellpadding="8">
            <tr>
              <td class="Advertencia">Oprima la imagen para ir al Item</td>
            </tr>
            <tr>
              <td>
               <?php 
		  //extraer id_multimedia de los items
		$numres = mysql_num_rows($conitems);
		?>
				<center>
				<div id="galeria">
                <script>
				function obtenerURL() 
				{
					var url = document.getElementById("imgGaleria").src;
				}
				</script>
                
                <?php
//				echo "<div id='galeria_imagen'><a href='Item.php?ID=".$row['id_item']."'>";
//                echo "<img id='imgGaleria' src='../imagenes/Para Interfaz/descarga.jpg'/>";
//               	echo "</a></div>";
//                ?>
				<div id="galeria_miniaturas">
				
		<?php
		//verificar si el numero de resultados es mayor a 0
		if ($numres > 0) 					
		{	
		//crear un contador para el bucle
			$conitems2 = mysql_query("SELECT * FROM item WHERE id_sala = '$id_sala' and id_vitrina = '$id_num'");
			if($conitems2 === FALSE) {
			die(mysql_error());
			}
			$contador = 0;
			while($contador < $numres)
			{
			$row = mysql_fetch_array($conitems2);
			$url_img = $row["url_imagen"];
			
			if($row['url_sonido'] != "")
			{
				echo "<a href = 'RedireccionaItem1.php?Id_It=". $row['id_item'] ."'><img class='miniatura' src='". $url_img ."'/></a>";
				$contador=$contador+1;
			}						               
			else
			{
				echo "<a href = 'RedireccionaItem2.php?Id_It=". $row['id_item'] ."'><img class='miniatura' src='". $url_img ."'/></a>";
				$contador=$contador+1;
			}
			}
		}
		?>
				</div>
				</div>
				</center>
              </td>
            </tr>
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
