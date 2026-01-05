<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../../login.php");
  exit;
}

include '../../koneksi.php';
include '../../layout/header.php';
include '../../layout/sidebar.php';

$id = intval($_GET['id']);
$p  = mysqli_fetch_assoc(
      mysqli_query($koneksi,"SELECT * FROM produk WHERE id=$id")
);
$kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori");

if(isset($_POST['update'])){
  $nama  = mysqli_real_escape_string($koneksi, $_POST['nama']);
  $harga = intval($_POST['harga']);
  $kategori_id = intval($_POST['kategori_id']);
  $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi'] ?? '');

  if($_FILES['gambar']['name'] != ""){
    $gambar = time() . '_' . basename($_FILES['gambar']['name']);
    move_uploaded_file($_FILES['gambar']['tmp_name'],
      "../../src/assets/img/produk/".$gambar);

    mysqli_query($koneksi,
      "UPDATE produk SET 
        nama_produk='$nama',
        deskripsi='$deskripsi',
        harga=$harga,
        gambar='$gambar',
        kategori_id=$kategori_id
       WHERE id=$id");
  } else {
    mysqli_query($koneksi,
      "UPDATE produk SET 
        nama_produk='$nama',
        deskripsi='$deskripsi',
        harga=$harga,
        kategori_id=$kategori_id
       WHERE id=$id");
  }

  header("Location: produk_list.php");
}
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1>Edit Produk</h1>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">

          <form method="post" enctype="multipart/form-data">
            <div class="form-group">
              <label>Kategori</label>
              <select name="kategori_id" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                <?php 
                  $kat_list = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori");
                  while($k = mysqli_fetch_assoc($kat_list)) { 
                    $selected = $k['id'] == $p['kategori_id'] ? 'selected' : '';
                ?>
                  <option value="<?= $k['id'] ?>" <?= $selected ?>><?= $k['nama_kategori'] ?></option>
                <?php } ?>
              </select>
            </div>

            <div class="form-group">
              <label>Nama Produk</label>
              <input type="text" name="nama" class="form-control"
                value="<?= htmlspecialchars($p['nama_produk']) ?>" required>
            </div>

            <div class="form-group">
              <label>Deskripsi</label>
              <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($p['deskripsi'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
              <label>Harga</label>
              <input type="number" name="harga" class="form-control"
                value="<?= $p['harga'] ?>" required>
            </div>

            <div class="form-group">
              <label>Gambar Saat Ini</label><br>
              <img src="../../src/assets/img/produk/<?= $p['gambar'] ?>" width="120" class="rounded mb-2">
              <input type="file" name="gambar" class="form-control-file" accept="image/*">
            </div>

            <button type="submit" name="update" class="btn btn-warning">
              <i class="fas fa-edit"></i> Update
            </button>
            <a href="produk_list.php" class="btn btn-secondary">Kembali</a>
          </form>

        </div>
      </div>
    </div>
  </section>
</div>

<?php include '../../layout/footer.php'; ?>
