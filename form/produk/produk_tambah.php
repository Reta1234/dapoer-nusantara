<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../../login.php");
  exit;
}

include '../../koneksi.php';
include '../../layout/header.php';
include '../../layout/sidebar.php';

$kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori");

if(isset($_POST['simpan'])){
  $nama   = mysqli_real_escape_string($koneksi, $_POST['nama']);
  $harga  = intval($_POST['harga']);
  $kategori_id = intval($_POST['kategori_id']);
  $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi'] ?? '');
  $gambar = $_FILES['gambar']['name'];

  if($gambar) {
    $gambar = time() . '_' . basename($gambar);
    move_uploaded_file($_FILES['gambar']['tmp_name'],
      "../../src/assets/img/produk/".$gambar);
  }

  mysqli_query($koneksi,
    "INSERT INTO produk (nama_produk, deskripsi, harga, gambar, kategori_id)
     VALUES ('$nama', '$deskripsi', $harga, '$gambar', $kategori_id)");

  header("Location: produk_list.php");
}
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1>Tambah Produk</h1>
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
                <?php while($k = mysqli_fetch_assoc($kategori)) { ?>
                  <option value="<?= $k['id'] ?>"><?= $k['nama_kategori'] ?></option>
                <?php } ?>
              </select>
            </div>

            <div class="form-group">
              <label>Nama Produk</label>
              <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="form-group">
              <label>Deskripsi</label>
              <textarea name="deskripsi" class="form-control" rows="3"></textarea>
            </div>

            <div class="form-group">
              <label>Harga</label>
              <input type="number" name="harga" class="form-control" required>
            </div>

            <div class="form-group">
              <label>Gambar</label>
              <input type="file" name="gambar" class="form-control-file" required accept="image/*">
            </div>

            <button type="submit" name="simpan" class="btn btn-success">
              <i class="fas fa-save"></i> Simpan
            </button>
            <a href="produk_list.php" class="btn btn-secondary">Kembali</a>
          </form>

        </div>
      </div>
    </div>
  </section>
</div>

<?php include '../../layout/footer.php'; ?>
