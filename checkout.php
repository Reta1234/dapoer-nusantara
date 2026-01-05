<?php
session_start();
include 'koneksi.php';

$keranjang = $_SESSION['cart'] ?? [];

if (empty($keranjang)) {
  header('Location: index.php');
  exit;
}

$grandTotal = 0;
foreach ($keranjang as $id => $qty) {
  $q = mysqli_query($koneksi, "SELECT * FROM produk WHERE id=$id");
  $p = mysqli_fetch_assoc($q);
  $grandTotal += $p['harga'] * $qty;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout | Dapoer Nusantara</title>
  <link rel="stylesheet" href="dist/css/landing.css">
  <link rel="stylesheet" href="dist/css/loader.css">
  <style>
    .checkout-container {
      max-width: 900px;
      margin: 100px auto 40px;
      padding: 0 20px;
    }

    .checkout-header {
      text-align: center;
      margin-bottom: 40px;
    }

    .checkout-header h1 {
      font-size: 32px;
      color: #333;
      margin-bottom: 10px;
    }

    .checkout-content {
      display: grid;
      grid-template-columns: 1fr 350px;
      gap: 30px;
    }

    .checkout-items {
      background: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .checkout-items h2 {
      font-size: 20px;
      margin-bottom: 20px;
      color: #333;
      border-bottom: 2px solid #7a4a2e;
      padding-bottom: 10px;
    }

    .item-row {
      display: flex;
      justify-content: space-between;
      padding: 15px 0;
      border-bottom: 1px solid #f0f0f0;
      align-items: center;
    }

    .item-row:last-child {
      border-bottom: none;
    }

    .item-info h3 {
      font-weight: 600;
      margin: 0 0 5px 0;
      color: #333;
      font-size: 16px;
    }

    .item-info p {
      margin: 0;
      font-size: 13px;
      color: #666;
    }

    .item-price {
      text-align: right;
    }

    .item-price .price {
      font-weight: 600;
      color: #7a4a2e;
      font-size: 16px;
      display: block;
      margin-bottom: 5px;
    }

    .item-price .qty {
      font-size: 13px;
      color: #999;
    }

    .checkout-form {
      background: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      height: fit-content;
      position: sticky;
      top: 100px;
    }

    .checkout-form h2 {
      font-size: 18px;
      margin-bottom: 20px;
      color: #333;
      border-bottom: 2px solid #7a4a2e;
      padding-bottom: 10px;
    }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      font-weight: 600;
      margin-bottom: 6px;
      color: #333;
      font-size: 14px;
    }

    .form-group input,
    .form-group textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-family: inherit;
      font-size: 14px;
      box-sizing: border-box;
    }

    .form-group textarea {
      resize: vertical;
      min-height: 80px;
    }

    .form-group input:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: #7a4a2e;
      box-shadow: 0 0 0 3px rgba(122, 74, 46, 0.1);
    }

    .total-section {
      background: #f9f9f9;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
      border: 1px solid #eee;
    }

    .total-row {
      display: flex;
      justify-content: space-between;
      margin-bottom: 8px;
      font-size: 14px;
    }

    .total-row.grand {
      font-size: 16px;
      font-weight: 700;
      color: #7a4a2e;
      border-top: 2px solid #ddd;
      padding-top: 12px;
      margin-top: 12px;
    }

    .btn-checkout {
      width: 100%;
      padding: 12px;
      background: #7a4a2e;
      color: white;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .btn-checkout:hover {
      background: #5a3520;
    }

    .btn-back {
      width: 100%;
      padding: 10px;
      background: #f0f0f0;
      color: #333;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      font-size: 14px;
      cursor: pointer;
      text-decoration: none;
      display: block;
      text-align: center;
      margin-top: 10px;
      transition: background 0.3s ease;
    }

    .btn-back:hover {
      background: #e0e0e0;
    }

    @media (max-width: 768px) {
      .checkout-container { margin-top: 80px; padding: 0 15px; }
      .checkout-header h1 { font-size: 24px; }
      .checkout-content { grid-template-columns: 1fr; gap: 20px; }
      .checkout-form { position: static; top: auto; }
      .item-info h3 { font-size: 14px; }
      .item-info p { font-size: 12px; }
      .item-price .price { font-size: 14px; }
      .checkout-items, .checkout-form { padding: 18px; }
    }

    @media (max-width: 480px) {
      .checkout-container { margin-top: 70px; padding: 0 12px; }
      .checkout-header h1 { font-size: 20px; margin-bottom: 8px; }
      .checkout-header p { font-size: 14px; }
      .item-row { flex-direction: column; align-items: flex-start; padding: 12px 0; }
      .item-price { text-align: left; margin-top: 8px; width: 100%; }
      .total-row { font-size: 13px; }
      .btn-checkout, .btn-back { font-size: 14px; padding: 10px; }
    }
  </style>
</head>
<body>

<?php include 'layout/loader.php'; ?>

<div class="checkout-container">
  <div class="checkout-header">
    <h1>🛒 Checkout</h1>
    <p>Review pesanan Anda sebelum melakukan pembayaran</p>
  </div>

  <div class="checkout-content">
    <!-- ITEMS -->
    <div class="checkout-items">
      <h2>Ringkasan Pesanan</h2>
      
      <?php
      $grandTotal = 0;
      foreach ($keranjang as $id => $qty) {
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
          <div class="item-price">
            <span class="price">Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
            <span class="qty"><?= $qty ?> item</span>
          </div>
        </div>
      <?php } ?>
    </div>

    <!-- FORM CHECKOUT -->
    <form action="checkout_proses.php" method="post" class="checkout-form">
      <h2>Data Pemesan</h2>

      <div class="form-group">
        <label for="nama">Nama Lengkap *</label>
        <input type="text" id="nama" name="nama" required placeholder="Masukkan nama Anda">
      </div>

      <div class="form-group">
        <label for="email">Email *</label>
        <input type="email" id="email" name="email" required placeholder="Email Anda">
      </div>

      <div class="form-group">
        <label for="telepon">No. Telepon *</label>
        <input type="tel" id="telepon" name="telepon" required placeholder="Nomor telepon">
      </div>

      <div class="form-group">
        <label for="alamat">Alamat Pengiriman *</label>
        <textarea id="alamat" name="alamat" required placeholder="Alamat lengkap untuk pengiriman"></textarea>
      </div>

      <!-- TOTAL -->
      <div class="total-section">
        <div class="total-row">
          <span>Subtotal:</span>
          <span>Rp <?= number_format($grandTotal, 0, ',', '.') ?></span>
        </div>
        <div class="total-row">
          <span>Ongkir:</span>
          <span>Rp 0</span>
        </div>
        <div class="total-row grand">
          <span>Total Bayar:</span>
          <span>Rp <?= number_format($grandTotal, 0, ',', '.') ?></span>
        </div>
      </div>

      <button type="submit" class="btn-checkout">Lanjut ke Pembayaran</button>
      <a href="index.php" class="btn-back">← Kembali ke Menu</a>
    </form>
  </div>
</div>

<script src="dist/js/loader.js"></script>
</body>
</html>
