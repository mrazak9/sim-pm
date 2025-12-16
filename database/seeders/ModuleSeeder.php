<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            [
                'code' => 'MUTU',
                'name' => 'Sistem Mutu',
                'url' => '/mutu',
                'icon' => 'quality',
                'description' => 'Sistem Penjaminan Mutu Internal (SPMI)',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'code' => 'AKREDITASI',
                'name' => 'Akreditasi',
                'url' => '/akreditasi',
                'icon' => 'certificate',
                'description' => 'Manajemen Akreditasi Program Studi',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'code' => 'AUDIT',
                'name' => 'Audit Internal',
                'url' => '/audit',
                'icon' => 'audit',
                'description' => 'Audit Mutu Internal (AMI)',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'code' => 'DOKUMEN',
                'name' => 'Manajemen Dokumen',
                'url' => '/dokumen',
                'icon' => 'folder',
                'description' => 'Sistem Manajemen Dokumen',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'code' => 'KUESIONER',
                'name' => 'Kuesioner',
                'url' => '/kuesioner',
                'icon' => 'survey',
                'description' => 'Survei dan Kuesioner',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'code' => 'DASHBOARD',
                'name' => 'Dashboard',
                'url' => '/dashboard',
                'icon' => 'dashboard',
                'description' => 'Dashboard Monitoring',
                'sort_order' => 0,
                'is_active' => true,
            ],
        ];

        foreach ($modules as $module) {
            Module::updateOrCreate(
                ['code' => $module['code']],
                $module
            );
        }
    }
}
