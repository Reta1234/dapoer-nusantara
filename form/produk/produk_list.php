<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../../login.php");
  exit;
}

include '../../koneksi.php';
include '../../layout/header.php';
include '../../layout/sidebar.php';

$data = mysqli_query($koneksi,
  "SELECT p.*, k.nama_kategori 
   FROM produk p 
   LEFT JOIN kategori k ON p.kategori_id = k.id 
   ORDER BY p.id DESC"
);
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1>Data Produk</h1>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">

      <a href="produk_tambah.php" class="btn btn-success mb-3">
        <i class="fas fa-plus"></i> Tambah Produk
      </a>

      <div class="card">
        <div class="card-body table-responsive">
          <table class="table table-bordered table-hover text-center">
            <thead class="bg-dark text-white">
              <tr>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Gambar</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php while($p=mysqli_fetch_assoc($data)) { ?>
              <tr>
                <td><strong><?= $p['nama_produk'] ?></strong></td>
                <td style="text-align: left; max-width: 300px;">
                  <small title="<?= htmlspecialchars($p['deskripsi'] ?? '') ?>">
                    <?= strlen($p['deskripsi']) > 50 ? substr($p['deskripsi'], 0, 50) . '...' : ($p['deskripsi'] ?? '-') ?>
                  </small>
                </td>
                <td><span class="badge badge-info"><?= $p['nama_kategori'] ?? 'Tidak ada' ?></span></td>
                <td><strong>Rp <?= number_format($p['harga']) ?></strong></td>
                <td>
                  <img src="../../src/assets/img/produk/<?= $p['gambar'] ?>" width="80" class="rounded">
                </td>
                <td>
                  <a href="produk_edit.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i>
                  </a>
                  <a href="produk_hapus.php?id=<?= $p['id'] ?>" 
                     onclick="return confirm('Hapus produk ini?')" 
                     class="btn btn-danger btn-sm">
                    <i class="fas fa-trash"></i>
                  </a>
                </td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </section>
</div>

<?php include '../../layout/footer.php'; ?>
