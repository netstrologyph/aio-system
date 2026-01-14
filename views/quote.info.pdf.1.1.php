<?php
$temp = $data['result_data'];
$temp2 = $data['result_data_pdf'];


$pdf = new FPDF();
$pdf->AddPage();










// HEADER --------------------------------

$pdf->SetFont('Arial','B',15);
// Move to the right
$pdf->Cell(60);
// Title


//$pdf->ChapterTitle(0,'Quote Options');
		// Arial 12
		$pdf->SetFont('Arial','',12);
		// Background color
		$pdf->SetFillColor(200,220,255);


############### Quote Options ###############################


$pdf->Ln();
$pdf->Cell(98,7,'',0,0,'L',true);
$pdf->Cell(30,7,$temp[0]['menu_option1'],0,0,'L',true);
$pdf->Cell(30,7,$temp[0]['menu_option2'],0,0,'L',true);
$pdf->Cell(30,7,$temp[0]['menu_option3'],0,0,'L',true);
$pdf->Ln();

$y = 18; //95;
foreach($temp2 as $row)
{
	$x= 79;
	$i = 1;
	foreach($row as $col)
	{
		if($i == 1) $pdf->Cell(30,6,$col,0,0,'L');
		else $pdf->Image($col,$x,$y,4);
		$x = $x + 30;
		$i++;
	}
	$y = $y + 6;
	$fill = !$fill;
	$pdf->Ln();
}




$pdf->Ln();
$pdf->Cell(98,7,'',0,0,'L',true);
$pdf->Cell(30,7,$temp[0]['service_fee'],0,0,'L',true);
$pdf->Cell(30,7,$temp[0]['price_uplifts_silver'],0,0,'L',true);
$pdf->Cell(30,7,$temp[0]['price_uplifts_gold'],0,0,'L',true);
$pdf->Ln();


$pdf->Cell(98,7,'',0,0,'L',true);
$pdf->Cell(30,7,'per month',0,0,'L',true);
$pdf->Cell(30,7,'per month',0,0,'L',true);
$pdf->Cell(30,7,'per month',0,0,'L',true);
$pdf->Ln();
############### end ###############################

$pdf->Output();
?>