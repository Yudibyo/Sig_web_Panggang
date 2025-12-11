# Setup Database untuk Web UMKM Panggang, Jepara

## Persyaratan
- XAMPP sudah terinstall
- Apache dan MySQL sudah running di XAMPP

## Langkah-langkah Setup

### 1. Buka phpMyAdmin
- Buka browser
- Akses: `http://localhost/phpmyadmin`
- Login (default: username: `root`, password: kosong)

### 2. Import Database
- Klik tab **Import**
- Pilih file `umkm_db.sql`
- Klik **Go** atau **Import**
- Database `umkm_panggang` akan dibuat beserta tabel dan data sample

### 3. Atau Buat Manual via SQL
- Klik tab **SQL**
- Copy semua isi file `umkm_db.sql`
- Paste di textarea SQL
- Klik **Go**

### 4. Verifikasi
- Pastikan database `umkm_panggang` sudah ada
- Pastikan tabel `umkm` sudah ada
- Pastikan ada 5 data sample di tabel `umkm`

## Struktur Database

### Tabel: umkm
- `id` - Primary key, auto increment
- `name` - Nama UMKM (VARCHAR 255)
- `category` - Kategori (ENUM: makanan, kerajinan, fashion, jasa, lainnya)
- `address` - Alamat (TEXT)
- `lat` - Latitude (DECIMAL 10,8)
- `lng` - Longitude (DECIMAL 11,8)
- `description` - Deskripsi (TEXT, nullable)
- `contact` - Kontak (VARCHAR 100, nullable)
- `created_at` - Timestamp pembuatan
- `updated_at` - Timestamp update

## Konfigurasi

### File: `api/config.php`
Sesuaikan jika setting XAMPP berbeda:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Ganti jika ada password
define('DB_NAME', 'umkm_panggang');
```

## Testing API

Setelah setup, test API dengan:
- `http://localhost/web_qgis/api/get_umkm.php` - Get all UMKM
- `http://localhost/web_qgis/api/get_umkm.php?id=1` - Get single UMKM

## Troubleshooting

### Error: "Koneksi gagal"
- Pastikan MySQL running di XAMPP
- Cek username dan password di `config.php`
- Pastikan database `umkm_panggang` sudah dibuat

### Error: "Table doesn't exist"
- Import file SQL lagi
- Atau buat tabel manual

### Error: "Access denied"
- Cek user MySQL di XAMPP
- Pastikan user memiliki akses ke database

