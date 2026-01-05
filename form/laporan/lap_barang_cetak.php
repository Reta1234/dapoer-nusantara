<?php
include("../../koneksi.php");
require('fpdf/fpdf.php');
// Membuat objek PDF
$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();
// Header PDF
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Laporan Data Barang', 0, 1, 'C');
$pdf->Cell(0, 10, 'PT ANGIN RIBUT', 0, 1, 'C');
// Isi PDF
// Isi PDF
$pdf->SetFont('Arial', 'B', 12);
 $pdf->SetFillColor(346, 346, 346); 
$pdf->Cell(30, 10, 'Kode Barang',1,0,'C',true);
$pdf->Cell(60, 10, 'Nama Barang',1,0,'C');
$pdf->Cell(20, 10, 'Jumlah',1,0,'C');
$pdf->Cell(35, 10, 'Harga',1,0,'C');

$pdf->Ln();
$query = mysqli_query($koneksi, "SELECT * FROM tbl_barang");
$pdf->SetFont('Arial','',12);
$fill = false;

while($row = mysqli_fetch_assoc($query)) {
    if ($fill) {
        $pdf->SetFillColor(230, 230, 230);  // abu muda
    } else {
        $pdf->SetFillColor(255, 255, 255);  // putih
    }
   
    $pdf->Cell(30,10,$row['kode'],1,0,'',true);
    $pdf->Cell(60,10,$row['nama'],1,0,'',true);
    $pdf->Cell(20,10,$row['jumlah'],1,0,'C',true);
    $pdf->Cell(35,10,number_format($row['harga']),1,0,'R',true);
    
    $pdf->Ln();
    
    $fill = !$fill;
}
$pdf->Ln(0);

$pdf->Output();
?>
