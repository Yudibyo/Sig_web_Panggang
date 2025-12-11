# Sistem Informasi Geografis (SIG) Desa Panggang

Aplikasi web berbasis Laravel untuk Sistem Informasi Geografis Desa Panggang, Kecamatan Jepara, Kabupaten Jepara.

## Fitur

- 🗺️ Peta interaktif dengan Leaflet.js
- 📍 Titik-titik lokasi penting (Masjid, Sekolah, UMKM, dll)
- 🗺️ Batas wilayah desa (GeoJSON)
- 📊 Statistik penduduk dan fasilitas
- 📥 Download laporan (PDF, CSV, PNG)
- 👤 Dashboard admin untuk CRUD data
- 🎨 Desain modern dengan TailwindCSS
- ✨ Animasi smooth dengan GSAP

## Teknologi

- **Backend**: Laravel 10
- **Frontend**: TailwindCSS, Leaflet.js, GSAP
- **Database**: MySQL
- **Map**: Leaflet.js dengan OpenStreetMap

## Instalasi

1. **Clone repository atau copy semua file ke folder project**

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Copy file .env**
   ```bash
   copy .env.example .env
   ```

4. **Generate app key**
   ```bash
   php artisan key:generate
   ```

5. **Setup database**
   - Buat database baru: `sig_panggang`
   - Update file `.env` dengan konfigurasi database:
     ```
     DB_DATABASE=sig_panggang
     DB_USERNAME=root
     DB_PASSWORD=
     ```

6. **Jalankan migration dan seeder**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

7. **Setup storage link (untuk file upload)**
   ```bash
   php artisan storage:link
   ```

8. **Copy file GeoJSON**
   - Copy file `map/map.geojson` ke `storage/app/public/map/map.geojson`

9. **Jalankan server**
   ```bash
   php artisan serve
   ```

10. **Akses aplikasi**
    - Home: http://localhost:8000
    - Login Admin: http://localhost:8000/login
    - Default credentials:
      - Email: `admin@panggang.desa.id`
      - Password: `admin123`

## Struktur Folder

```
web_qgis/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Admin/
│   │       ├── AuthController.php
│   │       ├── HomeController.php
│   │       └── LaporanController.php
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   └── views/
│       ├── admin/
│       ├── auth/
│       └── layouts/
├── routes/
├── storage/
└── config/
```

## Fitur Utama

### Halaman Publik
- **Home**: Landing page dengan informasi desa
- **Peta**: Peta interaktif dengan toolbar, filter, dan statistik
- **Laporan**: Halaman laporan dengan download PDF/CSV
- **Tentang**: Informasi tentang desa

### Dashboard Admin
- **Dashboard**: Overview statistik
- **Data Penduduk**: CRUD data penduduk
- **Data Lokasi**: CRUD titik lokasi
- **Batas Desa**: Upload/edit GeoJSON batas desa

## Catatan

- Pastikan PHP version >= 8.1
- Pastikan MySQL/MariaDB sudah terinstall
- Untuk fitur PDF, install package: `composer require barryvdh/laravel-dompdf`
- File GeoJSON harus valid format

## Lisensi

MIT License
