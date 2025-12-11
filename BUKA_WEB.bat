@echo off
echo ====================================
echo   SIG Desa Panggang - Quick Setup
echo ====================================
echo.

echo [1/7] Checking composer...
where composer >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: Composer tidak ditemukan!
    echo Silakan install Composer terlebih dahulu: https://getcomposer.org/download/
    pause
    exit /b 1
)

echo [2/7] Installing dependencies...
call composer install
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: Gagal install dependencies!
    pause
    exit /b 1
)

echo [3/7] Creating .env file...
if not exist .env (
    copy .env.example .env
    echo File .env berhasil dibuat
) else (
    echo File .env sudah ada, skip...
)

echo [4/7] Generating application key...
call php artisan key:generate
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: Gagal generate key!
    pause
    exit /b 1
)

echo.
echo ====================================
echo   Setup Manual yang Perlu Dilakukan:
echo ====================================
echo.
echo 1. Buat database 'sig_panggang' di phpMyAdmin
echo    (http://localhost/phpmyadmin)
echo.
echo 2. Pastikan MySQL di XAMPP sudah running
echo.
echo 3. Setelah database dibuat, jalankan:
echo    php artisan migrate
echo    php artisan db:seed
echo    php artisan storage:link
echo.
echo 4. Kemudian jalankan server:
echo    php artisan serve
echo.
echo 5. Buka browser: http://localhost:8000
echo.
echo ====================================
echo   Login Default:
echo ====================================
echo Email: admin@panggang.desa.id
echo Password: admin123
echo.
pause


