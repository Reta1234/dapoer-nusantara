<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../../login.php");
  exit;
}

include '../../koneksi.php';

$id = $_GET['id'];
mysqli_query($koneksi,"DELETE FROM kategori WHERE id='$id'");

header("Location: kategori_list.php");
    