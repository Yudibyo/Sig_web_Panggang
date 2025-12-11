# 🚀 Quick Start - SIG Desa Panggang

## Langkah Cepat untuk Menjalankan Aplikasi

### ⚡ Untuk Windows XAMPP:

#### 1. Install Composer (jika belum ada)
Download dari: https://getcomposer.org/download/

#### 2. Install Dependencies
```bash
composer install
```

#### 3. Setup Environment
```bash
copy .env.example .env
```

Edit file `.env` dan ubah:
```
DB_DATABASE=sig_panggang
DB_USERNAME=root
DB_PASSWORD=
```

#### 4. Generate Key
```bash
php artisan key:generate
```

#### 5. Buat Database di phpMyAdmin
- Buka: http://localhost/phpmyadmin
- Buat database baru: `sig_panggang`
- Collation: `utf8mb4_unicode_ci`

ATAU via SQL:
```sql
CREATE DATABASE sig_panggang CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

#### 6. Jalankan Migration & Seeder
```bash
php artisan migrate
php artisan db:seed
```

#### 7. Setup Storage Link
```bash
php artisan storage:link
```

#### 8. Jalankan Server
```bash
php artisan serve
```

Akses di browser: **http://localhost:8000**

---

## ✅ Checklist Sebelum Menjalankan:

- [ ] PHP >= 8.1 terinstall
- [ ] Composer terinstall
- [ ] MySQL/XAMPP running
- [ ] Database `sig_panggang` sudah dibuat
- [ ] File `.env` sudah dibuat dari `.env.example`
- [ ] `composer install` sudah dijalankan
- [ ] `php artisan key:generate` sudah dijalankan
- [ ] `php artisan migrate` sudah dijalankan
- [ ] `php artisan db:seed` sudah dijalankan

---

## 🔑 Login Default

**Email:** `admin@panggang.desa.id`  
**Password:** `admin123`

**⚠️ PENTING:** Ganti password setelah login pertama!

---

## 📱 Halaman yang Tersedia

| Halaman | URL |
|---------|-----|
| Home | http://localhost:8000 |
| Peta | http://localhost:8000/peta |
| Laporan | http://localhost:8000/laporan |
| Tentang | http://localhost:8000/tentang |
| Login Admin | http://localhost:8000/login |
| Dashboard Admin | http://localhost:8000/admin/dashboard |

---

## 🛠️ Troubleshooting Cepat

### Error: "Class 'PDO' not found"
- Buka file `php.ini` di folder XAMPP
- Uncomment (hapus tanda `;`) baris: `extension=pdo_mysql`
- Restart Apache di XAMPP

### Error: "No application encryption key"
```bash
php artisan key:generate
```

### Error: "Storage link failed"
```bash
php artisan storage:link
```

### Error: Database connection failed
- Pastikan MySQL/XAMPP sudah running
- Cek username/password di file `.env`
- Pastikan database `sig_panggang` sudah dibuat

### Halaman blank/error 500
- Cek file `storage/logs/laravel.log`
- Pastikan `APP_DEBUG=true` di `.env` untuk melihat error detail

---

## 📦 Jika Menggunakan XAMPP Apache (Alternatif)

Jika ingin menggunakan Apache XAMPP langsung (tanpa `php artisan serve`):

1. Pastikan VirtualHost sudah dikonfigurasi
2. Atau akses langsung: `http://localhost/web_qgis/public`

Lebih mudah menggunakan `php artisan serve` karena sudah otomatis konfigurasi URL routing.

---

## 🎯 Setelah Berhasil

1. ✅ Akses http://localhost:8000
2. ✅ Lihat halaman home
3. ✅ Klik "Lihat Peta" untuk melihat peta interaktif
4. ✅ Login sebagai admin untuk mengelola data
5. ✅ Tambah data penduduk dan lokasi via dashboard admin

---

**Selamat menggunakan aplikasi SIG Desa Panggang! 🎉**


