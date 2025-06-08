<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;


    public function test_it_can_list_all_categories(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);

        Category::create(['title' => 'Nieuws', 'weight' => 10]);
        Category::create(['title' => 'Sport', 'weight' => 5]);

        $response = $this->get('/api/categories');

        $response->assertStatus(200)
            ->assertJsonFragment(['title' => 'Nieuws'])
            ->assertJsonFragment(['title' => 'Sport']);
    }


    public function test_it_can_show_a_single_category_with_newsitems(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $category =  Category::create(['title' => 'Nieuws', 'weight' => 10]);

        $response = $this->getJson("/api/categories/{$category->id}");

        $response->assertStatus(200)
            ->assertJsonFragment(['title' => $category->title])
            ->assertJsonStructure(['data' => [
                        'id',
                        'title',
                        'weight',
                        'newsitems',
                    ]]);

    }


    public function test_it_can_add_a_new_category(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'admin']), ['*']);

        $data = [
            'title' => 'Tech',
            'weight' => 3,
        ];

        $response = $this->postJson('/api/categories', $data);

        $response->assertStatus(200)
            ->assertJson(['message' => 'The category has been created']);

        $this->assertDatabaseHas('categories', $data);
    }


    public function test_it_validates_required_fields_when_creating_category(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'admin']), ['*']);

        $response = $this->postJson('/api/categories', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'weight']);
    }
}
