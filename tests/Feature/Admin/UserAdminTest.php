<?php

namespace Tests\Feature\Admin;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class UserAdminTest extends TestCase
{
    use RefreshDatabase;

    private function masuk(): User
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        return $admin;
    }

    public function test_halaman_akun_admin_bisa_dibuka(): void
    {
        $this->masuk();

        $this->get('/admin/users')->assertOk();
        $this->get('/admin/users/create')->assertOk();
    }

    public function test_admin_baru_bisa_dibuat_dengan_kata_sandi_ter_hash(): void
    {
        $this->masuk();

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name'                  => 'Admin Dua',
                'email'                 => 'dua@contoh.id',
                'password'              => 'RahasiaKuat123',
                'password_confirmation' => 'RahasiaKuat123',
                'peran'                 => 'admin',
                'aktif'                 => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $baru = User::where('email', 'dua@contoh.id')->first();

        $this->assertNotNull($baru);
        $this->assertNotSame('RahasiaKuat123', $baru->password);
        $this->assertTrue(Hash::check('RahasiaKuat123', $baru->password));
        $this->assertTrue($baru->adalahAdminAktif());
    }

    public function test_kata_sandi_lemah_ditolak(): void
    {
        $this->masuk();

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name'                  => 'Admin Lemah',
                'email'                 => 'lemah@contoh.id',
                'password'              => 'pendek1',
                'password_confirmation' => 'pendek1',
            ])
            ->call('create')
            ->assertHasFormErrors(['password']);

        $this->assertDatabaseMissing('users', ['email' => 'lemah@contoh.id']);
    }

    public function test_konfirmasi_kata_sandi_harus_cocok(): void
    {
        $this->masuk();

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name'                  => 'Admin Beda',
                'email'                 => 'beda@contoh.id',
                'password'              => 'RahasiaKuat123',
                'password_confirmation' => 'RahasiaLain456',
            ])
            ->call('create')
            ->assertHasFormErrors(['password' => 'confirmed']);
    }

    public function test_email_harus_unik(): void
    {
        $admin = $this->masuk();

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name'                  => 'Duplikat',
                'email'                 => $admin->email,
                'password'              => 'RahasiaKuat123',
                'password_confirmation' => 'RahasiaKuat123',
            ])
            ->call('create')
            ->assertHasFormErrors(['email' => 'unique']);
    }

    public function test_admin_aktif_terakhir_tidak_bisa_dinonaktifkan(): void
    {
        $admin = User::factory()->create();

        $this->expectException(\RuntimeException::class);

        $admin->update(['aktif' => false]);
    }

    public function test_admin_aktif_terakhir_tidak_bisa_dihapus(): void
    {
        $admin = User::factory()->create();

        $this->expectException(\RuntimeException::class);

        $admin->delete();
    }

    public function test_admin_boleh_dinonaktifkan_lalu_dihapus_jika_ada_admin_lain(): void
    {
        $a = User::factory()->create();
        User::factory()->create();

        $a->update(['aktif' => false]);
        $this->assertFalse($a->fresh()->adalahAdminAktif());

        $a->delete();
        $this->assertModelMissing($a);
    }

    public function test_penanda_admin_terakhir(): void
    {
        $a = User::factory()->create();
        $this->assertTrue($a->adalahAdminTerakhir());

        $b = User::factory()->create();
        $this->assertFalse($a->adalahAdminTerakhir());
        $this->assertFalse($b->adalahAdminTerakhir());
    }
}