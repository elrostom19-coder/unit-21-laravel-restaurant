<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Meal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get('/categories')->assertRedirect('/login');
        $this->post('/categories', ['name' => 'Drinks'])->assertRedirect('/login');
    }

    public function test_the_categories_page_lists_every_category(): void
    {
        $user = User::factory()->create();
        Category::create(['name' => 'Starters']);
        Category::create(['name' => 'Desserts']);

        $this->actingAs($user)
            ->get('/categories')
            ->assertOk()
            ->assertSee('Starters')
            ->assertSee('Desserts');
    }

    public function test_a_category_can_be_created(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/categories', ['name' => 'Drinks']);

        $response->assertRedirect(route('categories.index'));
        $response->assertSessionHas('success', 'Category added successfully.');
        $this->assertDatabaseHas('categories', ['name' => 'Drinks']);
    }

    public function test_a_category_name_is_required(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from('/categories')
            ->post('/categories', ['name' => '']);

        $response->assertRedirect('/categories');
        $response->assertSessionHasErrors('name');
        $this->assertDatabaseCount('categories', 0);
    }

    public function test_a_category_name_may_not_exceed_255_characters(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from('/categories')
            ->post('/categories', ['name' => str_repeat('a', 256)]);

        $response->assertSessionHasErrors('name');
        $this->assertDatabaseCount('categories', 0);
    }

    public function test_a_category_can_be_deleted(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Starters']);

        $response = $this->actingAs($user)->delete('/categories/'.$category->id);

        $response->assertRedirect(route('categories.index'));
        $response->assertSessionHas('success', 'Category deleted successfully.');
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_deleting_a_category_deletes_its_meals(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Starters']);
        $meal = Meal::create(['category_id' => $category->id, 'name' => 'Hummus', 'price' => 4.50]);

        $this->actingAs($user)->delete('/categories/'.$category->id);

        $this->assertDatabaseMissing('meals', ['id' => $meal->id]);
    }

    public function test_a_newly_registered_user_can_manage_categories(): void
    {
        $this->post('/register', [
            'name' => 'New Student',
            'email' => 'new.student@example.com',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ]);

        $this->assertAuthenticated();

        $this->get('/categories')->assertOk();
        $this->post('/categories', ['name' => 'Drinks'])->assertRedirect(route('categories.index'));
        $this->assertDatabaseHas('categories', ['name' => 'Drinks']);
    }
}
