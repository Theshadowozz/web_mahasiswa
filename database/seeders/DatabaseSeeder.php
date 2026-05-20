<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
        }

        Mahasiswa::truncate();
        Dosen::truncate();
        Prodi::truncate();

        if (DB::getDriverName() === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }

        User::query()->updateOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => bcrypt('password')]
        );

        $prodiData = [
            ['kode_prodi' => 'TI', 'nama_prodi' => 'Teknik Informatika', 'jenjang' => 'D4', 'fakultas' => 'Fakultas Ilmu Komputer'],
            ['kode_prodi' => 'SI', 'nama_prodi' => 'Sistem Informasi', 'jenjang' => 'S1', 'fakultas' => 'Fakultas Ilmu Komputer'],
            ['kode_prodi' => 'TRPL', 'nama_prodi' => 'Teknologi Rekayasa Perangkat Lunak', 'jenjang' => 'D4', 'fakultas' => 'Fakultas Ilmu Komputer'],
            ['kode_prodi' => 'MI', 'nama_prodi' => 'Manajemen Informatika', 'jenjang' => 'D3', 'fakultas' => 'Fakultas Ilmu Komputer'],
        ];

        $kepalaProdi = [
            'TI' => 'Dr. Andi Pratama, M.Kom.',
            'SI' => 'Dr. Siti Rahmawati, M.Si.',
            'TRPL' => 'Rizky Maulana, M.Kom.',
            'MI' => 'Dewi Lestari, M.T.',
        ];

        collect($prodiData)->each(function (array $prodi) use ($kepalaProdi) {
            Prodi::factory()->create([
                ...$prodi,
                'kepala_prodi' => $kepalaProdi[$prodi['kode_prodi']],
            ]);
        });

        $prodiNames = collect($prodiData)->pluck('nama_prodi')->values();

        Dosen::factory()
            ->count(30)
            ->sequence(fn ($sequence) => [
                'nidn' => str_pad((string) (1010010000 + $sequence->index), 10, '0', STR_PAD_LEFT),
                'program_studi' => $prodiNames[$sequence->index % $prodiNames->count()],
            ])
            ->create();

        Mahasiswa::factory()
            ->count(360)
            ->sequence(fn ($sequence) => [
                'nim' => $this->makeNim($sequence->index, $prodiData),
                'program_studi' => $prodiData[$sequence->index % count($prodiData)]['nama_prodi'],
                'email' => 'mahasiswa' . str_pad((string) ($sequence->index + 1), 3, '0', STR_PAD_LEFT) . '@student.kampus.ac.id',
                'semester' => ($sequence->index % 8) + 1,
            ])
            ->create();
    }

    private function makeNim(int $index, array $prodiData): string
    {
        $prodi = $prodiData[$index % count($prodiData)];
        $kodeAngka = match ($prodi['kode_prodi']) {
            'TI' => '01',
            'SI' => '02',
            'TRPL' => '03',
            'MI' => '04',
        };

        return '23' . $kodeAngka . str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT);
    }
}
