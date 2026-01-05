<?php
include 'koneksi.php';

$id = $_GET['id'];

// ambil produk
$produk = mysqli_query($koneksi, "SELECT * FROM produk WHERE id='$id'");
$p = mysqli_fetch_assoc($produk);

// simpan ke laporan
mysqli_query($koneksi, "
  INSERT INTO laporan_pemesanan 
  (nama_produk, harga, tanggal, status)
  VALUES (
    '{$p['nama_produk']}',
    '{$p['harga']}',
    NOW(),
    'Menunggu'
  )
");

// redirect ke whatsapp
$pesan = urlencode("Halo, saya ingin pesan {$p['nama_produk']}");

header("Location: https://wa.me/6285778387470?text=$pesan");
exit;
