@echo off
chcp 65001 >nul
echo ============================================
echo   CEK KONEKSI DATABASE
echo ============================================
echo.

echo Testing koneksi ke database 'desa_panggang'...
echo.

php -r "try { $conn = new mysqli('127.0.0.1', 'root', '', 'desa_panggang'); if ($conn->connect_error) { echo 'ERROR: ' . $conn->connect_error . PHP_EOL; exit(1); } else { echo 'OK: Koneksi database berhasil!' . PHP_EOL; $conn->close(); } } catch (Exception $e) { echo 'ERROR: ' . $e->getMessage() . PHP_EOL; exit(1); }"

if %ERRORLEVEL% EQU 0 (
    echo.
    echo ✅ Database 'desa_panggang' bisa diakses!
    echo    Sekarang bisa jalankan migration
) else (
    echo.
    echo ❌ Database 'desa_panggang' tidak bisa diakses!
    echo    Pastikan:
    echo    - MySQL di XAMPP sudah running
    echo    - Database 'desa_panggang' sudah dibuat di phpMyAdmin
    pause
    exit /b 1
)

echo.
pause


