<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleLandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_admin_lands_on_the_categories_page_after_login(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'password' => 'Password@123']);

        $response = $this->post('/login', ['email' => $user->email, 'password' => 'Password@123']);

        $response->assertRedirect(route('categories.index', absolute: false));
        $this->assertAuthenticatedAs($user);
    }

    public function test_an_owner_lands_on_the_dashboard_after_login(): void
    {
        $user = User::factory()->create(['role' => 'owner', 'password' => 'Password@123']);

        $response = $this->post('/login', ['email' => $user->email, 'password' => 'Password@123']);

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticatedAs($user);
    }

    public function test_a_student_lands_on_the_public_menu_after_login(): void
    {
        $user = User::factory()->create(['role' => 'student', 'password' => 'Password@123']);

        $response = $this->post('/login', ['email' => $user->email, 'password' => 'Password@123']);

        $response->assertRedirect(route('home', absolute: false));
        $this->assertAuthenticatedAs($user);
    }

    public function test_a_new_registration_gets_the_student_role(): void
    {
        $this->post('/register', [
            'name' => 'New Student',
            'email' => 'role.student@example.com',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ]);

        $this->assertSame('student', User::where('email', 'role.student@example.com')->value('role'));
    }

    public function test_the_dashboard_shows_the_signed_in_role(): void
    {
        $user = User::factory()->create(['role' => 'owner']);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee($user->name)
            ->assertSee('(owner)');
    }
}
