<?php

namespace Database\Factories;

use App\Models\Dosen;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Dosen>
 */
class DosenFactory extends Factory
{
    protected $model = Dosen::class;

    public function definition(): array
    {
        $nama = fake('id_ID')->name();

        return [
            'nidn' => fake()->unique()->numerify('##########'),
            'nama' => $nama,
            'email' => Str::slug($nama, '.') . fake()->unique()->numberBetween(1, 9999) . '@kampus.ac.id',
            'program_studi' => fake()->randomElement([
                'Teknik Informatika',
                'Sistem Informasi',
                'Teknologi Rekayasa Perangkat Lunak',
                'Manajemen Informatika',
            ]),
            'no_hp' => '08' . fake()->numerify('##########'),
            'alamat' => fake('id_ID')->address(),
        ];
    }
}
