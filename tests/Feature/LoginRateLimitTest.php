<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class LoginRateLimitTest extends TestCase
{
    use RefreshDatabase;

    private const EMAIL = 'test@example.com';

    private const PASSWORD = 'StrongPass123!';

    private const THROTTLE_KEY = 'test@example.com|127.0.0.1';

    public function test_five_failed_attempts_trigger_rate_limiting(): void
    {
        User::factory()->create([
            'email' => self::EMAIL,
            'password' => self::PASSWORD,
        ]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $response = $this->post('/login', [
                'email' => self::EMAIL,
                'password' => 'WrongPassword123!',
            ]);

            $response->assertSessionHasErrors('email');
        }

        $this->assertTrue(
            RateLimiter::tooManyAttempts(self::THROTTLE_KEY, 5)
        );
    }

    public function test_sixth_attempt_is_blocked(): void
    {
        User::factory()->create([
            'email' => self::EMAIL,
            'password' => self::PASSWORD,
        ]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', [
                'email' => self::EMAIL,
                'password' => 'WrongPassword123!',
            ]);
        }

        $response = $this->post('/login', [
            'email' => self::EMAIL,
            'password' => self::PASSWORD,
        ]);

        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_successful_login_clears_failed_attempts(): void
    {
        User::factory()->create([
            'email' => self::EMAIL,
            'password' => self::PASSWORD,
        ]);

        for ($attempt = 0; $attempt < 4; $attempt++) {
            $this->post('/login', [
                'email' => self::EMAIL,
                'password' => 'WrongPassword123!',
            ]);
        }

        $this->assertSame(
            4,
            RateLimiter::attempts(self::THROTTLE_KEY)
        );

        $response = $this->post('/login', [
            'email' => self::EMAIL,
            'password' => self::PASSWORD,
        ]);

        $response->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();

        $this->assertSame(
            0,
            RateLimiter::attempts(self::THROTTLE_KEY)
        );
    }
}
