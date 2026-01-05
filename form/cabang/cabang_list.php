<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../../login.php");
  exit;
}

include '../../koneksi.php';
include '../../layout/header.php';
include '../../layout/sidebar.php';

$data = mysqli_query($koneksi, "SELECT * FROM cabang ORDER BY id DESC");
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1>Data Cabang</h1>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">

      <a href="cabang_tambah.php" class="btn btn-success mb-3">
        <i class="fas fa-plus"></i> Tambah Cabang
      </a>

      <div class="card">
        <div class="card-body table-responsive">
          <table class="table table-bordered table-hover">
            <thead class="bg-dark text-white">
              <tr>
                <th>Nama Cabang</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Email</th>
                <th>Jam Operasional</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php while($c = mysqli_fetch_assoc($data)) { ?>
              <tr>
                <td><strong><?= htmlspecialchars($c['nama_cabang']) ?></strong></td>
                <td style="max-width: 250px;">
                  <small><?= strlen($c['alamat']) > 60 ? substr($c['alamat'], 0, 60) . '...' : $c['alamat'] ?></small>
                </td>
                <td><?= $c['telepon'] ?></td>
                <td><?= $c['email'] ?? '-' ?></td>
                <td>
                  <span class="badge badge-info">
                    <?= $c['jam_buka'] ?? '-' ?> - <?= $c['jam_tutup'] ?? '-' ?>
                  </span>
                </td>
                <td>
                  <a href="cabang_edit.php?id=<?= $c['id'] ?>" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i>
                  </a>
                  <a href="cabang_hapus.php?id=<?= $c['id'] ?>" 
                     onclick="return confirm('Hapus cabang ini?')" 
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
