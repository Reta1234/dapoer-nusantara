# Setup Dapoer Nusantara di Local

Ikuti langkah-langkah berikut untuk menjalankan project di laptop lokal:

## 1. Database Setup
```bash
# Pastikan XAMPP sudah jalan (Apache + MySQL)
# Buka phpMyAdmin atau command line MySQL

# Restore database dari file:
mysql -u root < db/db_uas.sql

# Atau manual:
# 1. Buat database baru: CREATE DATABASE reta;
# 2. Import file db/db_uas.sql ke database reta
```

**Default DB credentials (sesuai koneksi.php):**
- Host: localhost
- User: root
- Password: (kosong)
- Database: reta

## 2. File Structure Check
Pastikan folder ini lengkap:
```
reta/
├── src/assets/img/
│   ├── hero/          (gambar hero carousel)
│   ├── produk/        (gambar produk)
│   └── kategori/      (gambar kategori)
├── dist/
│   ├── css/
│   ├── js/
│   └── img/
├── form/              (admin pages)
├── layout/            (shared components)
├── db/                (database file)
└── index.php
```

Jika ada folder yang kosong/hilang, copy dari:
- `src/assets/img/hero/` → pastikan ada image jpg/png
- `src/assets/img/produk/` → pastikan ada placeholder images
- `src/assets/img/kategori/` → pastikan ada images untuk Makanan & Minuman

## 3. Run Local Server
```bash
# Buka terminal di folder reta
cd C:\xampp\htdocs\reta

# Jalankan PHP server:
php -S localhost:8000

# Atau gunakan XAMPP:
# - Start Apache + MySQL di XAMPP Control Panel
# - Buka: http://localhost/reta/
```

## 4. Check di Browser
Buka salah satu URL:
- http://localhost:8000/index.php (atau http://localhost/reta/)
- Jika loading page stuck: buka DevTools (F12) > Console tab, lihat error apa

## 5. Troubleshooting

### Loading Page Stuck
- Check browser console (F12 > Console) untuk error
- Loading page akan auto-hide setelah 5 detik (fallback timeout)
- Jika masih stuck, check:
  - Database connection (test di halaman)
  - Image files di src/assets/img/ ada atau tidak
  - PHP error di server console

### Database Connection Error
- Verifikasi credentials di `koneksi.php` sesuai dengan setup MySQL lokal
- Test connection: akses `form/produk/produk_list.php` (butuh login dulu)

### Image Not Found
- Pastikan file gambar benar di folder:
  - `src/assets/img/produk/rendang.jpg`
  - `src/assets/img/kategori/makanan.jpg`
- Atau ganti nama di database sesuai file yang ada

### White Screen / No Output
- Check: `php -i` untuk verify PHP version
- Check XAMPP error log di `C:\xampp\apache\logs\error.log`
- Check MySQL: pastikan service jalan

## 6. Admin Login
Setelah database restored:
- URL: `http://localhost:8000/form/auth/login.php`
- User: lihat di `db/db_uas.sql` (tbl_login)
- Default biasanya: admin / admin123 (sesuaikan dengan db dump)

---

**Jika masih error, buka DevTools (F12) Console tab dan screenshot error message-nya!**
