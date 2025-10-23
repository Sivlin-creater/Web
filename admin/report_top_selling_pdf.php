<?php
require('assets/fpdf.php');
include 'db_connection.php';

// Fetch item data including price and image
$sql = "SELECT m.itemName, m.catName, m.price, m.image, SUM(oi.quantity) AS total_sold
        FROM menuitem m
        JOIN order_items oi ON m.itemName = oi.itemName
        GROUP BY m.itemName, m.catName, m.price, m.image
        ORDER BY total_sold DESC";
$result = $conn->query($sql);

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Top Selling Items',0,1,'C');
$pdf->Ln(5);

// Table header
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(200,200,200);
$pdf->Cell(10,10,'No',1,0,'C',true);
$pdf->Cell(30,10,'Image',1,0,'C',true);
$pdf->Cell(50,10,'Item Name',1,0,'C',true);
$pdf->Cell(30,10,'Category',1,0,'C',true);
$pdf->Cell(20,10,'Price',1,0,'C',true);
$pdf->Cell(20,10,'Qty',1,0,'C',true);
$pdf->Cell(30,10,'Total',1,1,'C',true); // 1,1 = move to next line

$pdf->SetFont('Arial','',12);
$counter = 1;
$cellHeight = 20;

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        // No
        $pdf->Cell(10,$cellHeight,$counter,1,0,'C');

        // Image
        $xBefore = $pdf->GetX();
        $yBefore = $pdf->GetY();
        $pdf->Cell(30,$cellHeight,'',1); // reserve space for image
        $imagePath = '../uploads/' . $row['image'];
        if(file_exists($imagePath)){
            $pdf->Image($imagePath, $xBefore+2, $yBefore+2, 26, 16); // width 26, height 16
        }

        // Other columns
        $pdf->Cell(50,$cellHeight,$row['itemName'],1);
        $pdf->Cell(30,$cellHeight,$row['catName'],1);
        $pdf->Cell(20,$cellHeight,number_format($row['price'],2),1,0,'R');
        $pdf->Cell(20,$cellHeight,$row['total_sold'],1,0,'C');
        $totalPrice = $row['price'] * $row['total_sold'];
        $pdf->Cell(30,$cellHeight,number_format($totalPrice,2),1,1,'R');

        $counter++;
    }
} else {
    $pdf->Cell(180,10,'No Items Found',1,1,'C');
}

$pdf->Output('D','report_top_selling.pdf');
exit;
?>
