<?php

namespace Database\Factories;

use App\Models\Prodi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Prodi>
 */
class ProdiFactory extends Factory
{
    protected $model = Prodi::class;

    public function definition(): array
    {
        return [
            'kode_prodi' => strtoupper(fake()->unique()->bothify('PRD###')),
            'nama_prodi' => fake()->randomElement([
                'Teknik Informatika',
                'Sistem Informasi',
                'Teknologi Rekayasa Perangkat Lunak',
                'Manajemen Informatika',
            ]),
            'jenjang' => fake()->randomElement(['D3', 'D4', 'S1']),
            'fakultas' => 'Fakultas Ilmu Komputer',
            'kepala_prodi' => fake('id_ID')->name(),
        ];
    }
}
