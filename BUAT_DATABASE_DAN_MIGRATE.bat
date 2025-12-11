@echo off
chcp 65001 >nul
echo ============================================
echo   BUAT DATABASE DAN MIGRATE
echo ============================================
echo.
echo PENTING: Database 'sig_panggang' HARUS dibuat dulu!
echo.
echo Langkah-langkah:
echo.
echo 1. Buka XAMPP Control Panel
echo 2. Pastikan MySQL sudah running (hijau)
echo 3. Buka http://localhost/phpmyadmin
echo 4. Klik tab "SQL" di bagian atas
echo 5. Copy dan paste query berikut:
echo.
echo    CREATE DATABASE IF NOT EXISTS sig_panggang 
echo    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
echo.
echo 6. Klik tombol "Go" untuk menjalankan query
echo 7. Setelah database dibuat, tekan Enter di sini untuk lanjut...
echo.
pause
echo.
echo [1] Menjalankan Migration...
php artisan migrate
if %ERRORLEVEL% NEQ 0 (
    echo.
    echo ❌ ERROR: Migration gagal!
    echo    Pastikan:
    echo    - MySQL sudah running
    echo    - Database 'sig_panggang' sudah dibuat
    echo    - Username/password di .env sudah benar
    pause
    exit /b 1
)
echo ✅ Migration berhasil
echo.

echo [2] Menjalankan Seeder...
php artisan db:seed
if %ERRORLEVEL% NEQ 0 (
    echo.
    echo ⚠️  WARNING: Seeder mungkin gagal, tapi lanjut...
)
echo ✅ Seeder selesai
echo.

echo [3] Membuat Storage Link...
php artisan storage:link
echo ✅ Storage link dibuat
echo.

echo ============================================
echo   SELESAI! Sekarang jalankan server:
echo   php artisan serve
echo.
echo   Lalu buka: http://localhost:8000
echo ============================================
pause


