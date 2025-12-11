@echo off
chcp 65001 >nul
echo ============================================
echo   FIX ERROR: Unknown database 'sig_panggang'
echo ============================================
echo.
echo Error yang muncul:
echo "SQLSTATE[HY000] [1049] Unknown database 'sig_panggang'"
echo.
echo Solusi:
echo 1. Buat database 'sig_panggang' dulu di phpMyAdmin
echo 2. Setelah itu jalankan script ini lagi
echo.
echo ============================================
echo   LANGKAH MEMBUAT DATABASE:
echo ============================================
echo.
echo 1. Buka http://localhost/phpmyadmin
echo 2. Klik tab "SQL"
echo 3. Paste query ini:
echo.
echo    CREATE DATABASE IF NOT EXISTS sig_panggang 
echo    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
echo.
echo 4. Klik "Go"
echo.
echo ============================================
echo.
echo Setelah database dibuat, tekan Enter untuk lanjut...
pause
echo.
echo [1] Testing koneksi database...
php artisan migrate:status
if %ERRORLEVEL% NEQ 0 (
    echo.
    echo ❌ ERROR: Koneksi database gagal!
    echo    Pastikan:
    echo    - MySQL di XAMPP sudah running
    echo    - Database 'sig_panggang' sudah dibuat
    echo    - Cek file .env (username/password)
    pause
    exit /b 1
)
echo ✅ Koneksi database OK
echo.

echo [2] Menjalankan Migration...
php artisan migrate
echo.

echo [3] Menjalankan Seeder...
php artisan db:seed
echo.

echo [4] Membuat Storage Link...
php artisan storage:link
echo.

echo ============================================
echo   SELESAI! Database sudah siap.
echo.
echo   Sekarang jalankan:
echo   php artisan serve
echo.
echo   Lalu buka: http://localhost:8000
echo ============================================
pause


