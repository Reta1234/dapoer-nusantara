<?php
include '../../koneksi.php';
include '../../layout/header.php';
include '../../layout/sidebar.php';

$data = mysqli_query($koneksi, "SELECT * FROM kategori");
?>

<div class="content-wrapper">
<section class="content pt-3">
<div class="container-fluid">

<a href="kategori_tambah.php" class="btn btn-success mb-3">
  <i class="fas fa-plus"></i> Tambah Kategori
</a>

<table class="table table-bordered text-center">
  <tr>
    <th>No</th>
    <th>Nama</th>
    <th>Gambar</th>
    <th>Aksi</th>
  </tr>

  <?php $no=1; while($k=mysqli_fetch_assoc($data)) { ?>
  <tr>
    <td><?= $no++ ?></td>
    <td><?= $k['nama_kategori'] ?></td>
    <td>
      <?php if($k['gambar']) { ?>
        <img src="../../src/assets/img/kategori/<?= $k['gambar'] ?>" width="80" class="rounded">
      <?php } ?>
    </td>
    <td>
      <a href="kategori_edit.php?id=<?= $k['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
      <a href="kategori_hapus.php?id=<?= $k['id'] ?>"
         onclick="return confirm('Hapus kategori?')"
         class="btn btn-danger btn-sm">Hapus</a>
    </td>
  </tr>
  <?php } ?>

</table>

</div>
</section>
</div>

<?php include '../../layout/footer.php'; ?>
