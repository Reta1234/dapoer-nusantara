<?php
session_start();
include 'koneksi.php';
$id = $_GET['id'];

$kategori = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id=$id");
$kat = mysqli_fetch_assoc($kategori);

if (!$kat) {
  header('Location: index.php');
  exit;
}

$produk = mysqli_query(
  $koneksi,
  "SELECT * FROM produk WHERE kategori_id=$id"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $kat['nama_kategori'] ?> | Dapoer Nusantara</title>
  <link rel="stylesheet" href="dist/css/landing.css">
  <link rel="stylesheet" href="dist/css/loader.css">
  <style>
    .kategori-page {
      min-height: 100vh;
      padding-top: 80px;
    }

    .kategori-header {
      background: linear-gradient(135deg, #7a4a2e 0%, #a0622e 100%);
      color: white;
      padding: 40px 20px;
      text-align: center;
      margin-bottom: 40px;
    }

    .kategori-header h1 {
      font-size: 36px;
      margin: 0 0 10px 0;
    }

    .kategori-header p {
      font-size: 16px;
      opacity: 0.9;
      margin: 0;
    }

    .kategori-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px 40px;
    }

    .back-button {
      display: inline-block;
      margin-bottom: 20px;
      padding: 10px 20px;
      background: #f0f0f0;
      color: #333;
      text-decoration: none;
      border-radius: 6px;
      font-weight: 600;
      transition: background 0.3s ease;
    }

    .back-button:hover {
      background: #e0e0e0;
    }

    .menu-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 25px;
    }

    .menu-card {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .menu-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .menu-img {
      width: 100%;
      height: 200px;
      overflow: hidden;
    }

    .menu-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .menu-body {
      padding: 20px;
    }

    .menu-body h3 {
      font-size: 18px;
      margin: 0 0 10px 0;
      color: #333;
      font-weight: 600;
    }

    .menu-body p {
      font-size: 14px;
      color: #666;
      margin: 0 0 15px 0;
      line-height: 1.4;
    }

    .menu-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .price {
      font-size: 18px;
      font-weight: 700;
      color: #7a4a2e;
    }

    .btn-add-cart {
      background: #7a4a2e;
      color: white;
      border: none;
      padding: 10px 16px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
      transition: background 0.3s ease;
    }

    .btn-add-cart:hover {
      background: #5a3520;
    }

    .empty-message {
      text-align: center;
      padding: 60px 20px;
      color: #999;
    }

    .empty-message h2 {
      font-size: 24px;
      margin-bottom: 10px;
    }

    @media (max-width: 768px) {
      .kategori-page { padding-top: 70px; }
      .kategori-header { padding: 30px 15px; margin-bottom: 25px; }
      .kategori-header h1 { font-size: 24px; margin-bottom: 8px; }
      .kategori-header p { font-size: 14px; }
      .kategori-container { padding: 0 15px 30px; }
      .back-button { padding: 8px 16px; font-size: 14px; margin-bottom: 15px; }
      .menu-grid { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 12px; }
    }

    @media (max-width: 480px) {
      .kategori-header { padding: 25px 12px; }
      .kategori-header h1 { font-size: 20px; }
      .kategori-header p { font-size: 13px; }
      .menu-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
      .menu-body { padding: 12px; }
      .menu-body h3 { font-size: 14px; }
      .menu-body p { font-size: 12px; margin-bottom: 10px; }
      .price { font-size: 14px; }
      .btn-add-cart { padding: 8px 12px; font-size: 12px; }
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
    <li><a href="index.php#tentang">Tentang</a></li>
    <li><a href="index.php#kontak">Kontak</a></li>
    <li><a href="login.php" class="btn-login">Login</a></li>
  </ul>
</nav>

<div class="kategori-page">
  <!-- HEADER KATEGORI -->
  <div class="kategori-header">
    <h1><?= htmlspecialchars($kat['nama_kategori']) ?></h1>
    <p>Pilihan menu <?= htmlspecialchars($kat['nama_kategori']) ?> terbaik dari Dapoer Nusantara</p>
  </div>

  <!-- MENU GRID -->
  <div class="kategori-container">
    <a href="index.php" class="back-button">← Kembali ke Beranda</a>

    <?php if (mysqli_num_rows($produk) > 0) { ?>
      <div class="menu-grid">
        <?php while($p = mysqli_fetch_assoc($produk)) { ?>
          <div class="menu-card">
            <div class="menu-img">
              <img src="src/assets/img/produk/<?= htmlspecialchars($p['gambar']) ?>" alt="<?= htmlspecialchars($p['nama_produk']) ?>">
            </div>

            <div class="menu-body">
              <h3><?= htmlspecialchars($p['nama_produk']) ?></h3>
              <p><?= htmlspecialchars($p['deskripsi']) ?></p>

              <div class="menu-footer">
                <span class="price">Rp <?= number_format($p['harga'], 0, ',', '.') ?></span>
                <button
                  class="btn-add-cart"
                  onclick="addToCart(<?= $p['id'] ?>)">
                  + Pesan
                </button>
              </div>
            </div>
          </div>
        <?php } ?>
      </div>
    <?php } else { ?>
      <div class="empty-message">
        <h2>😕 Kategori ini belum ada produk</h2>
        <p>Silakan cek kategori lain</p>
      </div>
    <?php } ?>
  </div>
</div>

<?php include 'layout/cart.php'; ?>
<script src="dist/js/loader.js"></script>
<script src="dist/js/landing.js"></script>
<script>
function addToCart(id) {
  fetch('cart_add.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded'
    },
    body: `id=${id}`
  })
  .then(res => res.json())
  .then(data => {
    const badge = document.getElementById('cartCount');
    if (badge) badge.textContent = data.total;
    alert('Produk ditambahkan ke keranjang!');
  });
}
</script>

</body>
</html>
