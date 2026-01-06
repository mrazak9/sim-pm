-- ============================================================================
-- MIGRATION SCRIPT: Create borang_mapping and borang_data tables
-- Database: simmutunewver (PostgreSQL)
-- ============================================================================

-- ============================================================================
-- TABLE 1: borang_mapping
-- Purpose: Store configuration/metadata for each accreditation criteria
-- ============================================================================

CREATE TABLE IF NOT EXISTS borang_mapping (
    id SERIAL PRIMARY KEY,
    kodebanpt VARCHAR(7) NOT NULL,
    nobutir VARCHAR(10) NOT NULL,
    tipejwbn CHAR(2) NOT NULL,              -- TB, RB, IT, NA

    -- Labels for all columns (c1-c20)
    c1_label VARCHAR(100),
    c2_label VARCHAR(100),
    c3_label VARCHAR(100),
    c4_label VARCHAR(100),
    c5_label VARCHAR(100),
    c6_label VARCHAR(100),
    c7_label VARCHAR(100),
    c8_label VARCHAR(100),
    c9_label VARCHAR(100),
    c10_label VARCHAR(100),
    c11_label VARCHAR(100),
    c12_label VARCHAR(100),
    c13_label VARCHAR(100),
    c14_label VARCHAR(100),
    c15_label VARCHAR(100),
    c16_label VARCHAR(100),
    c17_label VARCHAR(100),
    c18_label VARCHAR(100),
    c19_label VARCHAR(100),
    c20_label VARCHAR(100),

    -- For data pulling (INPUT TABLE & RADIO BUTTON)
    source_query VARCHAR(4000),
    source_table VARCHAR(100),
    is_complex CHAR(1),                    -- Y/N

    created_at TIMESTAMP DEFAULT NOW(),
    updated_at TIMESTAMP DEFAULT NOW(),

    -- Constraints
    UNIQUE(kodebanpt, nobutir)
);

-- Create indexes for borang_mapping
CREATE INDEX IF NOT EXISTS idx_borang_mapping_kodebanpt ON borang_mapping(kodebanpt);
CREATE INDEX IF NOT EXISTS idx_borang_mapping_nobutir ON borang_mapping(nobutir);
CREATE INDEX IF NOT EXISTS idx_borang_mapping_tipejwbn ON borang_mapping(tipejwbn);

-- ============================================================================
-- TABLE 2: borang_data
-- Purpose: Store data from input/pulling of accreditation criteria filling
-- ============================================================================

CREATE TABLE IF NOT EXISTS borang_data (
    id SERIAL PRIMARY KEY,
    periodebanpt VARCHAR(10) NOT NULL,
    kodeunit VARCHAR(10) NOT NULL,
    kodebanpt VARCHAR(7) NOT NULL,
    nobutir VARCHAR(10) NOT NULL,

    -- Data columns (c1-c20) - FLAT structure
    c1 VARCHAR(500),
    c2 VARCHAR(500),
    c3 VARCHAR(500),
    c4 VARCHAR(500),
    c5 VARCHAR(500),
    c6 VARCHAR(500),
    c7 VARCHAR(500),
    c8 VARCHAR(500),
    c9 VARCHAR(500),
    c10 VARCHAR(500),
    c11 VARCHAR(500),
    c12 VARCHAR(500),
    c13 VARCHAR(500),
    c14 VARCHAR(500),
    c15 VARCHAR(500),
    c16 VARCHAR(500),
    c17 VARCHAR(500),
    c18 VARCHAR(500),
    c19 VARCHAR(500),
    c20 VARCHAR(500),

    -- Metadata
    t_pulltime TIMESTAMP,
    created_at TIMESTAMP DEFAULT NOW(),
    updated_at TIMESTAMP DEFAULT NOW(),

    -- Constraints
    UNIQUE(periodebanpt, kodeunit, kodebanpt, nobutir)
);

-- Create indexes for borang_data
CREATE INDEX IF NOT EXISTS idx_borang_data_periode_unit ON borang_data(periodebanpt, kodeunit);
CREATE INDEX IF NOT EXISTS idx_borang_data_butir ON borang_data(kodebanpt, nobutir);
CREATE INDEX IF NOT EXISTS idx_borang_data_periode ON borang_data(periodebanpt);
CREATE INDEX IF NOT EXISTS idx_borang_data_unit ON borang_data(kodeunit);

