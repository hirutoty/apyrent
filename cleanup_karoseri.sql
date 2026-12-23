-- Cleanup duplikat migration dan tabel karoseri
USE apyrent;

-- 1. Hapus tabel karoseri lama (jika ada)
DROP TABLE IF EXISTS karoseri;

-- 2. Hapus record migration duplikat dari tabel migrations
DELETE FROM migrations WHERE migration = '2026_12_23_215216_create_karoseri_table';

-- Setelah ini, jalankan: php artisan migrate
