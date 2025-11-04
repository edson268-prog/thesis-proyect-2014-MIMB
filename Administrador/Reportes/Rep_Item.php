<?php
include_once('PDF_Item.php');
include_once('myDBC_Item.php');
 
$seleccion = new myDBC();
 
$datosReporte = $seleccion->seleccionar_datos();
 
$pdf = new PDF('L','mm','A4');
 
$pdf->AddPage(); 

//$pdf->Header();
 
$miCabecera = array( 'Id','Sala','Categoria','Vitrina', 'Nombre','Votos', 'Score', 'Media');
 
$pdf->tablaHorizontal($miCabecera, $datosReporte);

//$pdf->Footer(); 

ob_end_clean(); 
  
$pdf->Output(); //Salida al navegador
?>