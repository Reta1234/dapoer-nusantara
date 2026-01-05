<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../../login.php");
  exit;
}

include '../../layout/header.php';
include '../../layout/sidebar.php';
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1>Dashboard Laporan</h1>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">

        <!-- LAPORAN PEMESANAN -->
        <div class="col-md-4">
          <div class="card card-primary">
            <div class="card-body text-center">
              <i class="fas fa-shopping-cart fa-3x mb-3"></i>
              <h5>Laporan Pemesanan</h5>
              <p>Data pemesanan pelanggan</p>
              <a href="lap_pemesanan.php" class="btn btn-primary btn-sm">
                Lihat Laporan
              </a>
            </div>
          </div>
        </div>

        <!-- NANTI BISA Nambah -->
        <!--
        <div class="col-md-4">
          <div class="card card-success">
            <div class="card-body text-center">
              <i class="fas fa-chart-line fa-3x mb-3"></i>
              <h5>Laporan Penjualan</h5>
              <a href="lap_penjualan.php" class="btn btn-success btn-sm">
                Lihat
              </a>
            </div>
          </div>
        </div>
        -->

      </div>
    </div>
  </section>
</div>

<?php include '../../layout/footer.php'; ?>
