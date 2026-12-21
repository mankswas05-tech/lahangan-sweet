<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_must_accept_terms_and_can_toggle_password_visibility(): void
    {
        $admin = Admin::query()->create([
            'username' => 'Admin Login',
            'email' => 'admin-login@example.test',
            'password' => 'password',
        ]);

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('data-password-toggle', false)
            ->assertSee('name="agreement"', false)
            ->assertSee('Saya setuju menggunakan panel admin');

        $this->from(route('admin.login'))
            ->post(route('admin.login.process'), [
                'email' => $admin->email,
                'password' => 'password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('agreement');

        $this->post(route('admin.login.process'), [
            'email' => $admin->email,
            'password' => 'password',
            'agreement' => '1',
        ])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin, 'admin');
    }
}
