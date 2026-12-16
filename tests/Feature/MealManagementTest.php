<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Meal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MealManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get('/meals')->assertRedirect('/login');
        $this->post('/meals', ['name' => 'Hummus'])->assertRedirect('/login');
    }

    public function test_the_meals_page_lists_meals_with_their_category_and_price(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Starters']);
        Meal::create(['category_id' => $category->id, 'name' => 'Hummus', 'price' => 4.50]);

        $this->actingAs($user)
            ->get('/meals')
            ->assertOk()
            ->assertSee('Hummus')
            ->assertSee('Starters')
            ->assertSee('$4.50');
    }

    public function test_a_meal_can_be_created(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Main Courses']);

        $response = $this->actingAs($user)->post('/meals', [
            'name' => 'Chicken Shawarma Plate',
            'price' => 12.75,
            'category_id' => $category->id,
        ]);

        $response->assertRedirect(route('meals.index'));
        $response->assertSessionHas('success', 'Meal added successfully.');
        $this->assertDatabaseHas('meals', [
            'name' => 'Chicken Shawarma Plate',
            'price' => 12.75,
            'category_id' => $category->id,
        ]);
    }

    public function test_a_meal_name_and_price_are_required(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Drinks']);

        $response = $this->actingAs($user)
            ->from('/meals')
            ->post('/meals', ['name' => '', 'price' => '', 'category_id' => $category->id]);

        $response->assertRedirect('/meals');
        $response->assertSessionHasErrors(['name', 'price']);
        $this->assertDatabaseCount('meals', 0);
    }

    public function test_the_price_must_be_numeric(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Drinks']);

        $response = $this->actingAs($user)
            ->from('/meals')
            ->post('/meals', ['name' => 'Tea', 'price' => 'free', 'category_id' => $category->id]);

        $response->assertSessionHasErrors('price');
        $this->assertDatabaseCount('meals', 0);
    }

    public function test_the_price_may_not_be_negative(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Drinks']);

        $response = $this->actingAs($user)
            ->from('/meals')
            ->post('/meals', ['name' => 'Tea', 'price' => -1, 'category_id' => $category->id]);

        $response->assertSessionHasErrors('price');
        $this->assertDatabaseCount('meals', 0);
    }

    public function test_the_category_must_exist(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from('/meals')
            ->post('/meals', ['name' => 'Tea', 'price' => 1.50, 'category_id' => 999]);

        $response->assertSessionHasErrors('category_id');
        $this->assertDatabaseCount('meals', 0);
    }

    public function test_a_meal_can_be_deleted(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Drinks']);
        $meal = Meal::create(['category_id' => $category->id, 'name' => 'Tea', 'price' => 1.50]);

        $response = $this->actingAs($user)->delete('/meals/'.$meal->id);

        $response->assertRedirect(route('meals.index'));
        $response->assertSessionHas('success', 'Meal deleted successfully.');
        $this->assertDatabaseMissing('meals', ['id' => $meal->id]);
    }
}
