<?php
include_once('PDF_Usu.php');
include_once('myDBC_Usu.php');
 
$seleccion = new myDBC();
 
$datosReporte = $seleccion->seleccionar_datos();
 
$pdf = new PDF('L','mm','A4');
 
$pdf->AddPage(); 

//$pdf->Header();
 
$miCabecera = array( 'Id','Nombre','Apellidos','Usuario', 'Nivel','Email', 'Estado', 'Nivel');
 
$pdf->tablaHorizontal($miCabecera, $datosReporte);

//$pdf->Footer(); 

ob_end_clean(); 
  
$pdf->Output(); //Salida al navegador
?>