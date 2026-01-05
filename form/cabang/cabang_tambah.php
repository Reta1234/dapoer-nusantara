<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../../login.php");
  exit;
}

include '../../koneksi.php';
include '../../layout/header.php';
include '../../layout/sidebar.php';

if(isset($_POST['simpan'])){
  $nama_cabang = mysqli_real_escape_string($koneksi, $_POST['nama_cabang']);
  $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
  $telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);
  $email = mysqli_real_escape_string($koneksi, $_POST['email'] ?? '');
  $jam_buka = mysqli_real_escape_string($koneksi, $_POST['jam_buka'] ?? '');
  $jam_tutup = mysqli_real_escape_string($koneksi, $_POST['jam_tutup'] ?? '');
  $lokasi_map = mysqli_real_escape_string($koneksi, $_POST['lokasi_map'] ?? '');

  $sql = "INSERT INTO cabang (nama_cabang, alamat, telepon, email, jam_buka, jam_tutup, lokasi_map) 
          VALUES ('$nama_cabang', '$alamat', '$telepon', '$email', '$jam_buka', '$jam_tutup', '$lokasi_map')";
  
  if(mysqli_query($koneksi, $sql)) {
    header("Location: cabang_list.php");
  } else {
    echo "Error: " . mysqli_error($koneksi);
  }
}
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1>Tambah Cabang</h1>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">

          <form method="post">
            <div class="form-group">
              <label>Nama Cabang <span class="text-danger">*</span></label>
              <input type="text" name="nama_cabang" class="form-control" placeholder="Contoh: Cabang Jakarta Pusat" required>
            </div>

            <div class="form-group">
              <label>Alamat <span class="text-danger">*</span></label>
              <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
            </div>

            <div class="form-row">
              <div class="form-group col-md-6">
                <label>No. Telepon <span class="text-danger">*</span></label>
                <input type="tel" name="telepon" class="form-control" placeholder="Contoh: 021-1234567" required>
              </div>
              <div class="form-group col-md-6">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="cabang@dapoernusantara.com">
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-6">
                <label>Jam Buka</label>
                <input type="time" name="jam_buka" class="form-control">
              </div>
              <div class="form-group col-md-6">
                <label>Jam Tutup</label>
                <input type="time" name="jam_tutup" class="form-control">
              </div>
            </div>

            <div class="form-group">
              <label>Tautan Google Maps (Embed URL)</label>
              <input type="text" name="lokasi_map" class="form-control" placeholder="Paste Google Maps embed URL di sini">
              <small class="form-text text-muted">
                Dapatkan dari: <a href="https://maps.google.com" target="_blank">Google Maps</a> → Share → Embed a map
              </small>
            </div>

            <button type="submit" name="simpan" class="btn btn-success">
              <i class="fas fa-save"></i> Simpan
            </button>
            <a href="cabang_list.php" class="btn btn-secondary">Kembali</a>
          </form>

        </div>
      </div>
    </div>
  </section>
</div>

<?php include '../../layout/footer.php'; ?>
