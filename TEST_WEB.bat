@echo off
chcp 65001 >nul
echo ============================================
echo   TEST WEB SIG Desa Panggang
echo ============================================
echo.

echo [1] Cek file .env...
if not exist .env (
    echo ❌ File .env tidak ada!
    echo    Membuat file .env...
    copy .env.example .env
    if not exist .env (
        echo    Membuat manual...
        echo APP_NAME="SIG Desa Panggang" > .env
        echo APP_ENV=local >> .env
        echo APP_KEY= >> .env
        echo APP_DEBUG=true >> .env
        echo APP_URL=http://localhost:8000 >> .env
        echo DB_CONNECTION=mysql >> .env
        echo DB_HOST=127.0.0.1 >> .env
        echo DB_DATABASE=sig_panggang >> .env
        echo DB_USERNAME=root >> .env
        echo DB_PASSWORD= >> .env
    )
)
echo ✅ File .env ada
echo.

echo [2] Generate APP_KEY...
php artisan key:generate
echo.

echo [3] Clear cache...
php artisan config:clear
php artisan route:clear
php artisan view:clear
echo.

echo [4] Buat folder yang diperlukan...
if not exist storage\framework\views mkdir storage\framework\views
if not exist bootstrap\cache mkdir bootstrap\cache
echo.

echo ============================================
echo   SELESAI! Sekarang jalankan:
echo   php artisan serve
echo.
echo   Lalu buka: http://localhost:8000
echo ============================================
pause


