<?php
/**
 * Dapoer Nusantara - Auto Setup Script
 * Cek database, create tables, generate placeholder images
 */
header('Content-Type: text/html; charset=utf-8');

// Check PHP version
$php_ok = version_compare(PHP_VERSION, '5.6.0', '>=') ? '✓' : '✗';

// Check MySQL extension
$mysql_ok = extension_loaded('mysqli') ? '✓' : '✗';

// Check database connection
$db_ok = false;
$db_msg = '';
$koneksi = null;

try {
  $koneksi = new mysqli('localhost', 'root', '', 'reta');
  if ($koneksi->connect_error) {
    $db_msg = "Koneksi gagal: " . $koneksi->connect_error;
  } else {
    $db_ok = true;
    $db_msg = "Database reta berhasil terkoneksi";
  }
} catch (Exception $e) {
  $db_msg = "Error: " . $e->getMessage();
}

// Try to create database if not exists
$create_db_msg = '';
if (!$db_ok) {
  try {
    $temp_conn = new mysqli('localhost', 'root', '');
    if (!$temp_conn->connect_error) {
      $temp_conn->query("CREATE DATABASE IF NOT EXISTS reta");
      $temp_conn->select_db('reta');
      
      // Create tables
      $queries = [
        "CREATE TABLE IF NOT EXISTS kategori (
          id INT AUTO_INCREMENT PRIMARY KEY,
          nama_kategori VARCHAR(100) NOT NULL,
          gambar VARCHAR(100)
        )",
        "CREATE TABLE IF NOT EXISTS produk (
          id INT AUTO_INCREMENT PRIMARY KEY,
          nama_produk VARCHAR(100) NOT NULL,
          deskripsi TEXT,
          harga INT,
          gambar VARCHAR(100),
          kategori_id INT,
          FOREIGN KEY (kategori_id) REFERENCES kategori(id)
        )",
        "CREATE TABLE IF NOT EXISTS cabang (
          id INT AUTO_INCREMENT PRIMARY KEY,
          nama_cabang VARCHAR(100) NOT NULL,
          alamat TEXT,
          telepon VARCHAR(20),
          email VARCHAR(100),
          jam_buka VARCHAR(5),
          jam_tutup VARCHAR(5),
          lokasi_map TEXT,
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        "CREATE TABLE IF NOT EXISTS laporan_pemesanan (
          id INT AUTO_INCREMENT PRIMARY KEY,
          nama_pemesan VARCHAR(100),
          email VARCHAR(100),
          telepon VARCHAR(20),
          alamat TEXT,
          nama_produk VARCHAR(100),
          harga INT,
          qty INT,
          subtotal INT,
          tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          status VARCHAR(50)
        )",
        "CREATE TABLE IF NOT EXISTS tbl_login (
          id INT AUTO_INCREMENT PRIMARY KEY,
          username VARCHAR(50) UNIQUE,
          password VARCHAR(100),
          role VARCHAR(20)
        )"
      ];
      
      foreach ($queries as $q) {
        $temp_conn->query($q);
      }
      
      // Insert sample data
      $temp_conn->query("INSERT IGNORE INTO kategori (id, nama_kategori, gambar) VALUES 
        (1, 'Makanan', 'makanan.jpg'),
        (2, 'Minuman', 'minuman.jpg')");
      
      $temp_conn->query("INSERT IGNORE INTO tbl_login (username, password, role) VALUES
        ('admin', 'admin123', 'admin')");
      
      $temp_conn->query("INSERT IGNORE INTO produk (nama_produk, deskripsi, harga, gambar, kategori_id) VALUES 
        ('Rendang', 'Khas Sumatera Barat', 45000, 'rendang.jpg', 1),
        ('Nasi Goreng', 'Mudah ditemui', 35000, 'nasigoreng.jpg', 1),
        ('Sate Ayam', 'Dengan bumbu kacang', 40000, 'sateayam.jpg', 1),
        ('Bakso', 'Digemari semua kalangan', 30000, 'bakso.jpg', 1),
        ('Gudeg', 'Ikonik Yogyakarta', 38000, 'gudeg.jpg', 1),
        ('Gado-Gado', 'Salad Indonesia', 25000, 'gadogado.jpg', 1),
        ('Es Cendol', 'Segar dan manis', 15000, 'escendol.jpg', 2),
        ('Es Teh Manis', 'Minuman umum', 12000, 'estehmanis.jpg', 2),
        ('Kopi Tubruk', 'Kopi tradisional', 20000, 'kopitubruk.jpg', 2),
        ('Wedang Jahe', 'Menghangatkan tubuh', 14000, 'wedangjahe.jpg', 2),
        ('Es Campur', 'Segar dengan isian', 18000, 'escampur.jpg', 2)");
      
      $temp_conn->close();
      $create_db_msg = "✓ Database dan tabel berhasil dibuat! Silakan refresh halaman.";
      $db_ok = true;
    }
  } catch (Exception $e) {
    $create_db_msg = "⚠ Error membuat database: " . $e->getMessage();
  }
}

// Create placeholder images
$img_dirs = [
  'src/assets/img/hero',
  'src/assets/img/produk',
  'src/assets/img/kategori'
];

