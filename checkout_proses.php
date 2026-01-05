<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: index.php');
  exit;
}

$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
  header('Location: index.php');
  exit;
}

// Get form data
$nama = htmlspecialchars($_POST['nama'] ?? '');
$email = htmlspecialchars($_POST['email'] ?? '');
$telepon = htmlspecialchars($_POST['telepon'] ?? '');
$alamat = htmlspecialchars($_POST['alamat'] ?? '');

// Validate
if (!$nama || !$email || !$telepon || !$alamat) {
  $_SESSION['error'] = 'Semua field harus diisi';
  header('Location: checkout.php');
  exit;
}

// Build order message for WhatsApp
$message = "*📋 PESANAN BARU*\n\n";
$message .= "*👤 DATA PEMESAN*\n";
$message .= "Nama: " . $nama . "\n";
$message .= "Email: " . $email . "\n";
$message .= "No. Telepon: " . $telepon . "\n";
$message .= "Alamat: " . $alamat . "\n\n";

$message .= "*🛒 DETAIL PESANAN*\n";
$grandTotal = 0;

foreach ($cart as $id => $qty) {
  $q = mysqli_query($koneksi, "SELECT nama_produk, harga FROM produk WHERE id=$id");
  $p = mysqli_fetch_assoc($q);
  
  if ($p) {
    $subtotal = $p['harga'] * $qty;
    $grandTotal += $subtotal;
    
    $message .= "• " . $p['nama_produk'] . "\n";
    $message .= "  Qty: " . $qty . " × Rp " . number_format($p['harga'], 0, ',', '.') . "\n";
    $message .= "  Subtotal: Rp " . number_format($subtotal, 0, ',', '.') . "\n\n";
  }
}

$message .= "*💰 TOTAL PEMBAYARAN*\n";
$message .= "Rp " . number_format($grandTotal, 0, ',', '.') . "\n\n";

$message .= "---\n";
$message .= "Terima kasih atas pesanan Anda! 😊";

// WhatsApp number (GANTI DENGAN NOMOR BISNIS ANDA)
$whatsapp_number = "6281234567890"; // Format: 62 + nomor tanpa 0
$whatsapp_url = "https://wa.me/" . $whatsapp_number . "?text=" . urlencode($message);

// Save to database (SIMPAN KE laporan_pemesanan)
$nama_db = mysqli_real_escape_string($koneksi, $nama);
$email_db = mysqli_real_escape_string($koneksi, $email);
$telepon_db = mysqli_real_escape_string($koneksi, $telepon);
$alamat_db = mysqli_real_escape_string($koneksi, $alamat);

// Insert each item from cart ke laporan_pemesanan
foreach ($cart as $id => $qty) {
  $q = mysqli_query($koneksi, "SELECT nama_produk, harga FROM produk WHERE id=$id");
  $p = mysqli_fetch_assoc($q);
  
  if ($p) {
    $nama_produk = mysqli_real_escape_string($koneksi, $p['nama_produk']);
    $harga = $p['harga'];
    $subtotal = $harga * $qty;
    
    $sql = "INSERT INTO laporan_pemesanan 
            (nama_pemesan, email, telepon, alamat, nama_produk, harga, qty, subtotal, tanggal, status) 
            VALUES 
            ('$nama_db', '$email_db', '$telepon_db', '$alamat_db', '$nama_produk', $harga, $qty, $subtotal, NOW(), 'Pending')";
    
    mysqli_query($koneksi, $sql);
  }
}

// Clear cart from session
unset($_SESSION['cart']);

// Redirect ke WhatsApp
header('Location: ' . $whatsapp_url);
exit;

header("Location: sukses.php");
exit;
