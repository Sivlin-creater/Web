<?php
session_start();
require('assets/fpdf.php');
include 'db_connection.php';

// Create PDF object
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);

// Title
$pdf->Cell(0,10,'Best Customers Report',0,1,'C');
$pdf->Ln(5);

// Table header
$pdf->SetFont('Arial','B',12);
$pdf->Cell(10,10,'No',1);
$pdf->Cell(50,10,'Customer Name',1);
$pdf->Cell(60,10,'Email',1);
$pdf->Cell(25,10,'Total Orders',1);
$pdf->Cell(35,10,'Total Spent',1);
$pdf->Ln();

// Fetch best customers
$sql = "
    SELECT o.email, o.firstName, o.lastName, COUNT(o.order_id) AS total_orders, SUM(o.grand_total) AS total_spent,
           MIN(o.order_date) AS first_order, MAX(o.order_date) AS last_order
    FROM orders o
    GROUP BY o.email, o.firstName, o.lastName
    ORDER BY total_spent DESC
";
$result = $conn->query($sql);

if($result->num_rows > 0){
    $counter = 1;
    $pdf->SetFont('Arial','',11);

    while($row = $result->fetch_assoc()){
        $pdf->Cell(10,10,$counter,1);
        $pdf->Cell(50,10,$row['firstName'].' '.$row['lastName'],1);
        $pdf->Cell(60,10,$row['email'],1);
        $pdf->Cell(25,10,$row['total_orders'],1);
        $pdf->Cell(35,10,"$".number_format($row['total_spent'],2),1);
        $pdf->Ln();
        $counter++;
    }
} else {
    $pdf->Cell(180,10,'No Customers Found',1,1,'C');
}

// Close connection
$conn->close();

// Output PDF for download
$pdf->Output('D','best_customers_report.pdf');
?>
