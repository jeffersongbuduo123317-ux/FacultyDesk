<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_the_login_page_but_not_the_dashboard(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Welcome back')
            ->assertSee('Sign in')
            ->assertDontSee('Create an account');

        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_user_can_sign_in_and_is_redirected_to_the_original_destination(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('secure-test-password'),
        ]);

        // Finance can view instructor records.
        $user->forceFill([
            'role' => 'finance',
        ])->save();

        $this->get(route('instructors.index'))
            ->assertRedirect(route('login'));

        $this->post(route('login.store'), [
            'email' => strtoupper($user->email),
            'password' => 'secure-test-password',
            'remember' => '1',
        ])->assertRedirect(route('instructors.index'));

        $this->assertAuthenticatedAs($user);

        $this->get(route('instructors.index'))->assertOk();
    }

    public function test_invalid_credentials_do_not_authenticate(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('secure-test-password'),
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'incorrect-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('secure-test-password'),
        ]);

        $key = mb_strtolower($user->email).'|127.0.0.1';

        foreach (range(1, 5) as $attempt) {
            $this->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'incorrect-password',
            ])->assertSessionHasErrors('email');
        }

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'secure-test-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        RateLimiter::clear($key);
    }

    public function test_authenticated_user_can_sign_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('success', 'You have been signed out.');

        $this->assertGuest();
    }

    public function test_public_registration_is_disabled(): void
    {
        $this->get('/register')->assertNotFound();

        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'secure-password-123',
            'password_confirmation' => 'secure-password-123',
        ])->assertNotFound();

        $this->assertDatabaseCount('users', 0);
    }
}
