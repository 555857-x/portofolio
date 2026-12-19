<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Data acak untuk satu project.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Nama project dirangkai dari jenis aplikasi + tema supaya terbaca seperti project nyata.
        $jenis = ['Sistem Informasi', 'Aplikasi', 'Dashboard', 'Website', 'Portal', 'Katalog',
            'Manajemen', 'Monitoring', 'Reservasi', 'Toko Online', 'E-Learning', 'Pendataan'];
        $tema = ['Perpustakaan', 'UMKM', 'Event Kampus', 'Kos-kosan', 'Klinik', 'Bengkel',
            'Laundry', 'Kopi', 'Inventaris Lab', 'Absensi', 'Wisata Jogja', 'Donasi'];

        $name = fake()->unique()->randomElement(
            collect($jenis)->crossJoin($tema)->map(fn ($p) => implode(' ', $p))->all()
        );

        return [
            'name' => $name,
            'slug' => Str::slug($name),                       // P11
            'short_description' => fake()->randomElement([
                'Aplikasi web untuk mencatat dan mengelola data secara terpusat.',
                'Latihan CRUD lengkap dengan validasi, upload, dan pagination.',
                'Prototipe sistem dengan login admin dan laporan sederhana.',
                'Website responsif dengan fitur pencarian dan filter data.',
            ]),                                                // P11
            'project_date' => fake()->dateTimeBetween('-1 year', 'now'), // P11
            'category_id' => Category::inRandomOrder()->value('id'),
            'description' => 'Project latihan yang dibuat untuk mempelajari alur aplikasi web: '
                .'perancangan database, pembuatan fitur CRUD, dan penyajian data di halaman publik.',
            'status' => fake()->randomElement(['draft', 'published']),
            'started_at' => fake()->dateTimeBetween('-1 year', 'now'),
            'budget' => fake()->numberBetween(5, 500) * 100000,
        ];
    }

    // P14: state siap pakai untuk test.
    public function published(): static
    {
        return $this->state(fn () => ['status' => 'published']);
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => 'draft']);
    }

    // P11: setiap project dari factory diberi 1-3 technology acak.
    public function configure(): static
    {
        return $this->afterCreating(function (Project $project) {
            $project->technologies()->attach(
                Technology::inRandomOrder()->limit(rand(1, 3))->pluck('id')
            );
        });
    }
}