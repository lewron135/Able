<?php

namespace Tests\Feature;

use App\Models\JobListing;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PolishTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        app()->setLocale('id');
        $this->seed(DatabaseSeeder::class);
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    public function test_validation_messages_are_in_indonesian(): void
    {
        $this->actingAs($this->user('dimas@setara.test'))
            ->put(route('seeker.profile.update'), ['name' => str_repeat('a', 200)])
            ->assertSessionHasErrors([
                'name' => 'Kolom nama lengkap maksimal 100 karakter.',
                'disability_visibility' => 'Kolom privasi informasi disabilitas wajib diisi.',
            ]);
    }

    public function test_error_pages_are_indonesian_and_use_the_app_layout(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan')
            ->assertSee('id="konten"', false);

        $this->actingAs($this->user('dimas@setara.test'))
            ->get(route('admin.dashboard'))
            ->assertForbidden()
            ->assertSee('Akses ditolak')
            ->assertSee('Lamaran saya'); // menu tetap ada
    }

    public function test_login_is_blocked_after_five_wrong_passwords(): void
    {
        $wrong = ['email' => 'dimas@setara.test', 'password' => 'salah'];
        $right = ['email' => 'dimas@setara.test', 'password' => 'password'];

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login'), $wrong)->assertSessionHasErrors(['email' => 'Email atau password salah.']);
        }

        $this->post(route('login'), $right)->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertStringContainsString('Terlalu banyak percobaan', session('errors')->first('email'));

        // Akun lain tidak ikut terblokir.
        $this->post(route('login'), ['email' => 'admin@setara.test', 'password' => 'password']);
        $this->assertAuthenticated();
    }

    public function test_login_opens_again_after_a_minute(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login'), ['email' => 'dimas@setara.test', 'password' => 'salah']);
        }

        $this->travel(61)->seconds();
        $this->post(route('login'), ['email' => 'dimas@setara.test', 'password' => 'password']);

        $this->assertAuthenticated();
    }

    public function test_jobs_of_a_suspended_company_account_are_hidden_and_closed_to_applications(): void
    {
        Storage::fake('local');
        $job = JobListing::where('title', 'UI/UX Designer')->firstOrFail();
        $job->company->user->update(['suspended_at' => now()]);

        $this->get(route('jobs.index'))->assertOk()->assertDontSee('UI/UX Designer');
        $this->get(route('jobs.show', $job))->assertNotFound();

        $newSeeker = User::factory()->create(['role' => User::ROLE_SEEKER]);
        $this->actingAs($newSeeker)
            ->post(route('applications.store', $job), [
                'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
                'interview_preference' => 'text_chat',
            ])
            ->assertNotFound();

        // Pelamar lama masih bisa membuka detailnya, dengan keterangan.
        $this->actingAs($this->user('dimas@setara.test'))
            ->get(route('jobs.show', $job))
            ->assertOk()
            ->assertSee('sedang dinonaktifkan');
    }
}
