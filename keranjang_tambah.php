<?php
session_start();
include 'koneksi.php';

$id = $_GET['id'];
$q = mysqli_query($koneksi,"SELECT * FROM produk WHERE id='$id'");
$p = mysqli_fetch_assoc($q);

if (!isset($_SESSION['cart'])) {
	$_SESSION['cart'] = [];
}

$_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;

header("Location: keranjang.php");
