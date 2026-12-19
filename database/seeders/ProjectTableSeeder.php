<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ProjectTableSeeder extends Seeder
{
    /**
     * Mengisi 8 project contoh yang realistis.
     */
    public function run(): void
    {
        // Tabel projects dipakai foreign key project_images, jadi cek FK
        // dimatikan sebentar supaya truncate tidak ditolak MySQL.
        Schema::disableForeignKeyConstraints();
        ProjectImage::truncate();
        Project::truncate();
        Schema::enableForeignKeyConstraints();

        $category = Category::pluck('id', 'name');
        $tech = Technology::pluck('id', 'name');

        // Project nyata yang pernah dikerjakan selama kuliah (bukan "Project Judul Ke-N"),
        // supaya halaman publik dan API menampilkan data yang bermakna.
        $projects = [
            [
                'name' => 'Portofolio Laravel',
                'category' => 'Web',
                'short' => 'Website portofolio pribadi dengan panel admin, REST API, cache, dan queue.',
                'desc' => "Proyek akhir Praktikum Pemrograman Web Lanjut.\nFitur: CRUD project dengan upload thumbnail dan galeri, search dan filter, REST API dengan rate limit, cache halaman publik, notifikasi kontak lewat queue, serta deployment Docker Compose.",
                'tech' => ['Laravel', 'PHP', 'MySQL', 'Tailwind CSS'],
                'repo' => 'https://github.com/555857-x/laravel-pertemuan-13',
                'days' => 5,
                'featured' => true,
            ],
            [
                'name' => 'Siberka App',
                'category' => 'Mobile',
                'short' => 'Aplikasi Android edukasi keamanan digital lewat simulasi interaktif.',
                'desc' => "Aplikasi native Android hasil kerja kelompok mata kuliah UI/UX.\nDibangun dengan Kotlin dan Jetpack Compose, data lokal memakai Room, arsitektur MVVM.",
                'tech' => ['Kotlin', 'Jetpack Compose'],
                'repo' => 'https://github.com/555857-x/Siberka-App',
                'days' => 18,
                'featured' => true,
            ],
            [
                'name' => 'Konekin',
                'category' => 'Mobile',
                'short' => 'Aplikasi Android yang mengambil data dari REST API memakai Retrofit.',
                'desc' => "Tugas praktikum Pemrograman Perangkat Bergerak modul Retrofit.\nMenampilkan data dari API publik dalam daftar dan halaman detail.",
                'tech' => ['Kotlin'],
                'repo' => 'https://github.com/555857-x/Konekin',
                'days' => 45,
                'featured' => true,
            ],
            [
                'name' => 'NotesApp',
                'category' => 'Mobile',
                'short' => 'Aplikasi catatan Android dengan penyimpanan lokal Room.',
                'desc' => "Tugas praktikum modul Room.\nCatatan bisa ditambah, diubah, dan dihapus, tersimpan di database lokal perangkat.",
                'tech' => ['Kotlin'],
                'repo' => 'https://github.com/555857-x/NotesApp',
                'days' => 25,
                'featured' => false,
            ],
            [
                'name' => 'Laravel Blog',
                'category' => 'Web',
                'short' => 'Blog sederhana dengan Laravel untuk latihan CRUD dan Eloquent.',
                'desc' => 'Latihan awal Laravel: routing, controller, Blade, migration, dan Eloquent ORM.',
                'tech' => ['Laravel', 'PHP', 'MySQL', 'Bootstrap'],
                'repo' => null,
                'days' => 70,
                'featured' => false,
            ],
            [
                'name' => 'CRUD PHP Native',
                'category' => 'Web',
                'short' => 'Aplikasi CRUD dengan PHP murni dan PDO sebelum memakai framework.',
                'desc' => 'Kilas balik sebelum Laravel: koneksi database dengan PDO, form tambah dan edit data, serta validasi sederhana.',
                'tech' => ['PHP', 'MySQL', 'Bootstrap'],
                'repo' => null,
                'days' => 100,
                'featured' => false,
            ],
            [
                'name' => 'Counter Compose',
                'category' => 'Mobile',
                'short' => 'Latihan state di Jetpack Compose lewat aplikasi penghitung.',
                'desc' => 'Latihan dasar Jetpack Compose: state, recomposition, dan tombol interaktif.',
                'tech' => ['Kotlin', 'Jetpack Compose'],
                'repo' => 'https://github.com/555857-x/CounterComposee',
                'days' => 33,
                'featured' => false,
                'status' => 'draft',
            ],
            [
                'name' => 'Aplikasi Kasir',
                'category' => 'Desktop',
                'short' => 'Rancangan aplikasi kasir untuk toko kecil (masih draft).',
                'desc' => 'Konsep aplikasi kasir: data barang, transaksi, dan laporan harian.',
                'tech' => ['JavaScript', 'MySQL'],
                'repo' => null,
                'days' => 12,
                'featured' => false,
                'status' => 'draft',
            ],
        ];

        foreach ($projects as $data) {
            $project = Project::create([
                'name' => $data['name'],
                'slug' => Str::slug($data['name']),           // P11
                'category_id' => $category[$data['category']] ?? $category->first(),
                'short_description' => $data['short'],
                'description' => $data['desc'],
                'status' => $data['status'] ?? 'published',
                'is_featured' => $data['featured'],
                'repository_url' => $data['repo'],
                'project_date' => now()->subDays($data['days']),
                'started_at' => now()->subDays($data['days'] + 14),
            ]);

            // P11: isi pivot project_technology.
            $project->technologies()->attach(
                collect($data['tech'])->map(fn ($name) => $tech[$name] ?? null)->filter()
            );
        }
    }
}
