<?php

namespace Database\Seeders;

use App\Models\DataSourceMapping;
use Illuminate\Database\Seeder;

class DataSourceMappingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mappings = [
            // SIAKAD - Mahasiswa
            [
                'name' => 'SIAKAD - Data Mahasiswa',
                'type' => 'mahasiswa',
                'connection' => 'siakad',
                'table_name' => 'mahasiswa',
                'column_mappings' => [
                    'nim' => 'nim',
                    'nama' => 'nama_lengkap',
                    'prodi_id' => 'prodi_id',
                    'angkatan' => 'tahun_masuk',
                    'status' => 'status_mahasiswa',
                    'ipk' => 'ipk',
                ],
                'default_filters' => [],
                'description' => 'Mapping default untuk data mahasiswa dari SIAKAD',
                'is_active' => true,
                'priority' => 10,
            ],

            // SIAKAD - Dosen
            [
                'name' => 'SIAKAD - Data Dosen',
                'type' => 'dosen',
                'connection' => 'siakad',
                'table_name' => 'dosen',
                'column_mappings' => [
                    'nidn' => 'nidn',
                    'nama' => 'nama_lengkap',
                    'prodi_id' => 'prodi_id',
                    'jabatan' => 'jabatan_akademik',
                    'pendidikan' => 'pendidikan_terakhir',
                ],
                'default_filters' => [],
                'description' => 'Mapping default untuk data dosen dari SIAKAD',
                'is_active' => true,
                'priority' => 10,
            ],

            // GATE - Penelitian
            [
                'name' => 'GATE - Data Penelitian',
                'type' => 'penelitian',
                'connection' => 'gate',
                'table_name' => 'penelitian',
                'column_mappings' => [
                    'judul' => 'judul_penelitian',
                    'ketua' => 'ketua_peneliti',
                    'tahun' => 'tahun_pelaksanaan',
                    'sumber_dana' => 'sumber_pendanaan',
                    'jumlah_dana' => 'total_dana',
                ],
                'default_filters' => [],
                'description' => 'Mapping default untuk data penelitian dari GATE',
                'is_active' => true,
                'priority' => 10,
            ],

            // GATE - Pengabdian
            [
                'name' => 'GATE - Data Pengabdian',
                'type' => 'pengabdian',
                'connection' => 'gate',
                'table_name' => 'pengabdian',
                'column_mappings' => [
                    'judul' => 'judul_pengabdian',
                    'ketua' => 'ketua_pelaksana',
                    'tahun' => 'tahun_pelaksanaan',
                    'lokasi' => 'lokasi_kegiatan',
                    'mitra' => 'mitra_kerjasama',
                ],
                'default_filters' => [],
                'description' => 'Mapping default untuk data pengabdian dari GATE',
                'is_active' => true,
                'priority' => 10,
            ],

            // Legacy - Publikasi
            [
                'name' => 'Legacy - Data Publikasi',
                'type' => 'publikasi',
                'connection' => 'simmutu',
                'table_name' => 'publikasi',
                'column_mappings' => [
                    'judul' => 'judul_artikel',
                    'penulis' => 'nama_penulis',
                    'tahun' => 'tahun_terbit',
                    'jurnal' => 'nama_jurnal',
                    'jenis' => 'jenis_publikasi',
                ],
                'default_filters' => [],
                'description' => 'Mapping default untuk data publikasi dari Legacy',
                'is_active' => true,
                'priority' => 10,
            ],

            // SIAKAD - Lulusan
            [
                'name' => 'SIAKAD - Data Lulusan',
                'type' => 'lulusan',
                'connection' => 'siakad',
                'table_name' => 'lulusan',
                'column_mappings' => [
                    'nim' => 'nim',
                    'nama' => 'nama_lengkap',
                    'prodi_id' => 'prodi_id',
                    'tahun_lulus' => 'tahun_kelulusan',
                    'ipk' => 'ipk_akhir',
                    'lama_studi' => 'masa_studi_bulan',
                ],
                'default_filters' => [],
                'description' => 'Mapping default untuk data lulusan dari SIAKAD',
                'is_active' => true,
                'priority' => 10,
            ],
        ];

        foreach ($mappings as $mapping) {
            DataSourceMapping::updateOrCreate(
                [
                    'type' => $mapping['type'],
                    'connection' => $mapping['connection'],
                    'priority' => $mapping['priority'],
                ],
                $mapping
            );
        }

        $this->command->info('Data source mappings seeded successfully!');
    }
}
