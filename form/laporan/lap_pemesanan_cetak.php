<?php
require 'fpdf/fpdf.php';
include '../../koneksi.php';

$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();

// ===== JUDUL =====
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'LAPORAN PEMESANAN',0,1,'C');
$pdf->Ln(5);

// ===== HEADER TABLE =====
$pdf->SetFont('Arial','B',10);
$pdf->Cell(10,8,'No',1);
$pdf->Cell(60,8,'Nama Produk',1);
$pdf->Cell(35,8,'Harga',1);
$pdf->Cell(50,8,'Tanggal',1);
$pdf->Cell(35,8,'Status',1);
$pdf->Ln();

// ===== DATA =====
$pdf->SetFont('Arial','',10);

$data = mysqli_query($koneksi,"SELECT * FROM laporan_pemesanan ORDER BY tanggal DESC");
$no = 1;

while($d = mysqli_fetch_assoc($data)){
  $pdf->Cell(10,8,$no++,1);
  $pdf->Cell(60,8,$d['nama_produk'],1);
  $pdf->Cell(35,8,'Rp '.number_format($d['harga']),1);
  $pdf->Cell(50,8,$d['tanggal'],1);
  $pdf->Cell(35,8,$d['status'],1);
  $pdf->Ln();
}

$pdf->Output('I','laporan_pemesanan.pdf');
