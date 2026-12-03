<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// P14: halaman publik portofolio.
class PortfolioPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_projects_page_lists_published_project(): void
    {
        $project = Project::factory()->published()->create(['name' => 'Laravel Blog']);
        $draft = Project::factory()->draft()->create(['name' => 'Rahasia Draft']);

        $this->get('/projects')
            ->assertOk()
            ->assertSee($project->name)
            ->assertDontSee($draft->name);
    }

    public function test_project_detail_opens_by_slug(): void
    {
        $project = Project::factory()->published()->create();

        $this->get('/projects/'.$project->slug)
            ->assertOk()
            ->assertSee($project->name);
    }

    public function test_unknown_slug_returns_404(): void
    {
        $this->get('/projects/slug-yang-tidak-ada')->assertNotFound();
    }
}