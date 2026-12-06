<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_masuk_dan_daftar_bisa_dibuka(): void
    {
        $this->get('/masuk')
            ->assertOk()
            ->assertSee('Selamat datang kembali')
            ->assertSee('autocomplete="username"', false)
            ->assertSee('data-toggle-password="password"', false);

        $this->get('/daftar')
            ->assertOk()
            ->assertSee('Buat akun')
            ->assertSee('Saya mendaftar sebagai');
    }

    public function test_pelamar_bisa_daftar_dan_otomatis_masuk(): void
    {
        $response = $this->post('/daftar', [
            'role' => 'seeker',
            'name' => 'Budi Santoso',
            'email' => 'budi@contoh.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $user = User::where('email', 'budi@contoh.test')->first();

        $this->assertNotNull($user);
        $this->assertTrue($user->isSeeker());
        $this->assertNotNull($user->seekerProfile);
        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('seeker.dashboard'));
    }

    public function test_perusahaan_bisa_daftar_dan_belum_terverifikasi(): void
    {
        $this->post('/daftar', [
            'role' => 'employer',
            'name' => 'Sinta HR',
            'company_name' => 'PT Maju Bersama',
            'email' => 'hr@maju.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect();

        $user = User::where('email', 'hr@maju.test')->first();

        $this->assertTrue($user->isEmployer());
        $this->assertSame('PT Maju Bersama', $user->company->name);
        $this->assertFalse($user->company->is_verified);
        $this->assertAuthenticatedAs($user);
    }

    public function test_perusahaan_wajib_isi_nama_perusahaan(): void
    {
        $this->post('/daftar', [
            'role' => 'employer',
            'name' => 'Sinta HR',
            'email' => 'hr@maju.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('company_name');

        $this->assertGuest();
    }

    public function test_tidak_bisa_daftar_sebagai_admin(): void
    {
        $this->post('/daftar', [
            'role' => 'admin',
            'name' => 'Penyusup',
            'email' => 'admin2@contoh.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['email' => 'admin2@contoh.test']);
    }

    public function test_email_yang_sudah_terdaftar_ditolak(): void
    {
        User::factory()->create(['email' => 'budi@contoh.test']);

        $this->post('/daftar', [
            'role' => 'seeker',
            'name' => 'Budi Lain',
            'email' => 'budi@contoh.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('email');
    }

    public function test_bisa_masuk_dengan_password_benar(): void
    {
        $user = User::factory()->create([
            'role' => 'seeker',
            'password' => 'rahasia123',
        ]);

        $this->post('/masuk', [
            'email' => $user->email,
            'password' => 'rahasia123',
        ])->assertRedirect(route('seeker.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_tidak_bisa_masuk_dengan_password_salah(): void
    {
        $user = User::factory()->create(['password' => 'rahasia123']);

        $this->post('/masuk', [
            'email' => $user->email,
            'password' => 'salah-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_bisa_keluar(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/keluar')
            ->assertRedirect(route('jobs.index'));

        $this->assertGuest();
    }

    public function test_pengguna_yang_sudah_masuk_tidak_bisa_buka_halaman_masuk(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/masuk')
            ->assertRedirect();
    }

    public function test_bot_yang_mengisi_honeypot_ditolak(): void
    {
        $this->post('/daftar', [
            'role' => 'seeker',
            'name' => 'Bot',
            'email' => 'bot@contoh.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'situs_web' => 'http://spam.test',
        ])->assertSessionHasErrors('situs_web');

        $this->assertDatabaseMissing('users', ['email' => 'bot@contoh.test']);
    }

    public function test_sesi_kedaluwarsa_419_kembali_ke_form_dengan_pesan(): void
    {
        \Illuminate\Support\Facades\Route::middleware('web')->post('/_test/419', fn () => abort(419));

        $this->from('/daftar')
            ->post('/_test/419', ['name' => 'Budi', 'password' => 'rahasia123'])
            ->assertRedirect('/daftar')
            ->assertSessionHas('warning')
            ->assertSessionHasInput('name', 'Budi')
            ->assertSessionMissing('_old_input.password');
    }
}
