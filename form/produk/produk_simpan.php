<?php
include '../../koneksi.php';

$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
$desk = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
$harga = intval($_POST['harga']);
$kategori_id = intval($_POST['kategori_id']);

$gambar = $_FILES['gambar']['name'];
$tmp = $_FILES['gambar']['tmp_name'];

if($gambar) {
  $gambar = time() . '_' . basename($gambar);
  move_uploaded_file($tmp, "../../src/assets/img/produk/".$gambar);
}

mysqli_query($koneksi,"INSERT INTO produk (nama_produk, deskripsi, harga, gambar, kategori_id) 
VALUES ('$nama','$desk',$harga,'$gambar',$kategori_id)");

header("Location: produk_list.php");
