# 🌐 Cara Membuka Web SIG Desa Panggang

## 🚀 Cara Termudah (Recommended)

### Langkah 1: Install Dependencies
Buka Command Prompt atau PowerShell di folder project, lalu jalankan:
```bash
composer install
```

### Langkah 2: Buat File .env
Copy file `.env.example` ke `.env`:
```bash
copy .env.example .env
```

Jika file `.env.example` tidak ada, buat file `.env` baru dan isi dengan:
```
APP_NAME="SIG Desa Panggang"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_TIMEZONE=Asia/Jakarta
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sig_panggang
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120
```

### Langkah 3: Generate Application Key
```bash
php artisan key:generate
```

### Langkah 4: Buat Database
Buka phpMyAdmin (http://localhost/phpmyadmin) dan buat database:
- Nama database: `sig_panggang`
- Collation: `utf8mb4_unicode_ci`

ATAU jalankan SQL:
```sql
CREATE DATABASE sig_panggang CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Langkah 5: Jalankan Migration & Seeder
```bash
php artisan migrate
php artisan db:seed
```

### Langkah 6: Setup Storage Link
```bash
php artisan storage:link
```

### Langkah 7: Jalankan Server
```bash
php artisan serve
```

### Langkah 8: Buka Browser
Buka browser dan akses:
**http://localhost:8000**

---

## 🎯 Akses Halaman

Setelah server running, Anda bisa akses:

| Halaman | URL |
|---------|-----|
| 🏠 **Home** | http://localhost:8000 |
| 🗺️ **Peta Interaktif** | http://localhost:8000/peta |
| 📊 **Laporan** | http://localhost:8000/laporan |
| ℹ️ **Tentang Desa** | http://localhost:8000/tentang |
| 🔐 **Login Admin** | http://localhost:8000/login |

### Login Admin (Setelah seeder):
- **Email:** `admin@panggang.desa.id`
- **Password:** `admin123`

---

## 🔧 Alternatif: Menggunakan XAMPP Apache

Jika ingin menggunakan Apache XAMPP (tanpa `php artisan serve`):

### 1. Aktifkan mod_rewrite di Apache
Buka `httpd.conf` di XAMPP dan pastikan baris ini tidak di-comment:
```apache
LoadModule rewrite_module modules/mod_rewrite.so
```

### 2. Buat VirtualHost (Opsional)
Edit file `C:\xampp\apache\conf\extra\httpd-vhosts.conf`:

```apache
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/web_qgis/public"
    ServerName sig-panggang.test
    <Directory "C:/xampp/htdocs/web_qgis/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Edit file `C:\Windows\System32\drivers\etc\hosts` (run as Administrator):
```
127.0.0.1    sig-panggang.test
```

Restart Apache, lalu akses: **http://sig-panggang.test**

### 3. Atau Akses Langsung via Public Folder
**http://localhost/web_qgis/public**

---

## ⚡ Quick Command (Copy Paste Semua Sekaligus)

Buka Command Prompt di folder project dan jalankan satu per satu:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve
```

Setelah itu buka browser: **http://localhost:8000**

---

## ❌ Jika Ada Error

### Error: "composer: command not found"
- Install Composer dulu: https://getcomposer.org/download/
- Atau download Composer-Setup.exe untuk Windows

### Error: "Class 'PDO' not found"
1. Buka `C:\xampp\php\php.ini`
2. Cari baris `;extension=pdo_mysql`
3. Hapus tanda `;` jadi: `extension=pdo_mysql`
4. Restart Apache di XAMPP

### Error: Database connection failed
- Pastikan MySQL di XAMPP sudah running (hijau)
- Cek username/password di file `.env`
- Pastikan database `sig_panggang` sudah dibuat

### Error: "No application encryption key"
```bash
php artisan key:generate
```

### Error: Storage link failed
```bash
php artisan storage:link
```

---

## ✅ Checklist Cepat

Sebelum membuka web, pastikan:

- [x] XAMPP sudah running (Apache & MySQL hijau)
- [x] `composer install` sudah dijalankan
- [x] File `.env` sudah dibuat
- [x] `php artisan key:generate` sudah dijalankan
- [x] Database `sig_panggang` sudah dibuat
- [x] `php artisan migrate` sudah dijalankan
- [x] `php artisan serve` sedang running
- [x] Browser dibuka di **http://localhost:8000**

---

**Selamat! Aplikasi SIG Desa Panggang sudah bisa diakses! 🎉**


