@echo off
cd /d C:\xampp\htdocs\apyrent2
echo.
echo ================================
echo   CLEARING LARAVEL CACHE
echo ================================
echo.
php artisan view:clear
php artisan cache:clear
php artisan config:clear
php artisan route:clear
echo.
echo ================================
echo   CACHE CLEARED SUCCESSFULLY!
echo ================================
echo.
echo NEXT STEPS:
echo 1. Close ALL browser tabs for apyrent2
echo 2. Clear browser cache (Ctrl+Shift+Delete - select "Cached images and files")
echo 3. Reopen rental detail page (ID 9)
echo 4. Click "Edit Data Biaya Sopir" button
echo 5. Fill ALL 7 fields with 100000
echo 6. Submit form
echo.
echo Expected result: Total = 700000 (not 600000)
echo.
pause
