<?php
include '../../layout/header.php';
include '../../layout/sidebar.php';
?>

<div class="content-wrapper">
<section class="content pt-3">
<div class="container-fluid">

<form action="kategori_simpan.php" method="POST" enctype="multipart/form-data">
  <div class="form-group">
    <label>Nama Kategori</label>
    <input type="text" name="nama_kategori" class="form-control" required>
  </div>

  <div class="form-group">
    <label>Gambar</label>
    <input type="file" name="gambar" class="form-control">
  </div>

  <button class="btn btn-success">Simpan</button>
  <a href="kategori_list.php" class="btn btn-secondary">Kembali</a>
</form>

</div>
</section>
</div>

<?php include '../../layout/footer.php'; ?>
