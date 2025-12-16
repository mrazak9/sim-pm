<?php

namespace Database\Factories;

use App\Models\InstrumenAkreditasi;
use Illuminate\Database\Eloquent\Factories\Factory;

class InstrumenAkreditasiFactory extends Factory
{
    protected $model = InstrumenAkreditasi::class;

    public function definition(): array
    {
        return [
            'nama' => $this->faker->randomElement(['IAPT 4.0', 'IAPT 3.0', 'LAM-PTKes']),
            'kode' => $this->faker->unique()->regexify('[A-Z]{4}-[0-9]'),
            'jenis' => $this->faker->randomElement(['institusi', 'program_studi', 'both']),
            'lembaga' => $this->faker->randomElement(['BAN-PT', 'LAM-PTKes', 'LAMDIK']),
            'tahun_berlaku' => $this->faker->year(),
            'deskripsi' => $this->faker->sentence(),
            'is_active' => true,
        ];
    }
}
