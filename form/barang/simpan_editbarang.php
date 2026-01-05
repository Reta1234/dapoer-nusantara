<?php
include "../../koneksi.php";
$kode = $_POST['txtKodebarang'];
$nama = $_POST['txtNamabarang'];
$jml = $_POST['txtJumlah'];
$harga = $_POST['txtHarga'];

$sql = mysqli_query($koneksi,"UPDATE tbl_barang SET nama = '$nama', jumlah = '$jml',harga='$harga' WHERE kode = '$kode'");
if($sql){
    header('location:./../../../project/dashboard.php?menu=barang');
}
