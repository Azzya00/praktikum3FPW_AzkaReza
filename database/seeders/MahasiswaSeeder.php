<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('mahasiswa')->insert([
            [
                'nama' => 'Franz Kafka',
                'npm' => '2310631170127',
                'prodi' => 'Teknik Informatika',
                'fakultas' => 'Fakultas Ilmu Komputer',
                'semester' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Friedrich Nietzshe',
                'npm' => '2310631170124',
                'prodi' => 'Sistem Informasi',
                'fakultas' => 'Fakultas Ilmu Komputer',
                'semester' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Alberts Camus',
                'npm' => '2310631170126',
                'prodi' => 'Teknik Elektro',
                'fakultas' => 'Fakultas Teknik',
                'semester' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Michel forcault',
                'npm' => '2310631170128',
                'prodi' => 'Sistem Informasi',
                'fakultas' => 'Fakultas Ilmu Komputer',
                'semester' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'samuel Beckett',
                'npm' => '2310631170122',
                'prodi' => 'Teknik Sipil',
                'fakultas' => 'Fakultas Teknik',
                'semester' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Arthur Schopenhauer',
                'npm' => '2310631170129',
                'prodi' => 'Teknik Industri',
                'fakultas' => 'Fakultas Teknik',
                'semester' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
