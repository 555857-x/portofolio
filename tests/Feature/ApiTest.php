<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// P14: endpoint API publik (P12).
class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_projects_endpoint_returns_json_structure(): void
    {
        Project::factory()->published()->count(2)->create();

        $this->getJson('/api/projects')
            ->assertOk()
            ->assertJsonStructure(['data' => [['title', 'slug']]]);
    }

    public function test_project_detail_endpoint_returns_project(): void
    {
        $project = Project::factory()->published()->create();

        $this->getJson('/api/projects/'.$project->slug)
            ->assertOk()
            ->assertJsonPath('data.slug', $project->slug);
    }

    public function test_categories_endpoint_returns_categories(): void
    {
        Category::factory()->count(2)->create();

        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonStructure(['data' => [['id', 'slug']]]);
    }
}