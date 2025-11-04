<?php
include_once('PDF.php');
include_once('myDBC.php');
 
$seleccion = new myDBC();
 
$datosReporte = $seleccion->seleccionar_datos();
 
$pdf = new PDF();
 
$pdf->AddPage(); 

//$pdf->Header();
 
$miCabecera = array( 'Id', 'Usuario', 'Nivel');
 
$pdf->tablaHorizontal($miCabecera, $datosReporte);

//$pdf->Footer(); 
  
$pdf->Output(); //Salida al navegador
?>