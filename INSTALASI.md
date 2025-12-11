# Panduan Instalasi SIG Desa Panggang

## Persyaratan Sistem

- PHP >= 8.1
- Composer
- MySQL/MariaDB
- Web Server (Apache/Nginx) atau PHP Built-in Server

## Langkah Instalasi

### 1. Install Dependencies

```bash
composer install
```

### 2. Setup Environment

Copy file `.env.example` ke `.env`:

```bash
copy .env.example .env
```

Edit file `.env` dan sesuaikan konfigurasi database:

```
DB_DATABASE=sig_panggang
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Generate Application Key

```bash
php artisan key:generate
```

### 4. Buat Database

Buat database baru di MySQL:

```sql
CREATE DATABASE sig_panggang CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Jalankan Migration dan Seeder

```bash
php artisan migrate
php artisan db:seed
```

Seeder akan membuat:
- User admin default (email: `admin@panggang.desa.id`, password: `admin123`)
- Data batas desa dari file GeoJSON (jika ada)

### 6. Setup Storage Link

```bash
php artisan storage:link
```

### 7. Copy File GeoJSON (Optional)

Jika belum ada, copy file `map/map.geojson` ke `storage/app/public/map/map.geojson`

### 8. Jalankan Server

```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## Akses Aplikasi

- **Home**: http://localhost:8000
- **Peta**: http://localhost:8000/peta
- **Laporan**: http://localhost:8000/laporan
- **Login Admin**: http://localhost:8000/login

### Default Login Admin

- **Email**: `admin@panggang.desa.id`
- **Password**: `admin123`

**PENTING**: Ganti password default setelah login pertama kali!

## Troubleshooting

### Error: Class 'PDO' not found
Install extension PHP PDO untuk MySQL:
```bash
# Ubuntu/Debian
sudo apt-get install php-mysql

# Windows XAMPP
# Enable extension=mysqli di php.ini
```

### Error: Storage link failed
Pastikan folder `public` dan `storage/app/public` ada, lalu jalankan:
```bash
php artisan storage:link
```

### Error: Permission denied
Set permission yang benar untuk folder storage:
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

## Fitur Tambahan (Optional)

### Install DomPDF untuk Export PDF

```bash
composer require barryvdh/laravel-dompdf
```

### Setup untuk Production

1. Set `APP_DEBUG=false` di `.env`
2. Set `APP_ENV=production` di `.env`
3. Optimize aplikasi:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Support

Jika ada masalah, periksa:
1. Log Laravel: `storage/logs/laravel.log`
2. Error browser console
3. PHP error log


