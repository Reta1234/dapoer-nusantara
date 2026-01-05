<?php session_start(); ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dapoer Nusantara | Cita Rasa Tradisional</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="dist/css/landing.css">
  <link rel="stylesheet" href="dist/css/loader.css">
</head>
<body>

<?php include 'layout/loader.php'; ?>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="logo">Dapoer Nusantara</div>
  <ul>
    <li><a href="#kategori">Kategori</a></li>
    <li><a href="#menu">Menu</a></li>
    <li><a href="cabang.php">Cabang</a></li>
    <li><a href="#tentang">Tentang</a></li>
    <li><a href="login.php" class="btn-login">Login</a></li>
  </ul>
</nav>

<!-- HERO -->
<section class="hero-carousel">

  <div class="hero-slide active"
       style="background-image:url('src/assets/img/hero/hero1.jpeg')"></div>

  <div class="hero-slide"
       style="background-image:url('src/assets/img/hero/hero2.jpg')"></div>

  <div class="hero-slide"
       style="background-image:url('src/assets/img/hero/hero3.jpg')"></div>

  <div class="hero-overlay"></div>

  <div class="hero-content">
    <h1>Cita Rasa Asli Nusantara</h1>
    <p>Masakan tradisional dengan sentuhan modern</p>
    <a href="#menu" class="btn-primary">Lihat Menu</a>
  </div>

</section>


<?php
include 'koneksi.php';

$kategori = mysqli_query($koneksi,"SELECT * FROM kategori");
$produk = mysqli_query($koneksi,"SELECT * FROM produk LIMIT 8");
?>

<!-- KATEGORI -->
<section id="kategori" class="section kategori-section">
  <h2 class="section-title fade-up">Kategori Menu</h2>

  <p class="section-desc fade-up" style="text-align: center; max-width: 600px; margin: 0 auto 40px;">
    Jelajahi berbagai kategori menu khas Nusantara
  </p>

  <div class="kategori-grid">
    <?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
      <a href="kategori.php?id=<?= $k['id'] ?>" class="kategori-card fade-up">

        <div class="kategori-img">
          <img src="src/assets/img/kategori/<?= $k['gambar'] ?>" alt="<?= $k['nama_kategori'] ?>">
        </div>

        <div class="kategori-body">
          <h3><?= $k['nama_kategori'] ?></h3>
          <span>Lihat Menu</span>
        </div>

      </a>
    <?php } ?>
  </div>
</section>


<!-- MENU -->
<section id="menu" class="section">
  <h2 class="section-title fade-up">Menu Unggulan</h2>

  <p class="section-desc fade-up" style="text-align: center; max-width: 600px; margin: 0 auto 40px;">
    Nikmati pilihan menu terbaik dari Dapoer Nusantara yang diracik dengan
    bahan berkualitas, cita rasa autentik, dan sentuhan khas masakan Indonesia.
  </p>

  <div class="menu-grid">
    <?php while($p = mysqli_fetch_assoc($produk)) { ?>
      <div class="menu-card fade-up">
        <div class="menu-img">
          <img src="src/assets/img/produk/<?= $p['gambar'] ?>" alt="<?= $p['nama_produk'] ?>">
        </div>

        <div class="menu-body">
          <h3><?= $p['nama_produk'] ?></h3>
          <p><?= $p['deskripsi'] ?></p>

          <div class="menu-footer">
            <span class="price">Rp <?= number_format($p['harga'],0,',','.') ?></span>
            <button
              class="btn-primary btn-add-cart"
              data-id="<?= $p['id'] ?>">
              Pesan
            </button>


          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</section>


<!-- CABANG -->
<section class="section cabang-section">
  <h2 class="section-title fade-up">Kunjungi Cabang Kami</h2>

  <p class="section-desc fade-up" style="text-align: center; max-width: 600px; margin: 0 auto 40px;">
    Temukan lokasi Dapoer Nusantara terdekat untuk menikmati pengalaman kuliner terbaik
  </p>

  <div class="cabang-preview-grid">
    <?php 
      $cabang = mysqli_query($koneksi,"SELECT * FROM cabang LIMIT 3");
      while($c = mysqli_fetch_assoc($cabang)) { 
    ?>
      <div class="cabang-preview-card fade-up">
        <div class="cabang-preview-header">
          <h4><?= htmlspecialchars($c['nama_cabang']) ?></h4>
        </div>
        <div class="cabang-preview-body">
          <p style="margin-bottom: 10px; font-size: 13px; color: #666;">
            <i class="fas fa-map-marker-alt" style="color: #7a4a2e; margin-right: 8px;"></i>
            <?= strlen($c['alamat']) > 50 ? substr($c['alamat'], 0, 50) . '...' : $c['alamat'] ?>
          </p>
          <p style="margin-bottom: 8px; font-size: 13px; color: #666;">
            <i class="fas fa-phone" style="color: #7a4a2e; margin-right: 8px;"></i>
            <?= $c['telepon'] ?>
          </p>
          <?php if($c['jam_buka'] && $c['jam_tutup']) { ?>
          <p style="margin-bottom: 0; font-size: 13px; color: #7a4a2e; font-weight: 600;">
            <i class="fas fa-clock" style="margin-right: 8px;"></i>
            <?= $c['jam_buka'] ?> - <?= $c['jam_tutup'] ?>
          </p>
          <?php } ?>
        </div>
      </div>
    <?php } ?>
  </div>

  <div style="text-align: center; margin-top: 40px;">
    <a href="cabang.php" class="btn-primary" style="display: inline-block; padding: 12px 32px;">
      Lihat Semua Cabang →
    </a>
  </div>
</section>


<!-- TENTANG -->
<section id="tentang" class="section dark">
  <div class="content fade-up">
    <h2>Tentang Kami</h2>
    <p>
      Dapoer Nusantara menghadirkan kekayaan rasa masakan Indonesia
      dengan kualitas terbaik dan pelayanan profesional.
    </p>
  </div>
</section>

<!-- FOOTER -->
<footer id="kontak">
  <p>© <?= date('Y') ?> Dapoer Nusantara • All Rights Reserved</p>
</footer>



<?php include 'layout/cart.php'; ?>
<script src="dist/js/loader.js"></script>
<script src="dist/js/landing.js"></script>

</body>
</html>
