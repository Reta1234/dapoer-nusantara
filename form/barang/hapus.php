<?php
include "../../koneksi.php";
$kode = $_GET['kode'];
$sql = mysqli_query($koneksi,"DELETE FROM tbl_barang WHERE kode = '$kode'");
if($sql){
    header('location:./../../../project/dashboard.php?menu=barang');
}else{
    echo "Data gagal dihapus";
}
?>