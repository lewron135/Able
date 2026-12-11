<?php

namespace Tests\Feature;

use App\Models\JobListing;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobFormPreviewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::where('email', 'hr@nusantaradigital.test')->firstOrFail());
    }

    public function test_edit_form_previews_the_card_with_current_values(): void
    {
        $job = JobListing::where('title', 'UI/UX Designer')->firstOrFail();

        $this->get(route('employer.jobs.edit', $job))
            ->assertOk()
            ->assertSee('data-job-preview', false)
            ->assertSeeInOrder(['Pratinjau kartu', 'PT Nusantara Digital', 'UI/UX Designer', $job->salaryLabel(), $job->location])
            ->assertSee('job-card--'.$job->pastel(), false)
            ->assertSee('js/job-preview.js', false);
    }

    public function test_create_form_previews_an_empty_card_with_placeholders(): void
    {
        $this->get(route('employer.jobs.create'))
            ->assertOk()
            ->assertSee('Judul lowongan')
            ->assertSee('Gaji dirahasiakan');
    }
}
