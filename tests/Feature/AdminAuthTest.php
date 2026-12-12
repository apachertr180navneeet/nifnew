<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_view_dashboard_and_logout(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@nifghatkopar.com',
            'password' => 'Admin@123',
            'is_admin' => true,
        ]);

        $this->get(route('admin.login'))->assertOk();

        $this->post(route('admin.login.submit'), [
            'email' => 'admin@nifghatkopar.com',
            'password' => 'Admin@123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Welcome back');

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_non_admin_user_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create([
            'email' => 'student@example.com',
            'password' => 'Secret@123',
            'is_admin' => false,
        ]);

        $this->post(route('admin.login.submit'), [
            'email' => 'student@example.com',
            'password' => 'Secret@123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }
}
