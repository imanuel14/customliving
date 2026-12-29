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

        $this->get('/admin/users')
            ->assertOk()
            ->assertSee('Keluar dari dashboard');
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
            ->assertRedirect(route('filament.admin.auth.login'));

        $this->assertGuest();

        $this->withHeaders(['Sec-Fetch-Dest' => 'document'])
            ->get(route('filament.admin.auth.login'))
            ->assertOk()
            ->assertSee('Berhasil keluar dari dashboard');
    }
}
