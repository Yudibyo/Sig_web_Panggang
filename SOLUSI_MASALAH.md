# 🔧 Solusi Masalah - SIG Desa Panggang

## ❌ Error yang Mungkin Terjadi:

### 1. Error: "vendor/autoload.php not found"
**Penyebab:** Folder vendor belum ada atau belum lengkap

**Solusi:**
```bash
composer install
```

Atau hapus folder vendor (jika ada) lalu install ulang:
```bash
rmdir /s /q vendor
composer install
```

---

### 2. Error: "No application encryption key"
**Penyebab:** File .env belum ada atau APP_KEY kosong

**Solusi:**
```bash
# Buat file .env dulu (jika belum ada)
copy .env.example .env

# Generate key
php artisan key:generate
```

---

### 3. Error: "Database connection refused"
**Penyebab:** MySQL tidak running atau database belum dibuat

**Solusi:**
1. Buka XAMPP Control Panel
2. Start MySQL (harus hijau)
3. Buka http://localhost/phpmyadmin
4. Buat database: `sig_panggang`
5. Cek file `.env` pastikan:
   ```
   DB_DATABASE=sig_panggang
   DB_USERNAME=root
   DB_PASSWORD=
   ```

---

### 4. Error: "Class 'PDO' not found"
**Penyebab:** Extension PDO MySQL belum diaktifkan

**Solusi:**
1. Buka: `C:\xampp\php\php.ini`
2. Cari baris: `;extension=pdo_mysql`
3. Hapus tanda `;` jadi: `extension=pdo_mysql`
4. Cari juga: `;extension=mysqli`
5. Hapus tanda `;` jadi: `extension=mysqli`
6. Restart Apache di XAMPP

---

### 5. Halaman Blank / Error 500
**Penyebab:** Ada error PHP yang tidak ditampilkan

**Solusi:**
1. Pastikan di file `.env`: `APP_DEBUG=true`
2. Cek file log: `storage/logs/laravel.log`
3. Pastikan folder `storage` dan `bootstrap/cache` bisa ditulis

Set permission (jika di Linux):
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

---

## ✅ LANGKAH LENGKAP YANG BENAR:

### Step 1: Install Dependencies
```bash
composer install
```
**Tunggu sampai selesai!** Ini bisa memakan waktu beberapa menit.

### Step 2: Setup Environment
```bash
# Buat file .env
copy .env.example .env

# Generate key
php artisan key:generate
```

### Step 3: Setup Database
1. Pastikan MySQL di XAMPP sudah running
2. Buka: http://localhost/phpmyadmin
3. Buat database: `sig_panggang`
4. Collation: `utf8mb4_unicode_ci`

### Step 4: Migrate Database
```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

### Step 5: Jalankan Server
```bash
php artisan serve
```

### Step 6: Buka Browser
Akses: **http://localhost:8000**

---

## 🚨 JIKA MASIH TIDAK BISA:

### Cek Apakah Semua Sudah Benar:

1. **Cek PHP:**
   ```bash
   php -v
   ```
   Harus muncul versi PHP (minimal 8.1)

2. **Cek Composer:**
   ```bash
   composer --version
   ```
   Harus muncul versi Composer

3. **Cek Folder Vendor:**
   ```bash
   dir vendor
   ```
   Harus muncul banyak folder di dalamnya

4. **Cek File .env:**
   ```bash
   type .env
   ```
   Harus ada isinya, terutama bagian database

5. **Cek Database:**
   - Buka http://localhost/phpmyadmin
   - Lihat apakah database `sig_panggang` sudah ada

---

## 📞 Jika Masih Error:

Kirimkan screenshot atau copy-paste error message yang muncul, lalu kita troubleshoot lebih lanjut!


