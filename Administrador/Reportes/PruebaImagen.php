<?php
require('fpdf.php');

class PDF extends FPDF
{
// Cabecera de página
function Header()
{
    // Arial bold 15
    $this->SetFont('Arial','B',15);
    // Movernos a la derecha
    $this->Cell(80);
    // Título
    $this->Cell(130,10,'Reporte de Usuarios',1,0,'C');
    // Salto de línea
    $this->Ln(20);
}

// Pie de página
function Footer()
{
	//Posición a 1,5 cm del final
	$this->SetY(-15);
	//Arial itálica 8
	$this->SetFont('Arial','I',9);
	//Color del texto en gris
	$this->SetTextColor(128);
	$this->Cell(0,3,'c. Apolinar Jaén # 711',0,1,'C');
	$this->Cell(0,3,'(591-2) 2408177',0,1,'C');
	$this->Cell(0,3,'La Paz - Bolivia',0,1,'C');
}
}

$pdf = new PDF('L','mm','A4');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Image('demo1.png',25 ,50, 250, 100,'PNG');
$pdf->Output();

/*$pdf = new FPDF('L','mm','A4');
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(40,10,'¡Hola, Mundo!');
$pdf->Output();*/
?>