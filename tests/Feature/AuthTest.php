<?php

namespace Tests\Feature;

use App\Models\{Pelanggan, Pesanan, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_registrasi_membuat_pelanggan_dan_mengabaikan_role(): void
    {
        $this->post('/register', ['name' => 'Budi', 'email' => 'budi@test.id', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123', 'role' => 'admin'])
            ->assertRedirect('/dashboard');

        $user = User::where('email', 'budi@test.id')->firstOrFail();
        $this->assertSame('pelanggan', $user->role);
        $this->assertNotSame('rahasia123', $user->password);
        $this->assertNotNull($user->pelanggan);
    }

    public function test_password_salah_ditolak(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_pelanggan_tidak_bisa_membuka_halaman_admin(): void
    {
        $this->actingAs(Pelanggan::factory()->create()->user)->get('/admin/dashboard')->assertForbidden();
    }

    public function test_pelanggan_tidak_bisa_melihat_pesanan_orang_lain(): void
    {
        $pesanan = Pesanan::factory()->create();

        $this->actingAs(Pelanggan::factory()->create()->user)->get("/pesanan/{$pesanan->id}")->assertForbidden();
        $this->actingAs($pesanan->pelanggan->user)->get("/pesanan/{$pesanan->id}")->assertOk();
    }
}
