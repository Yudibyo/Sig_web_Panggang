@echo off
chcp 65001 >nul
echo ============================================
echo   UPDATE NAMA DATABASE
echo ============================================
echo.
echo Database yang sudah dibuat: desa_panggang
echo Mengupdate file .env...
echo.

if not exist .env (
    echo ❌ File .env tidak ada!
    echo    Membuat file .env baru...
    echo APP_NAME="SIG Desa Panggang" > .env
    echo APP_ENV=local >> .env
    echo APP_KEY= >> .env
    echo APP_DEBUG=true >> .env
    echo APP_URL=http://localhost:8000 >> .env
    echo DB_CONNECTION=mysql >> .env
    echo DB_HOST=127.0.0.1 >> .env
    echo DB_PORT=3306 >> .env
    echo DB_DATABASE=desa_panggang >> .env
    echo DB_USERNAME=root >> .env
    echo DB_PASSWORD= >> .env
    php artisan key:generate
) else (
    echo ✅ File .env ada, mengupdate nama database...
    powershell -Command "(Get-Content .env) -replace 'DB_DATABASE=sig_panggang', 'DB_DATABASE=desa_panggang' | Set-Content .env"
    powershell -Command "(Get-Content .env) -replace 'DB_DATABASE=.*', 'DB_DATABASE=desa_panggang' | Set-Content .env"
)

echo.
echo [1] Testing koneksi database...
php artisan migrate:status
if %ERRORLEVEL% NEQ 0 (
    echo.
    echo ❌ ERROR: Koneksi database gagal!
    echo    Pastikan:
    echo    - MySQL di XAMPP sudah running
    echo    - Database 'desa_panggang' sudah dibuat
    pause
    exit /b 1
)
echo ✅ Koneksi database OK!
echo.

echo [2] Menjalankan Migration...
php artisan migrate
if %ERRORLEVEL% NEQ 0 (
    echo.
    echo ❌ ERROR: Migration gagal!
    pause
    exit /b 1
)
echo ✅ Migration berhasil
echo.

echo [3] Menjalankan Seeder...
php artisan db:seed
echo ✅ Seeder selesai
echo.

echo [4] Membuat Storage Link...
php artisan storage:link
echo ✅ Storage link dibuat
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


