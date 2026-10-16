<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRoutingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_login_redirects_to_the_protected_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'admin_gudang',
        ]);

        $response = $this->post(route('login.process'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_dashboard_renders_the_authenticated_users_name(): void
    {
        $user = User::factory()->create([
            'role' => 'super_admin',
        ]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee($user->name)
            ->assertSee('Profil Saya')
            ->assertDontSee('href="'.route('login').'"');
    }

    public function test_guest_can_open_a_public_page_without_rendering_authenticated_user_data(): void
    {
        $this->get('/profile')
            ->assertOk()
            ->assertSee('Masuk');
    }

    public function test_admin_role_can_open_its_module_but_not_another_module(): void
    {
        $user = User::factory()->create([
            'role' => 'admin_praben',
        ]);

        $this->actingAs($user)
            ->get(route('destana.index'))
            ->assertOk();

        $this->get(route('items.index'))
            ->assertForbidden();
    }

    public function test_prabencana_admin_dashboard_displays_its_sidebar_menu(): void
    {
        $user = User::factory()->create([
            'role' => 'admin_praben',
        ]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertSee('aria-label="Buka atau tutup submenu Prabencana"', false)
            ->assertSee('href="'.route('prabencana.index').'"', false)
            ->assertSee('href="'.route('destana.index').'"', false)
            ->assertSee('href="'.route('kencana.index').'"', false)
            ->assertSee('href="'.route('pestana.index').'"', false)
            ->assertSee('href="'.route('spab.index').'"', false);
    }

    public function test_pusdalop_admin_can_open_its_module_but_not_prabencana(): void
    {
        $user = User::factory()->create([
            'role' => 'admin_pusdalop',
        ]);

        $this->actingAs($user)
            ->get(route('events.index'))
            ->assertOk();

        $this->get(route('destana.index'))
            ->assertForbidden();
    }
}
