<?php
include '../../koneksi.php';

$nama = $_POST['nama_kategori'];
$gambar = $_FILES['gambar']['name'];

if($gambar != ''){
  $tmp = $_FILES['gambar']['tmp_name'];
  move_uploaded_file($tmp, "../../src/assets/img/kategori/".$gambar);
}

mysqli_query($koneksi,
  "INSERT INTO kategori (nama_kategori, gambar)
   VALUES ('$nama', '$gambar')"
);

header("Location: kategori_list.php");
