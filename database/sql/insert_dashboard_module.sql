-- SQL Script untuk menambahkan modul Dashboard ke database
-- Jalankan script ini jika sistem menggunakan tabel modules untuk manajemen modul

-- Insert modul Dashboard
INSERT INTO modules (
    code,
    name,
    description,
    icon,
    route,
    is_active,
    order_index,
    created_at,
    updated_at
)
VALUES (
    'DASHBOARD',
    'Dashboard',
    'Dashboard untuk menampilkan statistik dan ringkasan data mahasiswa',
    'chart-bar',
    '/dashboard',
    true,
    1,
    NOW(),
    NOW()
)
ON CONFLICT (code) DO UPDATE SET
    name = EXCLUDED.name,
    description = EXCLUDED.description,
    icon = EXCLUDED.icon,
    route = EXCLUDED.route,
    is_active = EXCLUDED.is_active,
    order_index = EXCLUDED.order_index,
    updated_at = NOW();

-- Verifikasi
SELECT * FROM modules WHERE code = 'DASHBOARD';

-- ============================================
-- NOTES
-- ============================================
-- 1. Sesuaikan nama kolom dengan struktur tabel modules Anda
-- 2. Jika menggunakan UUID untuk ID, sesuaikan script
-- 3. Icon menggunakan nama icon dari library yang digunakan (Heroicons, FontAwesome, dll)
-- 4. order_index menentukan urutan tampilan di module selection
-- 5. Setelah insert, assign role/permission yang sesuai untuk akses modul ini
