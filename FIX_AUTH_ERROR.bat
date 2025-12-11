@echo off
chcp 65001 >nul
echo ============================================
echo   FIX ERROR: Auth guard not defined
echo ============================================
echo.

echo [1] Clear cache...
php artisan config:clear
php artisan route:clear
php artisan view:clear
echo ✅ Cache cleared
echo.

echo [2] Testing aplikasi...
php artisan route:list --path=/ | findstr "GET"
if %ERRORLEVEL% EQU 0 (
    echo ✅ Routes OK
) else (
    echo ⚠️  Routes mungkin ada masalah
)
echo.

echo ============================================
echo   SELESAI!
echo.
echo   Sekarang jalankan:
echo   php artisan serve
echo.
echo   Lalu buka: http://localhost:8000
echo ============================================
pause


