<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BorangAkreditasiOldMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get parent menu ID (mutu)
        $mutuMenu = DB::table('menus')->where('name', 'mutu')->first();

        if (!$mutuMenu) {
            $this->command->error('Parent menu "mutu" not found!');
            return;
        }

        // Insert Akreditasi Old menu
        DB::table('menus')->insert([
            'name' => 'akreditasi-old',
            'label' => 'Akreditasi Old',
            'icon' => 'chart-bar',
            'route' => '/mutu/akreditasi-old',
            'parent_id' => $mutuMenu->id,
            'order' => 10,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info('Akreditasi Old menu item added successfully!');
    }
}
