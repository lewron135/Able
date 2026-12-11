<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\JobListing;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CompanyVerificationVisibilityTest extends TestCase
{
    use RefreshDatabase;

    /** Lowongan milik Lumbung Commerce, perusahaan yang belum diverifikasi di data demo. */
    private JobListing $hidden;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->hidden = JobListing::where('title', 'Customer Support (Chat)')->firstOrFail();
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    public function test_unverified_company_jobs_are_not_listed(): void
    {
        $this->get(route('jobs.index'))
            ->assertOk()
            ->assertSee('UI/UX Designer')
            ->assertDontSee('Customer Support (Chat)');
    }

    public function test_jobs_appear_once_the_company_is_verified(): void
    {
        $this->hidden->company->approve();

        $this->get(route('jobs.index'))->assertSee('Customer Support (Chat)');
        $this->get(route('jobs.show', $this->hidden))->assertOk();
    }

    public function test_detail_page_is_not_found_for_guests_and_other_seekers(): void
    {
        $this->get(route('jobs.show', $this->hidden))->assertNotFound();

        $this->actingAs($this->user('dimas@setara.test'))
            ->get(route('jobs.show', $this->hidden))
            ->assertNotFound();
    }

    public function test_owner_admin_and_existing_applicant_can_still_open_the_detail_page(): void
    {
        $this->actingAs($this->user('hr@lumbung.test'))
            ->get(route('jobs.show', $this->hidden))
            ->assertOk()
            ->assertSee('belum tampil untuk publik');

        $this->actingAs($this->user('admin@setara.test'))
            ->get(route('jobs.show', $this->hidden))
            ->assertOk();

        $seeker = $this->user('dimas@setara.test');
        Application::create([
            'job_listing_id' => $this->hidden->id,
            'user_id' => $seeker->id,
            'cv_path' => 'cvs/x.pdf',
            'cv_original_name' => 'x.pdf',
        ]);

        $this->actingAs($seeker)->get(route('jobs.show', $this->hidden))->assertOk();
    }

    public function test_seeker_cannot_apply_to_an_unverified_company(): void
    {
        Storage::fake('local');
        $seeker = $this->user('dimas@setara.test');

        $this->actingAs($seeker)
            ->post(route('applications.store', $this->hidden), [
                'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
                'interview_preference' => 'text_chat',
            ])
            ->assertNotFound();

        $this->assertDatabaseMissing('applications', [
            'job_listing_id' => $this->hidden->id,
            'user_id' => $seeker->id,
        ]);
    }
}
