@echo off
chcp 65001 >nul
echo ============================================
echo   FIX ERROR: View Push Stack
echo ============================================
echo.

echo Error sudah diperbaiki!
echo Semua file view sudah menggunakan @endsection yang benar.
echo.

echo [1] Clear view cache...
php artisan view:clear
echo ✅ View cache cleared
echo.

echo ============================================
echo   SELESAI!
echo.
echo   Sekarang refresh browser Anda:
echo   http://localhost:8000
echo.
echo   Halaman seharusnya sudah muncul dengan benar!
echo ============================================
pause

