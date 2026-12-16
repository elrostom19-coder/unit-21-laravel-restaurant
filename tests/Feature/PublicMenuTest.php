<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Meal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_public_menu_lists_meals_with_their_category_and_price(): void
    {
        $category = Category::create(['name' => 'Desserts']);
        Meal::create(['category_id' => $category->id, 'name' => 'Basbousa', 'price' => 3.75]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Basbousa');
        $response->assertSee('Desserts');
        $response->assertSee('$3.75');
        $response->assertDontSee('No meals added yet.');
    }

    public function test_the_public_menu_shows_the_empty_state_when_no_meals_exist(): void
    {
        $this->get('/')->assertOk()->assertSee('No meals added yet.');
    }

    public function test_the_public_menu_shows_login_and_register_links_to_visitors(): void
    {
        $this->get('/')->assertOk()->assertSee('Log in')->assertSee('Register');
    }

    public function test_the_public_menu_shows_a_dashboard_link_to_signed_in_users(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/')->assertOk()->assertSee('Dashboard');
    }
}
