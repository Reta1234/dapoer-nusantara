<?php
session_start();
include 'koneksi.php';

$cabang_data = mysqli_query($koneksi, "SELECT * FROM cabang ORDER BY id");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cabang Kami | Dapoer Nusantara</title>
  <link rel="stylesheet" href="dist/css/landing.css">
  <link rel="stylesheet" href="dist/css/loader.css">
  <style>
    .cabang-page {
      min-height: 100vh;
      padding-top: 80px;
    }

    .page-header {
      background: linear-gradient(135deg, #7a4a2e 0%, #a0622e 100%);
      color: white;
      padding: 60px 20px 40px;
      text-align: center;
      margin-bottom: 50px;
    }

    .page-header h1 {
      font-size: 42px;
      margin: 0 0 15px 0;
      font-weight: 700;
    }

    .page-header p {
      font-size: 18px;
      margin: 0;
      opacity: 0.95;
      max-width: 600px;
      margin: 0 auto;
    }

    .cabang-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px 60px;
    }

    .cabang-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
      gap: 30px;
      margin-bottom: 40px;
    }

    .cabang-card {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .cabang-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 30px rgba(0,0,0,0.15);
    }

    .cabang-header {
      background: linear-gradient(135deg, #7a4a2e 0%, #5a3520 100%);
      color: white;
      padding: 25px;
      border-bottom: 4px solid #d4a574;
    }

    .cabang-header h3 {
      margin: 0 0 5px 0;
      font-size: 22px;
      font-weight: 700;
    }

    .cabang-badge {
      display: inline-block;
      background: rgba(255,255,255,0.2);
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
      margin-top: 5px;
    }

    .cabang-body {
      padding: 25px;
    }

    .cabang-info {
      margin-bottom: 18px;
      display: flex;
      gap: 12px;
    }

    .cabang-info-icon {
      font-size: 18px;
      width: 24px;
      text-align: center;
      color: #7a4a2e;
      flex-shrink: 0;
    }

    .cabang-info-text {
      flex: 1;
    }

    .cabang-info-label {
      font-size: 12px;
      color: #999;
      text-transform: uppercase;
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    .cabang-info-value {
      font-size: 15px;
      color: #333;
      font-weight: 500;
      line-height: 1.4;
      word-break: break-word;
    }

    .cabang-jam {
      background: #f5f5f5;
      padding: 12px;
      border-radius: 6px;
      text-align: center;
      margin: 15px 0;
    }

    .cabang-jam-label {
      font-size: 12px;
      color: #999;
      margin-bottom: 5px;
    }

    .cabang-jam-time {
      font-size: 16px;
      font-weight: 700;
      color: #7a4a2e;
    }

    .cabang-map {
      margin-top: 20px;
      border-top: 1px solid #eee;
      padding-top: 20px;
    }

    .cabang-map-btn {
      display: inline-block;
      background: #7a4a2e;
      color: white;
      padding: 10px 20px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 600;
      font-size: 14px;
      transition: background 0.3s ease;
      width: 100%;
      text-align: center;
    }

    .cabang-map-btn:hover {
      background: #5a3520;
      text-decoration: none;
      color: white;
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
      .cabang-page { padding-top: 70px; }
      .page-header { padding: 40px 15px 30px; margin-bottom: 30px; }
      .page-header h1 { font-size: 26px; margin-bottom: 10px; }
      .page-header p { font-size: 14px; max-width: 100%; }
      .cabang-container { padding: 0 15px 40px; }
      .cabang-grid { grid-template-columns: 1fr; gap: 18px; }
      .cabang-header { padding: 18px; }
      .cabang-header h3 { font-size: 18px; }
      .cabang-body { padding: 18px; }
      .cabang-info-label { font-size: 11px; }
      .cabang-info-value { font-size: 13px; }
    }

    @media (max-width: 480px) {
      .page-header { padding: 30px 12px 25px; }
      .page-header h1 { font-size: 22px; }
      .page-header p { font-size: 13px; }
      .cabang-container { padding: 0 12px 30px; }
      .cabang-header h3 { font-size: 16px; }
      .cabang-map-btn { padding: 8px 12px; font-size: 13px; }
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
    <li><a href="cabang.php" class="active">Cabang</a></li>
    <li><a href="index.php#tentang">Tentang</a></li>
    <li><a href="login.php" class="btn-login">Login</a></li>
  </ul>
</nav>

<div class="cabang-page">
  <!-- PAGE HEADER -->
  <div class="page-header">
    <h1>🏪 Kunjungi Cabang Kami</h1>
    <p>Temukan lokasi Dapoer Nusantara terdekat dan nikmati cita rasa autentik nusantara</p>
  </div>

  <!-- CABANG LIST -->
  <div class="cabang-container">
    <?php if(mysqli_num_rows($cabang_data) > 0) { ?>
      <div class="cabang-grid">
        <?php while($c = mysqli_fetch_assoc($cabang_data)) { ?>
          <div class="cabang-card">
            <!-- HEADER CARD -->
            <div class="cabang-header">
              <h3><?= htmlspecialchars($c['nama_cabang']) ?></h3>
              <span class="cabang-badge">📍 Cabang</span>
            </div>

            <!-- BODY CARD -->
            <div class="cabang-body">
              <!-- ALAMAT -->
              <div class="cabang-info">
                <div class="cabang-info-icon">📍</div>
                <div class="cabang-info-text">
                  <div class="cabang-info-label">Alamat</div>
                  <div class="cabang-info-value"><?= htmlspecialchars($c['alamat']) ?></div>
                </div>
              </div>

              <!-- TELEPON -->
              <div class="cabang-info">
                <div class="cabang-info-icon">☎️</div>
                <div class="cabang-info-text">
                  <div class="cabang-info-label">Telepon</div>
                  <div class="cabang-info-value">
                    <a href="tel:<?= htmlspecialchars($c['telepon']) ?>" style="color: #7a4a2e; text-decoration: none;">
                      <?= htmlspecialchars($c['telepon']) ?>
                    </a>
                  </div>
                </div>
              </div>

              <!-- EMAIL -->
              <?php if($c['email']) { ?>
              <div class="cabang-info">
                <div class="cabang-info-icon">✉️</div>
                <div class="cabang-info-text">
                  <div class="cabang-info-label">Email</div>
                  <div class="cabang-info-value">
                    <a href="mailto:<?= htmlspecialchars($c['email']) ?>" style="color: #7a4a2e; text-decoration: none;">
                      <?= htmlspecialchars($c['email']) ?>
                    </a>
                  </div>
                </div>
              </div>
              <?php } ?>

              <!-- JAM OPERASIONAL -->
              <?php if($c['jam_buka'] && $c['jam_tutup']) { ?>
              <div class="cabang-jam">
                <div class="cabang-jam-label">⏰ JAM OPERASIONAL</div>
                <div class="cabang-jam-time"><?= $c['jam_buka'] ?> - <?= $c['jam_tutup'] ?></div>
              </div>
              <?php } ?>

              <!-- MAP BUTTON -->
              <?php if($c['lokasi_map']) { ?>
              <div class="cabang-map">
                <a href="<?= htmlspecialchars($c['lokasi_map']) ?>" target="_blank" class="cabang-map-btn">
                  🗺️ Buka di Google Maps
                </a>
              </div>
              <?php } ?>
            </div>
          </div>
        <?php } ?>
      </div>
    <?php } else { ?>
      <div class="empty-message">
        <h2>😕 Belum ada cabang</h2>
        <p>Silakan kembali lagi nanti</p>
      </div>
    <?php } ?>
  </div>
</div>

<!-- FOOTER -->
<footer>
  <p>© <?= date('Y') ?> Dapoer Nusantara • All Rights Reserved</p>
</footer>

<script src="dist/js/loader.js"></script>

</body>
</html>
