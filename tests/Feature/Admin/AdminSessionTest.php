<?php

namespace Tests\Feature\Admin;

use App\Filament\Auth\AdminLogoutResponse;
use App\Models\User;
use Filament\Auth\Http\Responses\Contracts\LogoutResponse as LogoutResponseContract;
use Filament\Auth\Pages\Login;
use Filament\Notifications\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sidebar_shows_logout_button(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->get('/admin/users')
            ->assertOk()
            ->assertSee('Keluar dari dashboard');

        $this->assertSame(
            1,
            substr_count($response->getContent(), 'action="'.route('filament.admin.auth.logout').'"'),
        );
    }

    public function test_dashboard_does_not_render_a_second_logout_button(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->get('/admin')
            ->assertOk()
            ->assertSee('Keluar dari dashboard')
            ->assertDontSee('fi-account-widget-logout-form');

        $this->assertSame(
            1,
            substr_count($response->getContent(), 'action="'.route('filament.admin.auth.logout').'"'),
        );
    }

    public function test_successful_admin_login_shows_notification(): void
    {
        $admin = User::factory()->create();

        Livewire::test(Login::class)
            ->fillForm([
                'email' => $admin->email,
                'password' => 'password',
            ])
            ->call('authenticate')
            ->assertHasNoFormErrors();

        $this->assertAuthenticatedAs($admin);
        Notification::assertNotified('Berhasil masuk ke dashboard');
    }

    public function test_admin_logout_shows_notification(): void
    {
        $this->actingAs(User::factory()->create());

        $this->assertInstanceOf(AdminLogoutResponse::class, app(LogoutResponseContract::class));

        $this->post(route('filament.admin.auth.logout'))
            ->assertRedirect(route('home'))
            ->assertSessionHas('admin_logout_success', 'Berhasil keluar dari dashboard.');

        $this->assertGuest();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Berhasil keluar dari dashboard.')
            ->assertSee('data-toast', false);
    }
}
