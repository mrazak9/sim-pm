<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BadanSertifikasiIsoSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'kodebiroiso' => 'TUV',
                'namabiroiso' => 'TÜV Rheinland',
                'alamat' => 'Jl. Sudirman No. 123',
                'kota' => 'Jakarta',
                'negara' => 'Indonesia',
                'telp' => '021-12345678',
                'email' => 'info@tuv.com',
                't_username' => 'system',
                't_ipaddress' => '127.0.0.1',
                't_updatetime' => now(),
            ],
            [
                'kodebiroiso' => 'SGS',
                'namabiroiso' => 'SGS Indonesia',
                'alamat' => 'Jl. Gatot Subroto No. 456',
                'kota' => 'Jakarta',
                'negara' => 'Indonesia',
                'telp' => '021-87654321',
                'email' => 'contact@sgs.com',
                't_username' => 'system',
                't_ipaddress' => '127.0.0.1',
                't_updatetime' => now(),
            ],
            [
                'kodebiroiso' => 'BSI',
                'namabiroiso' => 'British Standards Institution',
                'alamat' => 'Jl. Rasuna Said No. 789',
                'kota' => 'Jakarta',
                'negara' => 'Indonesia',
                'telp' => '021-55556666',
                'email' => 'info@bsigroup.com',
                't_username' => 'system',
                't_ipaddress' => '127.0.0.1',
                't_updatetime' => now(),
            ],
            [
                'kodebiroiso' => 'LRQA',
                'namabiroiso' => 'Lloyd\'s Register Quality Assurance',
                'alamat' => 'Jl. HR Rasuna Said Kav C-22',
                'kota' => 'Jakarta',
                'negara' => 'Indonesia',
                'telp' => '021-52901750',
                'email' => 'info@lrqa.com',
                't_username' => 'system',
                't_ipaddress' => '127.0.0.1',
                't_updatetime' => now(),
            ],
            [
                'kodebiroiso' => 'DNV',
                'namabiroiso' => 'DNV GL Business Assurance',
                'alamat' => 'Jl. Jend. Sudirman Kav. 52-53',
                'kota' => 'Jakarta',
                'negara' => 'Indonesia',
                'telp' => '021-29927777',
                'email' => 'info@dnvgl.com',
                't_username' => 'system',
                't_ipaddress' => '127.0.0.1',
                't_updatetime' => now(),
            ],
        ];

        foreach ($data as $item) {
            // DB::connection('simmutu')->table('mutu.ms_biroiso')->updateOrInsert(
            DB::connection()->table('mutu.ms_biroiso')->updateOrInsert(
                ['kodebiroiso' => $item['kodebiroiso']],
                $item
            );
        }

        $this->command->info('Seeded ' . count($data) . ' badan sertifikasi ISO records.');
    }
}

