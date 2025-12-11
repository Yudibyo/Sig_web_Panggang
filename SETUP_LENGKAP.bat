@echo off
chcp 65001 >nul
echo ============================================
echo   SETUP LENGKAP SIG Desa Panggang
echo ============================================
echo.

echo [1] Mengecek PHP...
php -v >nul 2>&1
if %ERRORLEVEL% NEQ 0 (
    echo ❌ ERROR: PHP tidak ditemukan!
    echo    Pastikan XAMPP sudah terinstall dan PHP ada di PATH
    pause
    exit /b 1
)
echo ✅ PHP ditemukan
echo.

echo [2] Mengecek Composer...
composer --version >nul 2>&1
if %ERRORLEVEL% NEQ 0 (
    echo ❌ ERROR: Composer tidak ditemukan!
    echo    Install Composer dari: https://getcomposer.org/download/
    pause
    exit /b 1
)
echo ✅ Composer ditemukan
echo.

echo [3] Install Dependencies...
if not exist vendor (
    echo    Menjalankan composer install...
    call composer install
    if %ERRORLEVEL% NEQ 0 (
        echo ❌ ERROR: Gagal install dependencies!
        pause
        exit /b 1
    )
    echo ✅ Dependencies berhasil diinstall
) else (
    echo ✅ Folder vendor sudah ada, skip...
)
echo.

echo [4] Membuat file .env...
if not exist .env (
    if exist .env.example (
        copy .env.example .env >nul
        echo ✅ File .env dibuat dari .env.example
    ) else (
        echo    Membuat file .env baru...
        (
            echo APP_NAME="SIG Desa Panggang"
            echo APP_ENV=local
            echo APP_KEY=
            echo APP_DEBUG=true
            echo APP_TIMEZONE=Asia/Jakarta
            echo APP_URL=http://localhost:8000
            echo.
            echo DB_CONNECTION=mysql
            echo DB_HOST=127.0.0.1
            echo DB_PORT=3306
            echo DB_DATABASE=sig_panggang
            echo DB_USERNAME=root
            echo DB_PASSWORD=
            echo.
            echo SESSION_DRIVER=database
            echo SACHE_DRIVER=database
        ) > .env
        echo ✅ File .env berhasil dibuat
    )
) else (
    echo ✅ File .env sudah ada
)
echo.

echo [5] Generate Application Key...
php artisan key:generate
if %ERRORLEVEL% NEQ 0 (
    echo ⚠️  WARNING: Gagal generate key, tapi lanjut...
)
echo.

echo ============================================
echo   SETUP MANUAL YANG HARUS ANDA LAKUKAN:
echo ============================================
echo.
echo 1. Buka XAMPP Control Panel
echo 2. Start Apache dan MySQL (pastikan hijau)
echo 3. Buka http://localhost/phpmyadmin
echo 4. Buat database baru dengan nama: sig_panggang
echo    - Klik "New" di sidebar kiri
echo    - Isi nama: sig_panggang
echo    - Collation: utf8mb4_unicode_ci
echo    - Klik "Create"
echo.
echo 5. Setelah database dibuat, jalankan command berikut:
echo    php artisan migrate
echo    php artisan db:seed
echo    php artisan storage:link
echo.
echo 6. Kemudian jalankan server:
echo    php artisan serve
echo.
echo 7. Buka browser: http://localhost:8000
echo.
echo ============================================
echo   Login Default Admin:
echo ============================================
echo Email: admin@panggang.desa.id
echo Password: admin123
echo.
echo ============================================
pause


