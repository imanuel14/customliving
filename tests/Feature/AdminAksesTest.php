<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminAksesTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/admin')->assertRedirect();
    }

    public function test_admin_aktif_bisa_masuk_panel(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin')
            ->assertOk();
    }

    public function test_admin_nonaktif_ditolak(): void
    {
        $this->actingAs(User::factory()->nonaktif()->create())
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_peran_tidak_dikenal_ditolak_tanpa_error(): void
    {
        $user = User::factory()->create();
        DB::table('users')->where('id', $user->id)->update(['peran' => 'editor']);

        $this->actingAs(User::find($user->id))
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_akun_yang_baru_dinonaktifkan_langsung_ditolak(): void
    {
        $admin = User::factory()->create();
        User::factory()->create(); // admin lain, supaya penonaktifan diizinkan

        $this->actingAs($admin)->get('/admin')->assertOk();

        $admin->update(['aktif' => false]);

        $this->actingAs($admin->fresh())->get('/admin')->assertForbidden();
    }
}