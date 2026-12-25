@echo off
echo ========================================
echo FIX SEEDER - Clear Cache & Autoload
echo ========================================
echo.

echo [1/3] Composer dump-autoload...
composer dump-autoload
echo.

echo [2/3] Clear artisan cache...
php artisan cache:clear
php artisan config:clear
echo.

echo [3/3] Run seeder...
php artisan db:seed --class=MasterOperasiDemoSeeder
echo.

echo ========================================
echo SELESAI!
echo ========================================
pause
