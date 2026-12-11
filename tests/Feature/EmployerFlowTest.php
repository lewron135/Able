<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\Application;
use App\Models\Company;
use App\Models\JobListing;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EmployerFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $employer;

    private Company $company;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->employer = User::where('email', 'hr@nusantaradigital.test')->firstOrFail();
        $this->company = $this->employer->company;
    }

    private function payload(array $override = []): array
    {
        return array_merge([
            'title' => 'Data Analyst',
            'description' => 'Menganalisis data.',
            'location' => 'Jakarta',
            'work_type' => 'hybrid',
            'employment_type' => 'full_time',
            'status' => 'open',
            'accommodations' => [Accommodation::first()->id],
        ], $override);
    }

    public function test_only_employers_can_access(): void
    {
        $seeker = User::where('email', 'dimas@setara.test')->firstOrFail();

        $this->actingAs($seeker)->get(route('employer.jobs.index'))->assertForbidden();
    }

    public function test_employer_can_create_update_and_delete_job(): void
    {
        $this->actingAs($this->employer)->get(route('employer.jobs.create'))->assertOk();

        $this->post(route('employer.jobs.store'), $this->payload())
            ->assertRedirect(route('employer.jobs.index'));

        $job = JobListing::where('title', 'Data Analyst')->firstOrFail();
        $this->assertSame($this->company->id, $job->company_id);
        $this->assertCount(1, $job->accommodations);

        $this->get(route('employer.jobs.edit', $job))->assertOk()->assertSee('Data Analyst');

        $this->put(route('employer.jobs.update', $job), $this->payload(['title' => 'Senior Data Analyst', 'status' => 'closed']))
            ->assertRedirect(route('employer.jobs.index'));
        $this->assertSame('closed', $job->fresh()->status);

        $this->get(route('employer.jobs.index'))->assertOk()->assertSee('Senior Data Analyst');

        $this->delete(route('employer.jobs.destroy', $job))->assertRedirect(route('employer.jobs.index'));
        $this->assertModelMissing($job);
    }

    public function test_validation_requires_accommodation_and_valid_salary_range(): void
    {
        $this->actingAs($this->employer)
            ->post(route('employer.jobs.store'), $this->payload(['accommodations' => [], 'salary_min' => 9000000, 'salary_max' => 5000000]))
            ->assertSessionHasErrors(['accommodations', 'salary_max']);
    }

    public function test_cannot_touch_another_companys_job(): void
    {
        $other = JobListing::where('company_id', '!=', $this->company->id)->firstOrFail();

        $this->actingAs($this->employer);
        $this->get(route('employer.jobs.edit', $other))->assertForbidden();
        $this->put(route('employer.jobs.update', $other), $this->payload())->assertForbidden();
        $this->delete(route('employer.jobs.destroy', $other))->assertForbidden();
        $this->get(route('employer.applicants', $other))->assertForbidden();
    }

    public function test_employer_sees_applicants_downloads_cv_and_changes_status(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('cvs/rani.pdf', 'isi cv');

        $seeker = User::where('email', 'dimas@setara.test')->firstOrFail();
        $job = $this->company->jobListings()->firstOrFail();
        $application = Application::updateOrCreate(
            ['job_listing_id' => $job->id, 'user_id' => $seeker->id],
            ['cv_path' => 'cvs/rani.pdf', 'cv_original_name' => 'CV Rani.pdf', 'status' => 'applied']
        );

        $this->actingAs($this->employer)
            ->get(route('employer.applicants', $job))
            ->assertOk()
            ->assertSee($seeker->name);

        $this->get(route('applications.cv', $application))->assertOk()->assertDownload('CV Rani.pdf');

        $this->patch(route('employer.applications.status', $application), ['status' => 'interview'])
            ->assertRedirect();
        $this->assertSame('interview', $application->fresh()->status);

        $this->patch(route('employer.applications.status', $application), ['status' => 'bogus'])
            ->assertSessionHasErrors('status');
    }

    public function test_cannot_change_status_or_download_cv_of_other_company(): void
    {
        $seeker = User::where('email', 'dimas@setara.test')->firstOrFail();
        $otherJob = JobListing::where('company_id', '!=', $this->company->id)->firstOrFail();
        $application = Application::updateOrCreate(
            ['job_listing_id' => $otherJob->id, 'user_id' => $seeker->id],
            ['cv_path' => 'cvs/x.pdf', 'cv_original_name' => 'x.pdf']
        );

        $this->actingAs($this->employer)
            ->patch(route('employer.applications.status', $application), ['status' => 'accepted'])
            ->assertForbidden();
        $this->get(route('applications.cv', $application))->assertForbidden();
    }
}
