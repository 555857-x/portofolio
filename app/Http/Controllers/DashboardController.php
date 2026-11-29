<?php

namespace App\Http\Controllers;

use App\Models\{Category, Contact, Project, Skill, Technology};
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // P13 Latihan 2: semua key cache portfolio yang dipakai aplikasi.
    public const CACHE_KEYS = [
        'portfolio.featured',
        'portfolio.skills',
        'portfolio.categories',
        'portfolio.experiences',
        'portfolio.educations',
    ];

    public function index()
    {
        return view('posts.dashboard', [
            'totalProjects'     => Project::count(),
            'totalCategories'   => Category::count(),
            'totalTechnologies' => Technology::count(),
            'totalSkills'       => Skill::count(),
            'latestProjects'    => Project::with('category')->latest()->take(5)->get(),

            // Latihan mandiri: Published/Draft, Skill Teratas, jumlah project per kategori.
            'totalPublished'    => Project::published()->count(),
            'totalDraft'        => Project::draft()->count(),
            'topSkill'          => Skill::orderByDesc('level')->first(),
            'categories'        => Category::withCount('projects')->orderBy('name')->get(),

            // P12 Latihan 4: jumlah pesan masuk dan yang belum dibaca.
            'totalMessages'     => Contact::count(),
            'unreadMessages'    => Contact::where('is_read', false)->count(),

            // P13 Latihan 2: status tiap key cache (true = tersimpan).
            'cacheStatus'       => collect(self::CACHE_KEYS)->mapWithKeys(fn ($key) => [$key => Cache::has($key)]),

            // P13 Latihan 4: job menunggu worker dan job yang gagal.
            'pendingJobs'       => DB::table('jobs')->count(),
            'failedJobs'        => DB::table('failed_jobs')->count(),
        ]);
    }

    // P13 Latihan 2: tombol "Bersihkan Cache" hanya menghapus key portfolio,
    // bukan cache:clear (yang juga menghapus counter throttle).
    public function clearCache()
    {
        foreach (self::CACHE_KEYS as $key) {
            Cache::forget($key);
        }

        return redirect()->route('post.dashboard.index')
            ->with('success', 'Cache portfolio berhasil dibersihkan.');
    }
}
