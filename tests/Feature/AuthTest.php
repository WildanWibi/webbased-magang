<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_and_protected_routes_redirect_guests_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/departments')->assertRedirect('/login');
        $this->get('/employees')->assertRedirect('/login');
        $this->get('/projects')->assertRedirect('/login');
    }

    public function test_user_cannot_login_with_invalid_password(): void
    {
        User::factory()->create([
            'email' => 'admin@indoprima.co.id',
            'password' => bcrypt('password123'),
        ]);

        $this->post('/login', [
            'email' => 'admin@indoprima.co.id',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_user_can_login_access_root_redirect_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@indoprima.co.id',
            'password' => bcrypt('password123'),
        ]);

        $this->post('/login', [
            'email' => 'admin@indoprima.co.id',
            'password' => 'password123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
        $this->get('/')->assertRedirect('/dashboard');

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }
}
