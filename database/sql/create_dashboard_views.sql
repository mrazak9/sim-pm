-- SQL Script untuk membuat view/tabel Dashboard
-- Database: PostgreSQL
-- Schema: mutu, gate, akademik

-- ============================================
-- SCHEMA: mutu
-- ============================================

-- 1. View: db_studentbody
-- Contoh view untuk data student body
CREATE OR REPLACE VIEW mutu.db_studentbody AS
SELECT 
    '20251' as periode,
    1500 as count
UNION ALL
SELECT '20242', 1450
UNION ALL
SELECT '20241', 1400
UNION ALL
SELECT '20232', 1380
UNION ALL
SELECT '20231', 1350;

-- 2. View: db_mhsasal
-- Contoh view untuk data mahasiswa per provinsi
CREATE OR REPLACE VIEW mutu.db_mhsasal AS
SELECT 
    'Jawa Timur' as namapropinsi,
    500 as count,
    '20251' as periode
UNION ALL
SELECT 'Jawa Tengah', 300, '20251'
UNION ALL
SELECT 'Jawa Barat', 250, '20251'
UNION ALL
SELECT 'DKI Jakarta', 200, '20251'
UNION ALL
SELECT 'Bali', 150, '20251'
UNION ALL
SELECT 'Sumatera Utara', 100, '20251';

-- 3. View: db_mabafak
-- Contoh view untuk mahasiswa baru per fakultas
CREATE OR REPLACE VIEW mutu.db_mabafak AS
SELECT 
    '20251' as periodemasuk,
    'FT' as kodeunitparent,
    250 as jumlah
UNION ALL
SELECT '20251', 'FE', 200
UNION ALL
SELECT '20251', 'FKIP', 180
UNION ALL
SELECT '20242', 'FT', 240
UNION ALL
SELECT '20242', 'FE', 190;

-- 4. View: db_mabaprodi
-- Contoh view untuk mahasiswa baru per prodi
CREATE OR REPLACE VIEW mutu.db_mabaprodi AS
SELECT 
    '20251' as periodemasuk,
    'TI' as kodeunit,
    120 as jumlah
UNION ALL
SELECT '20251', 'SI', 80
UNION ALL
SELECT '20251', 'AK', 100
UNION ALL
SELECT '20242', 'TI', 115
UNION ALL
SELECT '20242', 'SI', 75;

-- 5. View: db_lulusan
-- Contoh view untuk lulusan per fakultas
CREATE OR REPLACE VIEW mutu.db_lulusan AS
SELECT 
    '20242' as periode,
    'FT' as kodeunitparent,
    200 as jumlah
UNION ALL
SELECT '20242', 'FE', 150
UNION ALL
SELECT '20242', 'FKIP', 130
UNION ALL
SELECT '20241', 'FT', 190
UNION ALL
SELECT '20241', 'FE', 145;

-- 6. View: db_lulusanprodi
-- Contoh view untuk lulusan per prodi
CREATE OR REPLACE VIEW mutu.db_lulusanprodi AS
SELECT 
    '20242' as periode,
    'TI' as kodeunit,
    100 as jumlah
UNION ALL
SELECT '20242', 'SI', 60
UNION ALL
SELECT '20242', 'AK', 80
UNION ALL
SELECT '20241', 'TI', 95
UNION ALL
SELECT '20241', 'SI', 55;

-- ============================================
-- SCHEMA: gate
-- ============================================

-- 7. Tabel: ms_unit (jika belum ada, buat contoh data)
-- Pastikan tabel ini sudah ada, jika belum buat dengan struktur berikut:

-- CREATE TABLE IF NOT EXISTS gate.ms_unit (
--     kodeunit VARCHAR(10) PRIMARY KEY,
--     namaunit VARCHAR(255) NOT NULL,
--     namasingkat VARCHAR(50),
--     kodeunitparent VARCHAR(10),
--     level INTEGER,
--     isakad INTEGER DEFAULT 1,
--     infoleft INTEGER,
--     inforight INTEGER
-- );

-- Contoh insert data fakultas (level = 1)
INSERT INTO gate.ms_unit (kodeunit, namaunit, namasingkat, kodeunitparent, level, isakad, infoleft, inforight)
VALUES 
    ('FT', 'Fakultas Teknik', 'FT', NULL, 1, 1, 1, 10),
    ('FE', 'Fakultas Ekonomi', 'FE', NULL, 1, 1, 11, 20),
    ('FKIP', 'Fakultas Keguruan dan Ilmu Pendidikan', 'FKIP', NULL, 1, 1, 21, 30)
ON CONFLICT (kodeunit) DO NOTHING;

-- Contoh insert data prodi (level = 2)
INSERT INTO gate.ms_unit (kodeunit, namaunit, namasingkat, kodeunitparent, level, isakad, infoleft, inforight)
VALUES 
    ('TI', 'Teknik Informatika', 'TI', 'FT', 2, 1, 2, 3),
    ('SI', 'Sistem Informasi', 'SI', 'FT', 2, 1, 4, 5),
    ('AK', 'Akuntansi', 'AK', 'FE', 2, 1, 12, 13),
    ('MJ', 'Manajemen', 'MJ', 'FE', 2, 1, 14, 15)
ON CONFLICT (kodeunit) DO NOTHING;

-- ============================================
-- SCHEMA: akademik
-- ============================================

-- 8. Tabel: ms_setting (jika belum ada)
-- CREATE TABLE IF NOT EXISTS akademik.ms_setting (
--     periodesekarang VARCHAR(10)
-- );

-- Insert atau update periode sekarang
INSERT INTO akademik.ms_setting (periodesekarang)
VALUES ('20251')
ON CONFLICT DO NOTHING;

-- Jika tabel sudah ada dan ingin update:
-- UPDATE akademik.ms_setting SET periodesekarang = '20251';

-- ============================================
-- VERIFICATION QUERIES
-- ============================================

-- Cek data di setiap view/tabel
SELECT 'db_studentbody' as source, COUNT(*) as total FROM mutu.db_studentbody
UNION ALL
SELECT 'db_mhsasal', COUNT(*) FROM mutu.db_mhsasal
UNION ALL
SELECT 'db_mabafak', COUNT(*) FROM mutu.db_mabafak
UNION ALL
SELECT 'db_mabaprodi', COUNT(*) FROM mutu.db_mabaprodi
UNION ALL
SELECT 'db_lulusan', COUNT(*) FROM mutu.db_lulusan
UNION ALL
SELECT 'db_lulusanprodi', COUNT(*) FROM mutu.db_lulusanprodi
UNION ALL
SELECT 'ms_unit (fakultas)', COUNT(*) FROM gate.ms_unit WHERE level = 1
UNION ALL
SELECT 'ms_unit (prodi)', COUNT(*) FROM gate.ms_unit WHERE level = 2
UNION ALL
SELECT 'ms_setting', COUNT(*) FROM akademik.ms_setting;

-- ============================================
-- NOTES
-- ============================================
-- 1. Script ini membuat view dengan data dummy untuk testing
-- 2. Sesuaikan dengan struktur data real di production
-- 3. Untuk production, ganti view dengan query ke tabel asli
-- 4. Pastikan schema mutu, gate, dan akademik sudah dibuat
-- 5. Jalankan script ini dengan user yang memiliki privilege CREATE VIEW
