@echo off
chcp 65001 >nul
echo ============================================
echo   MIGRATE DATABASE DAN SEEDER
echo ============================================
echo.
echo Pastikan:
echo 1. MySQL di XAMPP sudah running (hijau)
echo 2. Database 'sig_panggang' sudah dibuat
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
echo ============================================
echo.
pause


