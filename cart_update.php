<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

$id = intval($_POST['id'] ?? 0);
$change = intval($_POST['change'] ?? 0);

if (!$id || !isset($_SESSION['cart'][$id])) {
  echo json_encode(['success' => false, 'message' => 'Item tidak ditemukan']);
  exit;
}

// Update qty
$newQty = $_SESSION['cart'][$id] + $change;

if ($newQty <= 0) {
  unset($_SESSION['cart'][$id]);
} else {
  $_SESSION['cart'][$id] = $newQty;
}

// Hitung subtotal dan grand total
$q = mysqli_query($koneksi, "SELECT harga FROM produk WHERE id=$id");
$p = mysqli_fetch_assoc($q);
$harga = $p['harga'] ?? 0;

$newQty = $_SESSION['cart'][$id] ?? 0;
$subtotal = $harga * $newQty;
$subtotalFormatted = number_format($subtotal, 0, ',', '.');

// Hitung grand total
$grandTotal = 0;
foreach ($_SESSION['cart'] as $cartId => $qty) {
  $q = mysqli_query($koneksi, "SELECT harga FROM produk WHERE id=$cartId");
  $p = mysqli_fetch_assoc($q);
  $grandTotal += ($p['harga'] ?? 0) * $qty;
}
$grandTotalFormatted = number_format($grandTotal, 0, ',', '.');

// Total items
$totalItems = array_sum($_SESSION['cart']);

echo json_encode([
  'success' => true,
  'newQty' => $newQty,
  'subtotal' => $subtotalFormatted,
  'grandTotal' => $grandTotalFormatted,
  'totalItems' => $totalItems
]);
