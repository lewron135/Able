<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\Application;
use App\Models\Company;
use App\Models\JobListing;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SeekerJobFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_index_displays_seeded_jobs_and_filters(): void
    {
        $this->seed(DatabaseSeeder::class);
        // Di data demo Lumbung belum terverifikasi; verifikasi supaya lowongannya ikut diuji.
        Company::where('name', 'Lumbung Commerce')->firstOrFail()->approve();

        $this->get(route('jobs.index'))
            ->assertOk()
            ->assertSee('Rekomendasi lowongan')
            ->assertSee('UI/UX Designer')
            ->assertSee('PT Nusantara Digital')
            ->assertSee('Customer Support (Chat)');

        // Filter kata kunci
        $this->get(route('jobs.index', ['q' => 'Ilustrator']))
            ->assertOk()
            ->assertSee('Ilustrator Konten')
            ->assertDontSee('UI/UX Designer');

        // Filter akomodasi
        $remoteAcc = Accommodation::where('slug', 'kerja-remote')->firstOrFail();
        $this->get(route('jobs.index', ['accommodations' => [$remoteAcc->id]]))
            ->assertOk()
            ->assertSee('Customer Support (Chat)')
            ->assertDontSee('UI/UX Designer');
    }

    public function test_job_show_displays_details_and_accommodations(): void
    {
        $this->seed(DatabaseSeeder::class);

        $job = JobListing::where('title', 'UI/UX Designer')->firstOrFail();

        $this->get(route('jobs.show', $job))
            ->assertOk()
            ->assertSee('UI/UX Designer')
            ->assertSee('Akomodasi yang disediakan')
            ->assertSee('Proses rekrutmen')
            ->assertSee('Lamar mudah');
    }

    public function test_cv_download_button_keeps_the_filename_outside_its_label(): void
    {
        $this->seed(DatabaseSeeder::class);
        $application = Application::firstOrFail();

        $html = $this->actingAs($application->user)
            ->get(route('jobs.show', $application->jobListing))
            ->assertOk()
            ->assertSee($application->cv_original_name)
            ->getContent();

        preg_match('~<a [^>]*href="'.preg_quote(route('applications.cv', $application), '~').'"[^>]*>(.*?)</a>~s', $html, $link);

        $this->assertSame('Unduh CV yang dikirim', trim($link[1]));
    }

    public function test_seeker_can_apply_withdraw_and_download_cv(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $seeker = User::where('email', 'dimas@setara.test')->firstOrFail();
        $job = JobListing::where('title', 'Data Entry Specialist')->firstOrFail();

        $cvFile = UploadedFile::fake()->create('cv-dimas.pdf', 200, 'application/pdf');

        $this->actingAs($seeker)
            ->post(route('applications.store', $job), [
                'cv' => $cvFile,
                'interview_preference' => 'video_jbi',
                'accommodation_note' => 'Butuh JBI saat wawancara.',
                'share_accommodation' => '1',
            ])
            ->assertRedirect(route('seeker.dashboard'));

        $application = Application::where('user_id', $seeker->id)
            ->where('job_listing_id', $job->id)
            ->firstOrFail();

        Storage::disk('local')->assertExists($application->cv_path);

        // Pelamar pemilik bisa unduh CV
        $this->actingAs($seeker)
            ->get(route('applications.cv', $application))
            ->assertOk();

        // Perusahaan pemilik lowongan bisa unduh CV
        $employer = $job->company->user;
        $this->actingAs($employer)
            ->get(route('applications.cv', $application))
            ->assertOk();

        // Perusahaan lain ditolak (403)
        $otherEmployer = User::where('email', 'hr@nusantaradigital.test')->firstOrFail();
        $this->actingAs($otherEmployer)
            ->get(route('applications.cv', $application))
            ->assertForbidden();

        // Dashboard pelamar menampilkan lamaran
        $this->actingAs($seeker)
            ->get(route('seeker.dashboard'))
            ->assertOk()
            ->assertSee('Lamaran saya')
            ->assertSee('Data Entry Specialist');

        // Tarik lamaran ketika status masih applied
        $this->actingAs($seeker)
            ->delete(route('applications.destroy', $application))
            ->assertRedirect();

        $this->assertDatabaseMissing('applications', ['id' => $application->id]);
    }
}
