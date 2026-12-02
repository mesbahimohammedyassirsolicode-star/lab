<?php

namespace Tests\Feature;

use App\Models\Categorie;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoriesApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_returns_the_categories_as_json(): void
    {
        $categorie = Categorie::factory()->create([
            'nom' => 'Cuisine marocaine',
            'description' => 'Plats traditionnels',
        ]);

        $response = $this->getJson(route('categories.api'));

        $response->assertOk();
        $response->assertJsonFragment([
            'id' => $categorie->id,
            'nom' => 'Cuisine marocaine',
            'description' => 'Plats traditionnels',
        ]);
    }

    public function test_api_returns_an_empty_array_when_no_categories_exist(): void
    {
        $response = $this->getJson(route('categories.api'));

        $response->assertOk();
        $response->assertExactJson([]);
    }

    public function test_the_api_demo_page_renders_the_alpine_fetch_component(): void
    {
        $response = $this->get(route('categories.json'));

        $response->assertOk();
        $response->assertSee('cdn.jsdelivr.net/npm/alpinejs');
        $response->assertSee("fetch('/api/categories')", false);
    }
}
