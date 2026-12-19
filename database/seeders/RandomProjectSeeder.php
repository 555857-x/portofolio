<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class RandomProjectSeeder extends Seeder
{
    /**
     * Mengisi 25 project dengan judul acak.
     */
    public function run(): void
    {
        // Dibuat lebih lama dari project contoh, jadi urutan "Terbaru" menampilkan project nyata dulu.
        Project::factory()
            ->count(25)
            ->sequence(fn ($sequence) => ['created_at' => now()->subDays(120 + $sequence->index)])
            ->create();
    }
}
