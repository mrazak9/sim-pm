<?php

namespace Database\Factories;

use App\Models\PeriodeAkreditasi;
use App\Models\InstrumenAkreditasi;
use Illuminate\Database\Eloquent\Factories\Factory;

class PeriodeAkreditasiFactory extends Factory
{
    protected $model = PeriodeAkreditasi::class;

    public function definition(): array
    {
        return [
            'nama' => 'Periode Akreditasi ' . $this->faker->year(),
            'jenis_akreditasi' => $this->faker->randomElement(['institusi', 'program_studi']),
            'lembaga' => $this->faker->randomElement(['BAN-PT', 'LAM', 'Internasional']),
            'instrumen' => $this->faker->randomElement(['IAPT 4.0', 'IAPT 3.0', 'LAM-PTKes']),
            'jenjang' => $this->faker->randomElement(['S1', 'S2', 'S3', 'D3', 'D4']),
            'tanggal_mulai' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'deadline_pengumpulan' => $this->faker->dateTimeBetween('now', '+6 months'),
            'tanggal_berakhir' => $this->faker->dateTimeBetween('+6 months', '+1 year'),
            'status' => $this->faker->randomElement(['persiapan', 'pengisian', 'review', 'submit', 'visitasi', 'selesai']),
            'keterangan' => $this->faker->optional()->sentence(),
        ];
    }
}
