<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BorangMappingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample data mapping untuk edisi 3A
        $mappings = [
            // Butir 1 - Text Box / Text Area
            [
                'kodebanpt' => '3A',
                'nobutir' => '1',
                'tipejwbn' => 'TB',
                'c1_label' => 'Deskripsi Program Studi',
                'c2_label' => 'Visi Misi',
                'c3_label' => 'Tujuan Program Studi',
                'c4_label' => 'Profil Lulusan',
                'c5_label' => null,
                'c6_label' => null,
                'c7_label' => null,
                'c8_label' => null,
                'c9_label' => null,
                'c10_label' => null,
                'c11_label' => null,
                'c12_label' => null,
                'c13_label' => null,
                'c14_label' => null,
                'c15_label' => null,
                'c16_label' => null,
                'c17_label' => null,
                'c18_label' => null,
                'c19_label' => null,
                'c20_label' => null,
                'source_query' => null,
                'source_table' => null,
                'is_complex' => 'N',
                'description' => 'Pengisian identitas program studi',
                'is_active' => 'Y',
            ],

            // Butir 2 - Radio Button (tarik data dosen)
            [
                'kodebanpt' => '3A',
                'nobutir' => '2',
                'tipejwbn' => 'RB',
                'c1_label' => 'Nama Dosen',
                'c2_label' => 'Status',
                'c3_label' => 'NIDN',
                'c4_label' => 'Tetap',
                'c5_label' => 'Tidak Tetap',
                'c6_label' => null,
                'c7_label' => null,
                'c8_label' => null,
                'c9_label' => null,
                'c10_label' => null,
                'c11_label' => null,
                'c12_label' => null,
                'c13_label' => null,
                'c14_label' => null,
                'c15_label' => null,
                'c16_label' => null,
                'c17_label' => null,
                'c18_label' => null,
                'c19_label' => null,
                'c20_label' => null,
                'source_query' => 'SELECT nama, nidn, status FROM sdm.ms_pegawai WHERE status = \'Aktif\' ORDER BY nama',
                'source_table' => 'ms_pegawai',
                'is_complex' => 'N',
                'description' => 'Daftar dosen dengan pilihan status',
                'is_active' => 'Y',
            ],

            // Butir 3 - Input Table (tarik data dosen lengkap)
            [
                'kodebanpt' => '3A',
                'nobutir' => '3',
                'tipejwbn' => 'IT',
                'c1_label' => 'Nama Dosen',
                'c2_label' => 'Status',
                'c3_label' => 'NIDN',
                'c4_label' => 'Jabatan',
                'c5_label' => 'Pendidikan',
                'c6_label' => null,
                'c7_label' => null,
                'c8_label' => null,
                'c9_label' => null,
                'c10_label' => null,
                'c11_label' => null,
                'c12_label' => null,
                'c13_label' => null,
                'c14_label' => null,
                'c15_label' => null,
                'c16_label' => null,
                'c17_label' => null,
                'c18_label' => null,
                'c19_label' => null,
                'c20_label' => null,
                'source_query' => 'SELECT nama, status, nidn, jabatan, pendidikan FROM sdm.ms_pegawai WHERE status = \'Aktif\' ORDER BY nama',
                'source_table' => 'ms_pegawai',
                'is_complex' => 'N',
                'description' => 'Tabel daftar dosen lengkap',
                'is_active' => 'Y',
            ],

            // Butir 4 - No Answer
            [
                'kodebanpt' => '3A',
                'nobutir' => '4',
                'tipejwbn' => 'NA',
                'c1_label' => null,
                'c2_label' => null,
                'c3_label' => null,
                'c4_label' => null,
                'c5_label' => null,
                'c6_label' => null,
                'c7_label' => null,
                'c8_label' => null,
                'c9_label' => null,
                'c10_label' => null,
                'c11_label' => null,
                'c12_label' => null,
                'c13_label' => null,
                'c14_label' => null,
                'c15_label' => null,
                'c16_label' => null,
                'c17_label' => null,
                'c18_label' => null,
                'c19_label' => null,
                'c20_label' => null,
                'source_query' => null,
                'source_table' => null,
                'is_complex' => 'N',
                'description' => 'Butir ini tidak perlu diisi',
                'is_active' => 'Y',
            ],
        ];

        // Insert ke database legacy di schema mutu
        foreach ($mappings as $mapping) {
            DB::connection('simmutu')->table('mutu.borang_mapping')->insert($mapping);
        }

        $this->command->info('Borang mapping data seeded successfully!');
    }
}

