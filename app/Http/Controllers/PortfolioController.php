<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PortfolioController extends Controller
{
    // P13: data Home jarang berubah dan sama untuk semua pengunjung, jadi di-cache.
    // Cache::remember('key', detik, fn) = ambil dari cache; jika kosong jalankan closure lalu simpan.
    public function home()
    {
        $featured = Cache::remember('portfolio.featured', 1800, fn () =>
            Project::with('category', 'technologies')
                ->where('status', 'published')
                ->where('is_featured', true)
                ->latest()->take(6)->get());

        $skills = Cache::remember('portfolio.skills', 3600, fn () =>
            Skill::orderBy('name')->get());

        return view('portofolio.home', compact('featured', 'skills'));
    }

    // P13 Latihan 1: pengalaman di halaman About di-cache.
    public function about()
    {
        $experiences = Cache::remember('portfolio.experiences', 3600, fn () =>
            Experience::orderByDesc('start_year')->get());

        return view('about', compact('experiences'));
    }

    // P13 Latihan 1: riwayat pendidikan di halaman Education di-cache.
    public function education()
    {
        $educations = Cache::remember('portfolio.educations', 3600, fn () =>
            Education::orderByDesc('start_year')->get());

        return view('education', compact('educations'));
    }

    // P11: halaman publik daftar project dengan search, filter, sorting, pagination.
    // Query dibangun bertahap; when() hanya menjalankan closure jika nilainya terisi.
    // P13: query search, filter, sorting dan paginate TIDAK di-cache (kombinasi parameternya tidak terbatas).
    public function projects(Request $request)
    {
        $query = Project::with('category', 'technologies')
            ->where('status', 'published')
            ->when($request->search, fn ($q, $s) =>
                $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")
                    ->orWhere('short_description', 'like', "%{$s}%")
                    ->orWhere('description', 'like', "%{$s}%")))
            ->when($request->category, fn ($q, $c) =>
                $q->whereHas('category', fn ($w) => $w->where('slug', $c)))
            // Latihan: filter technology lewat relasi many-to-many.
            ->when($request->technology, fn ($q, $t) =>
                $q->whereHas('technologies', fn ($w) => $w->where('slug', $t)));

        switch ($request->query('sort')) {
            case 'terlama':
                $query->oldest();
                break;
            case 'az':
            case 'judul': // slide Pengujian memakai sort=judul
                $query->orderBy('name');
                break;
            case 'tanggal': // Latihan: sort berdasarkan project_date
                $query->orderByDesc('project_date');
                break;
            default:
                $query->latest();
        }

        $projects = $query->paginate(9)->withQueryString();   // 9 item / halaman

        // P13: hanya daftar kategori untuk dropdown yang di-cache.
        $categories = Cache::remember('portfolio.categories', 3600, fn () =>
            Category::orderBy('name')->get());

        // Dropdown technology (latihan P11) tidak ada di tabel invalidation modul, jadi tetap query biasa.
        $technologies = Technology::orderBy('name')->get();

        return view('portofolio.projects', compact('projects', 'categories', 'technologies'));
    }

    // Detail lewat slug. Project draft dibuka lewat URL harus 404.
    public function show(Project $project)
    {
        abort_if($project->status !== 'published', 404);
        $project->load('category', 'technologies', 'images');
        return view('portofolio.project', compact('project'));
    }
}
