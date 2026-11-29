<?php

namespace Database\Seeders;

use App\Models\Experience;
use Illuminate\Database\Seeder;

class ExperienceSeeder extends Seeder
{
    // Data contoh, silakan diganti dengan pengalaman sendiri lewat /post/experiences.
    public function run(): void
    {
        $experiences = [
            ['position' => 'Anggota Divisi Web', 'company' => 'Himpunan Mahasiswa TRPL', 'start_year' => 2025, 'end_year' => null,
             'description' => 'Membantu membuat dan merawat website himpunan.'],
            ['position' => 'Peserta Praktikum PPW2', 'company' => 'Sekolah Vokasi UGM', 'start_year' => 2026, 'end_year' => null,
             'description' => 'Membangun aplikasi portofolio dengan Laravel 12.'],
        ];

        foreach ($experiences as $data) {
            Experience::updateOrCreate(['position' => $data['position'], 'company' => $data['company']], $data);
        }
    }
}
