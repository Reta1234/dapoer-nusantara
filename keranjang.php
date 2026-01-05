<?php session_start(); include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Keranjang | Dapoer Nusantara</title>
  <link rel="stylesheet" href="dist/css/landing.css">
  <link rel="stylesheet" href="dist/css/loader.css">
  <style>
    .keranjang-page { min-height: 100vh; padding-top: 80px; }
    .keranjang-container { max-width: 900px; margin: 0 auto; padding: 40px 20px; }
    .keranjang-header { text-align: center; margin-bottom: 40px; }
    .keranjang-header h1 { font-size: 32px; color: #333; margin-bottom: 10px; }
    .keranjang-items { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px; }
    .keranjang-items h2 { font-size: 20px; margin-bottom: 20px; color: #333; border-bottom: 2px solid #7a4a2e; padding-bottom: 10px; }
    .item-row { display: flex; justify-content: space-between; align-items: center; padding: 15px 0; border-bottom: 1px solid #f0f0f0; }
    .item-info h3 { font-weight: 600; margin: 0 0 5px 0; color: #333; font-size: 16px; }
    .item-info p { margin: 0; font-size: 13px; color: #666; }
    .item-price { text-align: right; font-weight: 600; color: #7a4a2e; font-size: 16px; }
    .total-box { background: #f9f9f9; padding: 20px; border-radius: 8px; text-align: right; margin-bottom: 20px; }
    .total-box .total-label { font-size: 16px; font-weight: 600; margin-bottom: 8px; }
    .total-box .total-value { font-size: 24px; font-weight: 700; color: #7a4a2e; }
    .button-group { display: flex; gap: 12px; }
    .btn-checkout, .btn-back { flex: 1; padding: 12px; border: none; border-radius: 8px; font-weight: 600; font-size: 16px; cursor: pointer; text-decoration: none; text-align: center; }
    .btn-checkout { background: #7a4a2e; color: white; }
    .btn-checkout:hover { background: #5a3520; }
    .btn-back { background: #f0f0f0; color: #333; }
    .btn-back:hover { background: #e0e0e0; }
    .empty-msg { text-align: center; padding: 60px 20px; }
    .empty-msg h2 { font-size: 24px; margin-bottom: 10px; color: #999; }

    @media (max-width: 768px) {
      .keranjang-page { padding-top: 70px; }
      .keranjang-container { padding: 25px 15px; }
      .keranjang-header h1 { font-size: 24px; }
      .keranjang-items { padding: 18px; }
      .item-row { flex-direction: column; align-items: flex-start; }
      .item-price { text-align: left; margin-top: 8px; width: 100%; }
    }

    @media (max-width: 480px) {
      .keranjang-page { padding-top: 70px; }
      .keranjang-container { padding: 15px 12px; }
      .keranjang-header h1 { font-size: 20px; }
      .keranjang-items { padding: 15px; }
      .item-info h3 { font-size: 14px; }
      .item-info p { font-size: 12px; }
      .item-price { font-size: 14px; }
      .total-box .total-value { font-size: 20px; }
      .button-group { flex-direction: column; gap: 10px; }
      .btn-checkout, .btn-back { padding: 10px; font-size: 14px; }
    }
  </style>
</head>
<body>

<?php include 'layout/loader.php'; ?>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="logo">Dapoer Nusantara</div>
  <ul>
    <li><a href="index.php#kategori">Kategori</a></li>
    <li><a href="index.php#menu">Menu</a></li>
    <li><a href="cabang.php">Cabang</a></li>
    <li><a href="index.php#tentang">Tentang</a></li>
    <li><a href="login.php" class="btn-login">Login</a></li>
  </ul>
</nav>

<div class="keranjang-page">
  <div class="keranjang-container">
    <div class="keranjang-header">
      <h1>🛒 Keranjang Belanja</h1>
      <p>Lihat dan kelola produk di keranjang Anda</p>
    </div>

    <?php if (empty($_SESSION['cart'])): ?>
      <div class="empty-msg">
        <h2>Keranjang Anda kosong</h2>
        <p style="color: #999; margin-bottom: 20px;">Mulai belanja sekarang untuk menambahkan produk ke keranjang</p>
        <a href="index.php" class="btn-primary" style="display: inline-block; padding: 12px 32px;">← Kembali ke Menu</a>
      </div>
    <?php else: ?>
      <div class="keranjang-items">
        <h2>Ringkasan Keranjang</h2>
        <?php $grandTotal = 0; foreach ($_SESSION['cart'] as $id => $qty): 
          $q = mysqli_query($koneksi, "SELECT * FROM produk WHERE id=$id");
          $p = mysqli_fetch_assoc($q);
          $subtotal = $p['harga'] * $qty;
          $grandTotal += $subtotal;
        ?>
          <div class="item-row">
            <div class="item-info">
              <h3><?= htmlspecialchars($p['nama_produk']) ?></h3>
              <p>Rp <?= number_format($p['harga'], 0, ',', '.') ?> × <?= $qty ?> pcs</p>
            </div>
            <div class="item-price">Rp <?= number_format($subtotal, 0, ',', '.') ?></div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="total-box">
        <div class="total-label">Total Harga:</div>
        <div class="total-value">Rp <?= number_format($grandTotal, 0, ',', '.') ?></div>
      </div>

      <div class="button-group">
        <a href="index.php" class="btn-back">← Lanjut Belanja</a>
        <a href="checkout.php" class="btn-checkout">Lanjut Checkout →</a>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- FOOTER -->
<footer>
  <p>© <?= date('Y') ?> Dapoer Nusantara • All Rights Reserved</p>
</footer>

<?php include 'layout/cart.php'; ?>
<script src="dist/js/loader.js"></script>
<script src="dist/js/landing.js"></script>

</body>
</html>
