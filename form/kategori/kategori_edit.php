<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../../login.php");
  exit;
}

include '../../koneksi.php';
include '../../layout/header.php';
include '../../layout/sidebar.php';

$id = $_GET['id'];
$k  = mysqli_fetch_assoc(
      mysqli_query($koneksi,"SELECT * FROM kategori WHERE id='$id'")
);

if(isset($_POST['update'])){
  $nama = $_POST['nama_kategori'];
  $gambar_lama = $k['gambar'];

  // CEK UPLOAD BARU
  if($_FILES['gambar']['name'] != ""){
    $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
    $gambar_baru = uniqid().'.'.$ext;

    move_uploaded_file(
      $_FILES['gambar']['tmp_name'],
      "../../src/assets/img/kategori/".$gambar_baru
    );

    // HAPUS GAMBAR LAMA
    if($gambar_lama != "" && file_exists("../../src/assets/img/kategori/".$gambar_lama)){
      unlink("../../src/assets/img/kategori/".$gambar_lama);
    }

    mysqli_query($koneksi,"
      UPDATE kategori SET
        nama_kategori='$nama',
        gambar='$gambar_baru'
      WHERE id='$id'
    ");

  } else {
    // TANPA GANTI GAMBAR
    mysqli_query($koneksi,"
      UPDATE kategori SET
        nama_kategori='$nama'
      WHERE id='$id'
    ");
  }

  header("Location: kategori_list.php");
}
?>

<div class="content-wrapper">
<section class="content pt-3">
<div class="container-fluid">

<div class="card">
<div class="card-body">

<form method="post" enctype="multipart/form-data">
  <div class="form-group">
    <label>Nama Kategori</label>
    <input type="text" name="nama_kategori"
      value="<?= $k['nama_kategori'] ?>"
      class="form-control" required>
  </div>

  <div class="form-group">
    <label>Gambar Saat Ini</label><br>
    <?php if($k['gambar']!=""){ ?>
      <img src="../../src/assets/img/kategori/<?= $k['gambar'] ?>"
           width="120" class="rounded mb-2">
    <?php } ?>
    <input type="file" name="gambar" class="form-control-file">
  </div>

  <button type="submit" name="update" class="btn btn-warning">
    <i class="fas fa-edit"></i> Update
  </button>
  <a href="kategori_list.php" class="btn btn-secondary">Kembali</a>
</form>

</div>
</div>

</div>
</section>
</div>

<?php include '../../layout/footer.php'; ?>
