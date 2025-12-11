@echo off
chcp 65001 >nul
echo ============================================
echo   MIGRATE DATABASE desa_panggang
echo ============================================
echo.
echo Pastikan:
echo - MySQL di XAMPP sudah running
echo - Database 'desa_panggang' sudah dibuat
echo.
pause
echo.

echo [1] Clear cache...
php artisan config:clear
php artisan cache:clear
echo.

echo [2] Menjalankan Migration...
php artisan migrate --force
if %ERRORLEVEL% NEQ 0 (
    echo.
    echo ❌ ERROR: Migration gagal!
    echo    Cek error di atas
    pause
    exit /b 1
)
echo ✅ Migration berhasil!
echo.

echo [3] Menjalankan Seeder (membuat admin user)...
php artisan db:seed --force
echo ✅ Seeder selesai
echo.

echo [4] Membuat Storage Link...
php artisan storage:link
echo ✅ Storage link dibuat
echo.

echo ============================================
echo   SELESAI! Database sudah siap.
echo.
echo   Sekarang jalankan server:
echo   php artisan serve
echo.
echo   Lalu buka: http://localhost:8000
echo.
echo   Login Admin:
echo   Email: admin@panggang.desa.id
echo   Password: admin123
echo ============================================
pause


