<?php

namespace Database\Seeders;

use App\Models\Education;
use Illuminate\Database\Seeder;

class EducationSeeder extends Seeder
{
    // Isi awal sama dengan halaman education statis sebelumnya.
    public function run(): void
    {
        Education::updateOrCreate(
            ['institution' => 'Universitas Gadjah Mada'],
            ['major' => 'D4 Teknologi Rekayasa Perangkat Lunak', 'start_year' => 2025, 'end_year' => null]
        );
    }
}
