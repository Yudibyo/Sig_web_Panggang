@echo off
chcp 65001 >nul
echo ============================================
echo   SETUP DATABASE MANUAL
echo ============================================
echo.
echo Koneksi database sudah OK!
echo.
echo Sekarang kita akan setup database secara manual
echo karena ada masalah dengan Laravel migration.
echo.
echo LANGKAH:
echo.
echo 1. Buka http://localhost/phpmyadmin
echo 2. Pilih database 'desa_panggang' di sidebar kiri
echo 3. Klik tab "SQL"
echo 4. Buka file: MIGRATE_MANUAL.sql
echo 5. Copy semua isinya dan paste di phpMyAdmin
echo 6. Klik tombol "Go"
echo.
echo Setelah selesai, tekan Enter untuk lanjut...
pause
echo.
echo Testing apakah tabel sudah ada...
php -r "try { $conn = new mysqli('127.0.0.1', 'root', '', 'desa_panggang'); $result = $conn->query('SHOW TABLES'); if ($result->num_rows > 0) { echo 'OK: Tabel sudah ada: ' . $result->num_rows . ' tabel' . PHP_EOL; } else { echo 'BELUM: Belum ada tabel' . PHP_EOL; } $conn->close(); } catch (Exception $e) { echo 'ERROR: ' . $e->getMessage() . PHP_EOL; }"
echo.
echo [1] Membuat Storage Link...
php artisan storage:link
echo.
echo ============================================
echo   SELESAI!
echo.
echo   Sekarang jalankan:
echo   php artisan serve
echo.
echo   Lalu buka: http://localhost:8000
echo.
echo   Login Admin:
echo   Email: admin@panggang.desa.id
echo   Password: admin123
echo ============================================
pause