$img_msg = [];
foreach ($img_dirs as $dir) {
  if (!is_dir($dir)) {
    @mkdir($dir, 0755, true);
    $img_msg[] = "✓ Folder $dir dibuat";
  }
}

// Create simple placeholder PNG
function createPlaceholderImage($path, $width = 400, $height = 300, $text = 'Image') {
  if (file_exists($path)) return false;
  
  $img = imagecreatetruecolor($width, $height);
  $bg = imagecolorallocate($img, 240, 240, 240);
  $text_color = imagecolorallocate($img, 100, 100, 100);
  
  imagefill($img, 0, 0, $bg);
  imagestring($img, 2, 10, 10, $text, $text_color);
  
  imagepng($img, $path);
  imagedestroy($img);
  
  return true;
}

$placeholder_files = [
  'src/assets/img/hero/hero1.jpeg' => 'Hero 1',
  'src/assets/img/hero/hero2.jpg' => 'Hero 2',
  'src/assets/img/hero/hero3.jpg' => 'Hero 3',
  'src/assets/img/produk/rendang.jpg' => 'Rendang',
  'src/assets/img/produk/nasigoreng.jpg' => 'Nasi Goreng',
  'src/assets/img/kategori/makanan.jpg' => 'Makanan',
  'src/assets/img/kategori/minuman.jpg' => 'Minuman'
];

foreach ($placeholder_files as $path => $text) {
  if (createPlaceholderImage($path, 400, 300, $text)) {
    $img_msg[] = "✓ Created: $path";
  }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Setup Dapoer Nusantara</title>
  <style>
    *{margin:0;padding:0;box-sizing:border-box}
    body{font-family:Poppins,system-ui,Arial,sans-serif;background:#f5f1ed;padding:40px 20px}
    .container{max-width:600px;margin:0 auto;background:#fff;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,0.1);padding:40px}
    h1{color:#7a4a2e;margin-bottom:10px;font-size:28px}
    .subtitle{color:#666;margin-bottom:30px;font-size:14px}
    .section{margin-bottom:25px}
    .section-title{font-weight:700;color:#333;margin-bottom:12px;font-size:16px}
    .item{padding:8px 0;font-size:14px;line-height:1.6}
    .success{color:#2e7d32}
    .error{color:#c62828}
    .warning{color:#f57c00}
    .status-box{background:#f9f9f9;border-left:4px solid #7a4a2e;padding:16px;border-radius:6px;margin-bottom:20px}
    .btn{display:inline-block;padding:12px 28px;background:#7a4a2e;color:#fff;text-decoration:none;border-radius:8px;font-weight:600;margin-top:20px;border:none;cursor:pointer;font-size:15px}
    .btn:hover{background:#5a3520;transform:translateY(-2px);box-shadow:0 6px 16px rgba(122,74,46,0.2)}
  </style>
</head>
<body>

<div class="container">
  <h1>⚙️ Setup Dapoer Nusantara</h1>
  <p class="subtitle">Periksa dan konfigurasi project Anda</p>

  <div class="status-box">
    <div class="section-title">Status Sistem</div>
    <div class="item"><span class="<?= $php_ok === '✓' ? 'success' : 'error' ?>">$php_ok PHP Version</span> (<?= PHP_VERSION ?>)</div>
    <div class="item"><span class="<?= $mysql_ok === '✓' ? 'success' : 'error' ?>">$mysql_ok MySQLi Extension</span></div>
    <div class="item"><span class="<?= $db_ok ? 'success' : 'warning' ?>">$db_msg</span></div>
  </div>

  <?php if ($create_db_msg): ?>
  <div class="status-box" style="border-left-color: #2e7d32;">
    <span class="success">$create_db_msg</span>
  </div>
  <?php endif; ?>

  <div class="section">
    <div class="section-title">Database</div>
    <?php if ($db_ok): ?>
      <div class="item success">✓ Database siap digunakan</div>
      <div class="item" style="font-size:12px;color:#999;margin-top:8px;">
        Hostname: localhost<br>
        User: root<br>
        Database: reta
      </div>
    <?php else: ?>
      <div class="item warning">⚠ Database belum siap</div>
      <div class="item" style="font-size:13px;margin-top:8px;">
        Pastikan MySQL sudah running dan akses berikut berhasil:
        <code style="display:block;background:#f5f5f5;padding:8px;margin-top:8px;border-radius:4px;">mysql -u root</code>
      </div>
    <?php endif; ?>
  </div>

  <div class="section">
    <div class="section-title">Gambar Placeholder</div>
    <?php if (!empty($img_msg)): ?>
      <?php foreach ($img_msg as $msg): ?>
        <div class="item success">$msg</div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="item" style="color:#999;">Semua gambar sudah ada</div>
    <?php endif; ?>
  </div>

  <div class="section">
    <div class="section-title">Next Steps</div>
    <div class="item">1. Pastikan MySQL/XAMPP running</div>
    <div class="item">2. Buka http://localhost/reta/ atau http://localhost:8000</div>
    <div class="item">3. Jika loading page muncul, tunggu 5 detik akan auto-hide</div>
    <div class="item">4. Login admin: username=<strong>admin</strong>, password=<strong>admin123</strong></div>
  </div>

  <a href="../../index.php" class="btn">→ Kembali ke Halaman Utama</a>
</div>

</body>
</html>
