<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Seed data ke database UTAMA untuk keperluan testing fitur akreditasi.
     * Model sudah diarahkan ke database legacy, tapi untuk testing kita perlu data lokal.
     */
    public function run(): void
    {
        // Seed Unit Kerja (Main DB - unit_kerjas table)
        $unitKerjas = [
            [
                'kode_unit' => 'LPM',
                'nama_unit' => 'Lembaga Penjaminan Mutu',
                'deskripsi' => 'Lembaga yang bertanggung jawab atas penjaminan mutu institusi',
                'jenis_unit' => 'lembaga',
                'parent_id' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_unit' => 'FT',
                'nama_unit' => 'Fakultas Teknik',
                'deskripsi' => 'Fakultas Teknik',
                'jenis_unit' => 'fakultas',
                'parent_id' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_unit' => 'FE',
                'nama_unit' => 'Fakultas Ekonomi dan Bisnis',
                'deskripsi' => 'Fakultas Ekonomi dan Bisnis',
                'jenis_unit' => 'fakultas',
                'parent_id' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Upsert Unit Kerja (insert or update if exists)
        DB::table('unit_kerjas')->upsert(
            $unitKerjas,
            ['kode_unit'], // unique key
            ['nama_unit', 'deskripsi', 'jenis_unit', 'is_active', 'updated_at'] // columns to update
        );
        $this->command->info('✓ Seeded 3 Unit Kerja to main database');

        // Get IDs untuk foreign key
        $ftId = DB::table('unit_kerjas')->where('kode_unit', 'FT')->value('id');
        $feId = DB::table('unit_kerjas')->where('kode_unit', 'FE')->value('id');

        // Seed Program Studi (Main DB - program_studis table)
        $programStudis = [
            [
                'kode_prodi' => 'TI',
                'nama_prodi' => 'Teknik Informatika',
                'unit_kerja_id' => $ftId,
                'jenjang' => 'S1',
                'akreditasi' => 'A',
                'tanggal_akreditasi' => '2023-01-15',
                'kuota_mahasiswa' => 120,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_prodi' => 'SI',
                'nama_prodi' => 'Sistem Informasi',
                'unit_kerja_id' => $ftId,
                'jenjang' => 'S1',
                'akreditasi' => 'B',
                'tanggal_akreditasi' => '2022-06-20',
                'kuota_mahasiswa' => 100,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_prodi' => 'MAN',
                'nama_prodi' => 'Manajemen',
                'unit_kerja_id' => $feId,
                'jenjang' => 'S1',
                'akreditasi' => 'A',
                'tanggal_akreditasi' => '2023-03-10',
                'kuota_mahasiswa' => 150,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_prodi' => 'AKT',
                'nama_prodi' => 'Akuntansi',
                'unit_kerja_id' => $feId,
                'jenjang' => 'S1',
                'akreditasi' => 'B',
                'tanggal_akreditasi' => '2022-09-15',
                'kuota_mahasiswa' => 130,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Upsert Program Studi
        DB::table('program_studis')->upsert(
            $programStudis,
            ['kode_prodi'], // unique key
            ['nama_prodi', 'unit_kerja_id', 'jenjang', 'akreditasi', 'tanggal_akreditasi', 'kuota_mahasiswa', 'is_active', 'updated_at']
        );
        $this->command->info('✓ Seeded 4 Program Studi to main database');

        // Seed Jabatan (Main DB - jabatans table)
        $jabatans = [
            [
                'kode_jabatan' => 'REKTOR',
                'nama_jabatan' => 'Rektor',
                'deskripsi' => 'Pimpinan tertinggi universitas',
                'kategori' => 'struktural',
                'level' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_jabatan' => 'DEKAN',
                'nama_jabatan' => 'Dekan',
                'deskripsi' => 'Pimpinan fakultas',
                'kategori' => 'struktural',
                'level' => 2,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_jabatan' => 'KAPRODI',
                'nama_jabatan' => 'Kepala Program Studi',
                'deskripsi' => 'Pimpinan program studi',
                'kategori' => 'struktural',
                'level' => 3,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_jabatan' => 'DOSEN',
                'nama_jabatan' => 'Dosen',
                'deskripsi' => 'Tenaga pengajar',
                'kategori' => 'dosen',
                'level' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_jabatan' => 'TENDIK',
                'nama_jabatan' => 'Tenaga Kependidikan',
                'deskripsi' => 'Tenaga administrasi dan pendukung',
                'kategori' => 'tendik',
                'level' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Upsert Jabatan
        DB::table('jabatans')->upsert(
            $jabatans,
            ['kode_jabatan'], // unique key
            ['nama_jabatan', 'deskripsi', 'kategori', 'level', 'is_active', 'updated_at']
        );
        $this->command->info('✓ Seeded 5 Jabatan to main database');

        // Seed Tahun Akademik (Main DB - tahun_akademiks table)
        $tahunAkademiks = [
            [
                'kode_tahun' => '2023-GANJIL',
                'nama_tahun' => '2023/2024 Ganjil',
                'semester' => 'ganjil',
                'tanggal_mulai' => '2023-09-01',
                'tanggal_selesai' => '2024-01-31',
                'is_active' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_tahun' => '2024-GENAP',
                'nama_tahun' => '2023/2024 Genap',
                'semester' => 'genap',
                'tanggal_mulai' => '2024-02-01',
                'tanggal_selesai' => '2024-06-30',
                'is_active' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_tahun' => '2024-GANJIL',
                'nama_tahun' => '2024/2025 Ganjil',
                'semester' => 'ganjil',
                'tanggal_mulai' => '2024-09-01',
                'tanggal_selesai' => '2025-01-31',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Upsert Tahun Akademik
        DB::table('tahun_akademiks')->upsert(
            $tahunAkademiks,
            ['kode_tahun'], // unique key
            ['nama_tahun', 'semester', 'tanggal_mulai', 'tanggal_selesai', 'is_active', 'updated_at']
        );
        $this->command->info('✓ Seeded 3 Tahun Akademik to main database');

        $this->command->info("\n✅ Master data seeding completed successfully!");
        $this->command->info("📝 Note: Data ini untuk testing fitur akreditasi di database lokal.");
        $this->command->info("    Model tetap menggunakan koneksi legacy untuk production.");
    }
}
