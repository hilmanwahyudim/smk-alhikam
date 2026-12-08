<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', [
                'email' => 'nobody@example.com',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $this->post('/admin/login', [
            'email' => 'nobody@example.com',
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }

    public function test_admin_routes_require_authentication_and_login_works(): void
    {
        $this->seed();
        $this->get('/admin')->assertRedirect('/admin/login');

        $user = User::where('email', 'admin@smk-alhikam.me')->firstOrFail();

        $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/admin');

        $this->get('/admin')->assertOk()->assertSee('Glassmorphism');

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_admin_can_change_password_and_security_headers_are_present(): void
    {
        $this->seed();
        $user = User::where('email', 'admin@smk-alhikam.me')->firstOrFail();

        $this->get('/admin/login')
            ->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        $this->get('/admin/password')->assertRedirect('/admin/login');

        $this->actingAs($user)
            ->put('/admin/password', [
                'current_password' => 'wrong-current',
                'password' => 'NewSecret123',
                'password_confirmation' => 'NewSecret123',
            ])
            ->assertSessionHasErrors('current_password');

        $this->actingAs($user)
            ->put('/admin/password', [
                'current_password' => 'password',
                'password' => 'NewSecret123',
                'password_confirmation' => 'NewSecret123',
            ])
            ->assertSessionHasNoErrors();

        $this->post('/admin/logout')->assertRedirect('/admin/login');

        $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'NewSecret123',
        ])->assertRedirect('/admin');
    }
}
