@echo off
REM ═══════════════════════════════════════════════════════════════
REM Script untuk menjalankan Demo Seeder
REM Master Data + Operasi
REM ═══════════════════════════════════════════════════════════════

echo.
echo ═══════════════════════════════════════════════════════════════
echo   DEMO SEEDER - MASTER DATA + OPERASI
echo ═══════════════════════════════════════════════════════════════
echo.
echo Pilih opsi:
echo.
echo [1] Seed Demo (tidak hapus data existing)
echo [2] Fresh Database + Seed (HAPUS SEMUA DATA!)
echo [3] Batal
echo.
set /p choice="Pilihan Anda (1/2/3): "

if "%choice%"=="1" goto seed_only
if "%choice%"=="2" goto fresh_seed
if "%choice%"=="3" goto cancel

:seed_only
echo.
echo [OPSI 1] Menjalankan Demo Seeder...
echo.
php artisan db:seed --class=MasterOperasiDemoSeeder
echo.
echo ═══════════════════════════════════════════════════════════════
echo   SELESAI!
echo ═══════════════════════════════════════════════════════════════
echo.
echo Sekarang bisa login dengan:
echo Username: testuser
echo Password: admin123
echo.
echo Lalu buka halaman:
echo - /admin/kendaraan (5 kendaraan)
echo - /admin/rental (1 booking aktif)
echo - /admin/pajak (3 pajak kendaraan)
echo.
pause
goto end

:fresh_seed
echo.
echo [OPSI 2] Fresh Database + Seed
echo.
echo PERINGATAN: Ini akan MENGHAPUS SEMUA DATA!
set /p confirm="Yakin? (yes/no): "
if /i not "%confirm%"=="yes" goto cancel
echo.
echo Menghapus database dan menjalankan migration...
php artisan migrate:fresh
echo.
echo Menjalankan Demo Seeder...
php artisan db:seed --class=MasterOperasiDemoSeeder
echo.
echo ═══════════════════════════════════════════════════════════════
echo   SELESAI!
echo ═══════════════════════════════════════════════════════════════
echo.
echo Database sudah di-reset dan data demo sudah di-seed.
echo.
echo Login dengan:
echo Username: testuser
echo Password: admin123
echo.
pause
goto end

:cancel
echo.
echo Dibatalkan.
echo.
pause
goto end

:end
