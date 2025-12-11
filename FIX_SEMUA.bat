@echo off
chcp 65001 >nul
echo ============================================
echo   FIX SEMUA ERROR - FINAL
echo ============================================
echo.

echo [1] Clear semua cache...
php artisan config:clear
php artisan route:clear
php artisan view:clear
echo ✅ Cache cleared
echo.

echo [2] Pastikan file config sudah ada...
if exist config\auth.php (
    echo ✅ config/auth.php ada
) else (
    echo ❌ config/auth.php tidak ada!
)
if exist config\view.php (
    echo ✅ config/view.php ada
) else (
    echo ❌ config/view.php tidak ada!
)
if exist config\logging.php (
    echo ✅ config/logging.php ada
) else (
    echo ❌ config/logging.php tidak ada!
)
echo.

echo ============================================
echo   SELESAI! Sekarang:
echo ============================================
echo.
echo 1. Pastikan database 'desa_panggang' sudah dibuat
echo 2. Pastikan sudah import MIGRATE_MANUAL.sql
echo 3. Jalankan: php artisan serve
echo 4. Buka: http://localhost:8000
echo.
echo Login:
echo Email: admin@panggang.desa.id
echo Password: admin123
echo.
pause


