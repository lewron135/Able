<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\JobListing;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployerDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $employer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->employer = $this->user('hr@nusantaradigital.test');
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    private function applicationFor(string $title, string $status): void
    {
        Application::updateOrCreate(
            ['job_listing_id' => JobListing::where('title', $title)->firstOrFail()->id, 'user_id' => $this->user('dimas@setara.test')->id],
            ['cv_path' => 'cvs/x.pdf', 'cv_original_name' => 'x.pdf', 'status' => $status]
        );
    }

    public function test_dashboard_counts_only_this_companys_jobs_and_applicants(): void
    {
        Application::query()->delete();
        $this->applicationFor('UI/UX Designer', 'interview');
        $this->applicationFor('Data Entry Specialist', 'applied'); // milik Bank Arunika

        $response = $this->actingAs($this->employer)->get(route('employer.dashboard'))->assertOk();

        $response->assertViewHas('openJobs', 1)
            ->assertViewHas('closedJobs', 0)
            ->assertViewHas('totalApplications', 1)
            ->assertSee('UI/UX Designer')
            ->assertDontSee('Data Entry Specialist')
            ->assertSee('Terverifikasi');

        $this->assertSame(1, $response->viewData('countsByStatus')['interview']);
    }

    public function test_unverified_company_is_told_its_jobs_are_hidden(): void
    {
        $this->actingAs($this->user('hr@lumbung.test'))
            ->get(route('employer.dashboard'))
            ->assertOk()
            ->assertSee('belum tampil untuk publik');
    }

    public function test_rejection_reason_is_shown(): void
    {
        $this->employer->company->reject('Dokumen legalitas tidak terbaca.');

        $this->actingAs($this->employer)
            ->get(route('employer.dashboard'))
            ->assertSee('Dokumen legalitas tidak terbaca.');
    }

    public function test_only_employers_can_open_the_dashboard(): void
    {
        $this->actingAs($this->user('dimas@setara.test'))->get(route('employer.dashboard'))->assertForbidden();
    }

    public function test_employer_lands_on_dashboard_after_login(): void
    {
        $this->post(route('login'), ['email' => 'hr@nusantaradigital.test', 'password' => 'password'])
            ->assertRedirect(route('employer.dashboard'));
    }
}
