<?php

namespace Database\Factories;

use App\Models\Mahasiswa;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Mahasiswa>
 */
class MahasiswaFactory extends Factory
{
    protected $model = Mahasiswa::class;

    public function definition(): array
    {
        $nama = fake('id_ID')->name();

        return [
            'nim' => fake()->unique()->numerify('23########'),
            'nama' => $nama,
            'email' => Str::slug($nama, '.') . fake()->unique()->numberBetween(1, 99999) . '@student.kampus.ac.id',
            'program_studi' => fake()->randomElement([
                'Teknik Informatika',
                'Sistem Informasi',
                'Teknologi Rekayasa Perangkat Lunak',
                'Manajemen Informatika',
            ]),
            'semester' => fake()->numberBetween(1, 8),
            'jenis_kelamin' => fake()->randomElement(['Laki-laki', 'Perempuan']),
            'no_hp' => '08' . fake()->numerify('##########'),
            'alamat' => fake('id_ID')->address(),
        ];
    }
}
