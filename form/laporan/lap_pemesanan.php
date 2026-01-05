<?php
include '../../koneksi.php';
include '../../layout/header.php';
include '../../layout/sidebar.php';
?>

<div class="content-wrapper">

  <section class="content-header">
    <div class="container-fluid">
      <h4 class="mb-3">Laporan Pemesanan</h4>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">

      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>No</th>
            <th>Produk</th>
            <th>Harga</th>
            <th>Tanggal</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $data = mysqli_query($koneksi,"
            SELECT * FROM laporan_pemesanan ORDER BY tanggal DESC
          ");
          $no = 1;
          while($d = mysqli_fetch_assoc($data)) {
          ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['nama_produk'] ?></td>
            <td>Rp <?= number_format($d['harga'],0,',','.') ?></td>
            <td><?= $d['tanggal'] ?></td>
            <td><?= $d['status'] ?></td>
          </tr>
          <?php } ?>
        </tbody>
      </table>

      <a href="lap_pemesanan_cetak.php" class="btn btn-danger mt-3">
        <i class="fas fa-file-pdf"></i> Export PDF
      </a>

    </div>
  </section>

</div>

<?php include '../../layout/footer.php'; ?>
