<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotification;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Tests\TestCase;

class P13CacheQueueTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin', 'email' => 'admin@example.com',
            'password' => Hash::make('password123'), 'role' => 'admin',
        ]);
    }

    private function project(string $name, Category $cat, bool $featured = false, string $status = 'published'): Project
    {
        return Project::create([
            'name' => $name, 'slug' => Str::slug($name), 'category_id' => $cat->id,
            'status' => $status, 'is_featured' => $featured,
        ]);
    }

    // Hitung query "select * from <table>" (atau yang memuat $needle) selama closure dijalankan.
    private function queriesOn(string $table, callable $fn, string $needle = ''): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $fn();
        $count = collect(DB::getQueryLog())
            ->filter(fn ($q) => str_contains($q['query'], "from \"{$table}\"")
                && str_contains($q['query'], $needle))
            ->count();
        DB::disableQueryLog();

        return $count;
    }

    public function test_home_caches_featured_and_skills(): void
    {
        $web = Category::create(['name' => 'Web', 'slug' => 'web']);
        $this->project('Laravel Blog', $web, true);
        $this->project('Draft Unggulan', $web, true, 'draft');
        $this->project('Biasa', $web);
        Skill::create(['name' => 'PHP', 'level' => 85]);

        $first = $this->queriesOn('projects', fn () => $this->get('/')
            ->assertOk()->assertViewIs('portofolio.home')
            ->assertSee('Laravel Blog')->assertDontSee('Draft Unggulan')->assertSee('PHP'));

        $this->assertSame(1, $first);
        $this->assertTrue(Cache::has('portfolio.featured'));
        $this->assertTrue(Cache::has('portfolio.skills'));

        // Muatan kedua: query projects dan skills hilang (HIT).
        $this->assertSame(0, $this->queriesOn('projects', fn () => $this->get('/')->assertOk()));
        $this->assertSame(0, $this->queriesOn('skills', fn () => $this->get('/')->assertOk()));
    }

    public function test_projects_page_caches_categories_but_not_search(): void
    {
        $web = Category::create(['name' => 'Web', 'slug' => 'web']);
        $this->project('Laravel Blog', $web);
        $this->project('Aplikasi Kasir', $web);

        $this->get('/projects')->assertOk()->assertViewIs('portofolio.projects');
        $this->assertTrue(Cache::has('portfolio.categories'));

        $this->assertSame(0, $this->queriesOn('categories', fn () => $this->get('/projects?search=kasir')
            ->assertSee('Aplikasi Kasir')->assertDontSee('Laravel Blog'), 'order by "name"'));

        // Hasil search tetap dinamis (tidak di-cache).
        $this->get('/projects?search=blog')->assertSee('Laravel Blog')->assertDontSee('Aplikasi Kasir');
    }

    public function test_stale_cache_without_forget_then_project_update_forgets_featured(): void
    {
        $web = Category::create(['name' => 'Web', 'slug' => 'web']);
        $this->project('Laravel Blog', $web, true);
        $kasir = $this->project('Aplikasi Kasir', $web);

        $this->get('/')->assertDontSee('Aplikasi Kasir');

        // Perubahan langsung ke database (tanpa controller) membuat cache basi.
        $kasir->update(['is_featured' => true]);
        $this->assertSame(2, Project::where('is_featured', true)->count());
        $this->assertSame(1, Cache::get('portfolio.featured')->count());

        // Lewat ProjectController::update, cache dihapus sehingga Home langsung fresh.
        $this->actingAs($this->admin())->put('/post/projects/' . $kasir->id, [
            'name' => 'Aplikasi Kasir', 'category_id' => $web->id,
            'status' => 'published', 'is_featured' => '1', 'description' => 'Kasir toko',
        ])->assertRedirect('/post/projects')->assertSessionHas('success', 'Project diperbarui.');

        $this->assertFalse(Cache::has('portfolio.featured'));
        $this->get('/')->assertSee('Aplikasi Kasir');
    }

    public function test_project_store_and_destroy_forget_featured(): void
    {
        $web = Category::create(['name' => 'Web', 'slug' => 'web']);
        $admin = $this->admin();

        Cache::put('portfolio.featured', collect(), 1800);
        $this->actingAs($admin)->post('/post/projects', [
            'name' => 'Project Baru', 'category_id' => $web->id, 'status' => 'published', 'is_featured' => '1',
        ])->assertRedirect();
        $this->assertFalse(Cache::has('portfolio.featured'));

        Cache::put('portfolio.featured', collect(), 1800);
        $this->actingAs($admin)->delete('/post/projects/' . Project::first()->id)->assertRedirect();
        $this->assertFalse(Cache::has('portfolio.featured'));
    }

    public function test_category_crud_forgets_two_keys(): void
    {
        $admin = $this->admin();
        $web = Category::create(['name' => 'Web', 'slug' => 'web']);
        $this->project('Laravel Blog', $web, true);

        $this->get('/');
        $this->get('/projects');
        $this->assertTrue(Cache::has('portfolio.featured'));
        $this->assertTrue(Cache::has('portfolio.categories'));

        $this->actingAs($admin)->put('/post/categories/' . $web->id, ['name' => 'Web Development'])
            ->assertRedirect('/post/categories')->assertSessionHas('success', 'Kategori diperbarui.');

        $this->assertFalse(Cache::has('portfolio.featured'));
        $this->assertFalse(Cache::has('portfolio.categories'));
        $this->assertSame('web-development', $web->fresh()->slug);
        $this->get('/')->assertSee('Web Development');

        $this->get('/projects');
        $this->actingAs($admin)->post('/post/categories', ['name' => 'Game'])->assertRedirect('/post/categories');
        $this->assertFalse(Cache::has('portfolio.categories'));

        $this->get('/projects');
        $game = Category::where('slug', 'game')->first();
        $this->actingAs($admin)->delete('/post/categories/' . $game->id)->assertRedirect('/post/categories');
        $this->assertFalse(Cache::has('portfolio.categories'));
        $this->assertDatabaseMissing('categories', ['slug' => 'game']);
    }

    public function test_skill_store_update_destroy_forget_skills(): void
    {
        $admin = $this->admin();
        $php = Skill::create(['name' => 'PHP', 'level' => 85]);

        $this->get('/');
        $this->actingAs($admin)->post('/post/skills', ['name' => 'Git', 'level' => 75])->assertRedirect('/post/skills');
        $this->assertFalse(Cache::has('portfolio.skills'));
        $this->get('/')->assertSee('Git');

        $this->actingAs($admin)->put('/post/skills/' . $php->id, ['name' => 'PHP 8', 'level' => 90]);
        $this->assertFalse(Cache::has('portfolio.skills'));
        $this->get('/')->assertSee('PHP 8');

        $this->actingAs($admin)->delete('/post/skills/' . $php->id)->assertRedirect('/post/skills');
        $this->assertFalse(Cache::has('portfolio.skills'));
        $this->get('/')->assertDontSee('PHP 8');
    }

    public function test_latihan1_experiences_and_educations_are_cached_and_invalidated(): void
    {
        $admin = $this->admin();
        Experience::create(['position' => 'Anggota Divisi Web', 'company' => 'HIMA', 'start_year' => 2025]);
        Education::create(['institution' => 'Universitas Gadjah Mada', 'start_year' => 2025]);

        $this->get('/about')->assertOk()->assertSee('Anggota Divisi Web');
        $this->get('/education')->assertOk()->assertSee('Universitas Gadjah Mada');
        $this->assertSame(0, $this->queriesOn('experiences', fn () => $this->get('/about')));
        $this->assertSame(0, $this->queriesOn('education', fn () => $this->get('/education')));

        $this->actingAs($admin)->post('/post/experiences', [
            'position' => 'Kontributor Open Source', 'company' => 'GitHub', 'start_year' => 2026,
        ])->assertRedirect('/post/experiences');
        $this->assertFalse(Cache::has('portfolio.experiences'));
        $this->get('/about')->assertSee('Kontributor Open Source');

        $edu = Education::first();
        $this->actingAs($admin)->put('/post/educations/' . $edu->id, [
            'institution' => 'Universitas Gadjah Mada', 'major' => 'D4 TRPL', 'start_year' => 2025,
        ])->assertRedirect('/post/educations');
        $this->assertFalse(Cache::has('portfolio.educations'));
        $this->get('/education')->assertSee('D4 TRPL');

        $this->actingAs($admin)->delete('/post/educations/' . $edu->id);
        $this->assertFalse(Cache::has('portfolio.educations'));
        $this->get('/education')->assertSee('Belum ada data pendidikan.');
    }

    public function test_latihan2_dashboard_shows_cache_status_and_clear_button(): void
    {
        $admin = $this->admin();
        $this->get('/');

        $this->actingAs($admin)->get('/post/dashboard')
            ->assertSee('Status Cache')->assertSee('portfolio.featured')->assertSee('Tersimpan');

        $this->actingAs($admin)->post('/post/cache/clear')
            ->assertRedirect('/post/dashboard')->assertSessionHas('success');

        $this->assertFalse(Cache::has('portfolio.featured'));
        $this->assertFalse(Cache::has('portfolio.skills'));
        $this->actingAs($admin)->get('/post/dashboard')->assertDontSee('Tersimpan');

        // Hanya admin.
        $this->post('/logout');
        $this->post('/post/cache/clear')->assertRedirect('/login');
    }

    public function test_contact_store_dispatches_job_to_queue(): void
    {
        Queue::fake();

        $this->post('/contact', [
            'name' => 'Budi Santoso', 'email' => 'budi@example.com',
            'message' => 'Halo, saya tertarik dengan project Anda.',
        ])->assertRedirect()->assertSessionHas('success', 'Pesan berhasil dikirim. Terima kasih!');

        $contact = Contact::first();
        Queue::assertPushed(SendContactNotification::class, fn ($job) => $job->contact->is($contact));
    }

    public function test_job_handle_writes_info_log(): void
    {
        $contact = Contact::create(['name' => 'Budi Santoso', 'email' => 'budi@example.com', 'message' => 'Halo halo halo']);

        Log::shouldReceive('info')->once()
            ->with('Pesan baru dari Budi Santoso', ['contact_id' => $contact->id]);

        $job = new SendContactNotification($contact);
        $this->assertInstanceOf(\Illuminate\Contracts\Queue\ShouldQueue::class, $job);
        $this->assertSame(2, $job->tries);

        // handle() memakai sleep(3); di test cukup dipanggil sekali.
        $job->handle();
    }

    public function test_latihan3_failed_writes_error_log_with_message_id(): void
    {
        $contact = Contact::create(['name' => 'Siti Aminah', 'email' => 'siti@example.com', 'message' => 'Halo halo halo']);

        Log::shouldReceive('error')->once()
            ->with('Job gagal: Simulasi gagal', ['contact_id' => $contact->id]);

        (new SendContactNotification($contact))->failed(new \Exception('Simulasi gagal'));
    }

    public function test_latihan4_dashboard_shows_pending_and_failed_jobs(): void
    {
        $admin = $this->admin();

        DB::table('jobs')->insert([
            'queue' => 'default', 'payload' => '{}', 'attempts' => 0,
            'available_at' => now()->timestamp, 'created_at' => now()->timestamp,
        ]);
        DB::table('failed_jobs')->insert([
            'uuid' => (string) Str::uuid(), 'connection' => 'database', 'queue' => 'default',
            'payload' => '{}', 'exception' => 'Exception: Simulasi gagal',
        ]);

        $this->actingAs($admin)->get('/post/dashboard')
            ->assertViewHas('pendingJobs', 1)
            ->assertViewHas('failedJobs', 1)
            ->assertSee('Pending Jobs')->assertSee('Failed Jobs');
    }
}
