<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $oldToken = session()->token();

        $response = $this->post('/logout');

        $response->assertRedirect(route('login'));

        $response->assertSessionHas(
            'status',
            'You have been signed out successfully.'
        );

        $this->assertGuest();

        $this->assertNotSame($oldToken, session()->token());
    }

    public function test_a_logged_out_user_cannot_access_the_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $this->post('/logout');

        $response = $this->get('/dashboard');

        $response->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
