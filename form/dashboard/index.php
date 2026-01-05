<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../../login.php");
  exit;
}

include '../../layout/header.php';
include '../../layout/sidebar.php';
?>

<style>
/* ===== DASHBOARD CUSTOM STYLE ===== */
.content-wrapper {
  background: #f4f6f9;
}

.dashboard-title h1 {
  font-weight: 700;
}

.dashboard-title p {
  color: #6c757d;
  margin-top: 5px;
}

/* Small box improvement */
.small-box {
  border-radius: 15px;
  box-shadow: 0 10px 25px rgba(0,0,0,.08);
  transition: transform .25s ease, box-shadow .25s ease;
}

.small-box:hover {
  transform: translateY(-6px);
  box-shadow: 0 15px 35px rgba(0,0,0,.15);
}

.small-box .inner h3 {
  font-size: 40px;
  margin-bottom: 10px;
}

.small-box .inner p {
  font-size: 18px;
  font-weight: 600;
}

.small-box-footer {
  font-weight: 600;
  border-bottom-left-radius: 15px;
  border-bottom-right-radius: 15px;
}
</style>

<div class="content-wrapper">

  <!-- HEADER -->
  <section class="content-header">
    <div class="container-fluid">
      <h1>Dashboard</h1>
      <p>Selamat datang, <b><?= $_SESSION['admin']; ?></b> 👋</p>
    </div>
  </section>

  <!-- CONTENT -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">

        <!-- PRODUK -->
        <div class="col-lg-4 col-6">
          <div class="small-box bg-info">
            <div class="inner">
              <h3>📦</h3>
              <p>Data Produk</p>
            </div>
            <a href="../produk/produk_list.php" class="small-box-footer">
              Kelola Produk <i class="fas fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>

        <!-- LAPORAN -->
        <div class="col-lg-4 col-6">
          <div class="small-box bg-success">
            <div class="inner">
              <h3>📄</h3>
              <p>Laporan</p>
            </div>
            <a href="../laporan/" class="small-box-footer">
              Lihat Laporan <i class="fas fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>

        <!-- LOGOUT -->
        <div class="col-lg-4 col-6">
          <div class="small-box bg-danger">
            <div class="inner">
              <h3>🚪</h3>
              <p>Logout</p>
            </div>
            <a href="../../logout.php" class="small-box-footer">
              Keluar Sistem <i class="fas fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>

      </div>
    </div>
  </section>
</div>

<?php include '../../layout/footer.php'; ?>
