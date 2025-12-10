<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General Settings
            [
                'key' => 'app_name',
                'value' => 'SIM-PM',
                'type' => 'text',
                'group' => 'general',
                'description' => 'Nama aplikasi',
                'is_public' => true,
            ],
            [
                'key' => 'app_description',
                'value' => 'Sistem Informasi Manajemen Penjaminan Mutu',
                'type' => 'text',
                'group' => 'general',
                'description' => 'Deskripsi aplikasi',
                'is_public' => true,
            ],
            [
                'key' => 'app_version',
                'value' => '1.0.0',
                'type' => 'text',
                'group' => 'general',
                'description' => 'Versi aplikasi',
                'is_public' => true,
            ],
            [
                'key' => 'institution_name',
                'value' => 'Nama Institusi',
                'type' => 'text',
                'group' => 'general',
                'description' => 'Nama institusi/universitas',
                'is_public' => true,
            ],
            [
                'key' => 'institution_address',
                'value' => 'Alamat Institusi',
                'type' => 'text',
                'group' => 'general',
                'description' => 'Alamat lengkap institusi',
                'is_public' => true,
            ],
            [
                'key' => 'institution_phone',
                'value' => '021-12345678',
                'type' => 'text',
                'group' => 'general',
                'description' => 'Nomor telepon institusi',
                'is_public' => true,
            ],
            [
                'key' => 'institution_email',
                'value' => 'info@institusi.ac.id',
                'type' => 'text',
                'group' => 'general',
                'description' => 'Email institusi',
                'is_public' => true,
            ],
            [
                'key' => 'institution_website',
                'value' => 'https://institusi.ac.id',
                'type' => 'text',
                'group' => 'general',
                'description' => 'Website institusi',
                'is_public' => true,
            ],

            // Appearance Settings
            [
                'key' => 'logo',
                'value' => null,
                'type' => 'image',
                'group' => 'appearance',
                'description' => 'Logo aplikasi (path ke file)',
                'is_public' => true,
            ],
            [
                'key' => 'logo_icon',
                'value' => null,
                'type' => 'image',
                'group' => 'appearance',
                'description' => 'Logo icon untuk sidebar collapsed (persegi, 64x64px)',
                'is_public' => true,
            ],
            [
                'key' => 'logo_dark',
                'value' => null,
                'type' => 'image',
                'group' => 'appearance',
                'description' => 'Logo untuk dark mode',
                'is_public' => true,
            ],
            [
                'key' => 'favicon',
                'value' => null,
                'type' => 'image',
                'group' => 'appearance',
                'description' => 'Favicon aplikasi',
                'is_public' => true,
            ],
            [
                'key' => 'primary_color',
                'value' => '#3B82F6',
                'type' => 'text',
                'group' => 'appearance',
                'description' => 'Warna utama aplikasi',
                'is_public' => true,
            ],
            [
                'key' => 'sidebar_expanded_default',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'appearance',
                'description' => 'Sidebar expanded by default',
                'is_public' => false,
            ],

            // Email Settings
            [
                'key' => 'email_from_address',
                'value' => 'noreply@institusi.ac.id',
                'type' => 'text',
                'group' => 'email',
                'description' => 'Email pengirim default',
                'is_public' => false,
            ],
            [
                'key' => 'email_from_name',
                'value' => 'SIM-PM',
                'type' => 'text',
                'group' => 'email',
                'description' => 'Nama pengirim email',
                'is_public' => false,
            ],

            // System Settings
            [
                'key' => 'maintenance_mode',
                'value' => 'false',
                'type' => 'boolean',
                'group' => 'system',
                'description' => 'Mode maintenance',
                'is_public' => true,
            ],
            [
                'key' => 'maintenance_message',
                'value' => 'Sistem sedang dalam pemeliharaan. Silakan coba lagi nanti.',
                'type' => 'text',
                'group' => 'system',
                'description' => 'Pesan maintenance',
                'is_public' => true,
            ],
            [
                'key' => 'timezone',
                'value' => 'Asia/Jakarta',
                'type' => 'text',
                'group' => 'system',
                'description' => 'Timezone aplikasi',
                'is_public' => false,
            ],
            [
                'key' => 'date_format',
                'value' => 'd/m/Y',
                'type' => 'text',
                'group' => 'system',
                'description' => 'Format tanggal',
                'is_public' => false,
            ],
            [
                'key' => 'time_format',
                'value' => 'H:i',
                'type' => 'text',
                'group' => 'system',
                'description' => 'Format waktu',
                'is_public' => false,
            ],

            // Feature Flags
            [
                'key' => 'enable_registration',
                'value' => 'false',
                'type' => 'boolean',
                'group' => 'features',
                'description' => 'Aktifkan registrasi user baru',
                'is_public' => true,
            ],
            [
                'key' => 'enable_notifications',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'features',
                'description' => 'Aktifkan notifikasi',
                'is_public' => false,
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
