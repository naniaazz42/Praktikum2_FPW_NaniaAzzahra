<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mahasiswa')->insert([
            [
                'nama' => 'Asfa Salsabila',
                'npm' => '210001',
                'prodi' => 'Informatika',
                'fakultas' => 'Teknik',
                'semester' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Fitria Hidayanti',
                'npm' => '210002',
                'prodi' => 'Informatika',
                'fakultas' => 'Teknik',
                'semester' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Rahma Nabila',
                'npm' => '210003',
                'prodi' => 'Ilmu Hukum',
                'fakultas' => 'Hukum',
                'semester' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Cinta Nunki',
                'npm' => '210004',
                'prodi' => 'Akuntansi',
                'fakultas' => 'Ekonomi',
                'semester' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Dini',
                'npm' => '210005',
                'prodi' => 'Pendidikan Bahasa Inggris',
                'fakultas' => 'Pendidikan',
                'semester' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}