-- ============================================================================
-- SAMPLE DATA: borang_mapping
-- ============================================================================

-- Example 1: TEXT BOX / TEXT AREA (TB)
INSERT INTO borang_mapping (kodebanpt, nobutir, tipejwbn, c1_label, c2_label, source_query, source_table, is_complex)
VALUES ('3A', '1', 'TB', 'Deskripsi Program Studi', 'Visi Misi', NULL, NULL, NULL)
ON CONFLICT (kodebanpt, nobutir) DO NOTHING;

-- Example 2: RADIO BUTTON (RB)
INSERT INTO borang_mapping (kodebanpt, nobutir, tipejwbn, c1_label, c2_label, c3_label, c4_label, c5_label, source_query, source_table, is_complex)
VALUES ('3A', '2', 'RB', 'Nama Dosen', 'Status', 'NIDN', 'Tetap', 'Tidak Tetap', 
        'SELECT nama, nidn FROM siakad_fix2025.ms_pegawai WHERE status = ''Aktif''', 'ms_pegawai', 'N')
ON CONFLICT (kodebanpt, nobutir) DO NOTHING;

-- Example 3: INPUT TABLE (IT)
INSERT INTO borang_mapping (kodebanpt, nobutir, tipejwbn, c1_label, c2_label, c3_label, c4_label, source_query, source_table, is_complex)
VALUES ('3A', '3', 'IT', 'Nama Dosen', 'Status', 'NIDN', 'Jabatan', 
        'SELECT nama, status, nidn, jabatan FROM siakad_fix2025.ms_pegawai WHERE status = ''Aktif''', 'ms_pegawai', 'N')
ON CONFLICT (kodebanpt, nobutir) DO NOTHING;

-- Example 4: NO ANSWER (NA)
INSERT INTO borang_mapping (kodebanpt, nobutir, tipejwbn, source_query, source_table, is_complex)
VALUES ('3A', '4', 'NA', NULL, NULL, NULL)
ON CONFLICT (kodebanpt, nobutir) DO NOTHING;

-- ============================================================================
-- SAMPLE DATA: borang_data
-- ============================================================================

-- Example 1: TEXT BOX data
INSERT INTO borang_data (periodebanpt, kodeunit, kodebanpt, nobutir, c1, c2, created_at, updated_at)
VALUES ('20241', '0220100', '3A', '1', 'Teknik Informatika', 'Menjadi unggul di bidang teknologi', NOW(), NOW())
ON CONFLICT (periodebanpt, kodeunit, kodebanpt, nobutir) DO NOTHING;

-- Example 2: RADIO BUTTON data
INSERT INTO borang_data (periodebanpt, kodeunit, kodebanpt, nobutir, c1, c2, c3, t_pulltime, created_at, updated_at)
VALUES ('20241', '0220100', '3A', '2', 'Budi Santoso', 'Tetap', '1234', NOW(), NOW(), NOW())
ON CONFLICT (periodebanpt, kodeunit, kodebanpt, nobutir) DO NOTHING;

-- Example 3: INPUT TABLE data (multiple rows)
INSERT INTO borang_data (periodebanpt, kodeunit, kodebanpt, nobutir, c1, c2, c3, c4, t_pulltime, created_at, updated_at)
VALUES ('20241', '0220100', '3A', '3', 'Budi Santoso', 'Tetap', '1234', 'Lektor', NOW(), NOW(), NOW())
ON CONFLICT (periodebanpt, kodeunit, kodebanpt, nobutir) DO NOTHING;

INSERT INTO borang_data (periodebanpt, kodeunit, kodebanpt, nobutir, c1, c2, c3, c4, t_pulltime, created_at, updated_at)
VALUES ('20241', '0220100', '3A', '3', 'Siti Nurhaliza', 'Tetap', '5678', 'Asisten', NOW(), NOW(), NOW())
ON CONFLICT (periodebanpt, kodeunit, kodebanpt, nobutir) DO NOTHING;

-- ============================================================================
-- VERIFICATION QUERIES
-- ============================================================================

-- Check borang_mapping table
-- SELECT * FROM borang_mapping;

-- Check borang_data table
-- SELECT * FROM borang_data;

-- Count records
-- SELECT COUNT(*) as mapping_count FROM borang_mapping;
-- SELECT COUNT(*) as data_count FROM borang_data;
