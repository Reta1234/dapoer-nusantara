<?php
include "../../koneksi.php";
$kode = $_POST['txtKodebarang'];
$nama = $_POST['txtNamabarang'];
$jml = $_POST['txtJumlah'];
$harga = $_POST['txtHarga'];
$sql = mysqli_query($koneksi,"INSERT INTO tbl_barang values('$kode','$nama','$jml','$harga')");
if($sql){
    header('location:./../../../project/dashboard.php?menu=barang');
}
