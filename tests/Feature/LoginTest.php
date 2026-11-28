<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_login_with_correct_credentials(): void
    {
        User::factory()->create([
            'email' => 'test@example.com',
            'password' => 'StrongPass123!',
        ]);

        $response = $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'StrongPass123!',
        ]);

        $response->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }

    public function test_login_fails_with_an_incorrect_password(): void
    {
        User::factory()->create([
            'email' => 'test@example.com',
            'password' => 'StrongPass123!',
        ]);

        $response = $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'WrongPassword123!',
        ]);

        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_fails_with_an_unknown_email(): void
    {
        $response = $this->post('/login', [
            'email' => 'unknown@example.com',
            'password' => 'StrongPass123!',
        ]);

        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_remember_me_creates_a_persistent_login_cookie(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => 'StrongPass123!',
        ]);

        $response = $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'StrongPass123!',
            'remember' => '1',
        ]);

        $response->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->assertNotNull($user->fresh()->remember_token);

        $response->assertCookie(Auth::guard()->getRecallerName());
    }

    public function test_unauthenticated_users_cannot_access_the_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
