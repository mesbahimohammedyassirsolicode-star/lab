<?php

namespace Tests\Feature;

use App\Models\Categorie;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoriesPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_page_renders_categories_in_an_alpine_list_when_they_exist(): void
    {
        $categorie = Categorie::factory()->create([
            'nom' => 'Cuisine marocaine',
            'description' => 'Plats traditionnels',
        ]);

        $response = $this->get(route('categories'));

        $response->assertOk();
        $response->assertSee('cdn.jsdelivr.net/npm/alpinejs');
        $response->assertSee('x-for');
        $response->assertSee($categorie->nom);
        $response->assertSee($categorie->description);
    }

    public function test_page_renders_empty_state_when_no_categories_exist(): void
    {
        $response = $this->get(route('categories'));

        $response->assertOk();
        $response->assertSee("Aucune catégorie n'a encore été ajoutée.", false);
    }

    public function test_x_data_attribute_holds_json_that_decodes_to_the_categories(): void
    {
        $categorie = Categorie::factory()->create([
            'nom' => 'Cuisine marocaine',
            'description' => 'Plats traditionnels',
        ]);

        $response = $this->get(route('categories'));

        $response->assertOk();
        preg_match('/x-data="([^"]*)"/', $response->getContent(), $matches);

        $this->assertNotEmpty(
            $matches,
            'The Alpine x-data attribute must not be terminated early by an unescaped quote.'
        );
        $this->assertStringContainsString(
            $categorie->nom,
            html_entity_decode($matches[1], ENT_QUOTES)
        );
    }
}
