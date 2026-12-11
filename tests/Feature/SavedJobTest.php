<?php

namespace Tests\Feature;

use App\Models\JobListing;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SavedJobTest extends TestCase
{
    use RefreshDatabase;

    private User $seeker;

    private JobListing $job;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->seeker = User::where('email', 'dimas@setara.test')->firstOrFail();
        $this->job = JobListing::where('title', 'UI/UX Designer')->firstOrFail();
    }

    public function test_seeker_saves_a_job_once_and_removes_it(): void
    {
        $this->actingAs($this->seeker)->from(route('jobs.index'));

        $this->post(route('seeker.saved.store', $this->job))->assertRedirect(route('jobs.index'));
        $this->post(route('seeker.saved.store', $this->job));
        $this->assertDatabaseCount('saved_jobs', 1);

        $this->delete(route('seeker.saved.destroy', $this->job))->assertRedirect(route('jobs.index'));
        $this->assertDatabaseCount('saved_jobs', 0);
    }

    public function test_saved_page_lists_only_my_saved_jobs(): void
    {
        $this->seeker->savedJobs()->attach($this->job);

        $this->actingAs($this->seeker)->get(route('seeker.saved.index'))
            ->assertOk()
            ->assertSee('UI/UX Designer')
            ->assertDontSee('Frontend Developer');

        $other = User::factory()->create(['role' => User::ROLE_SEEKER]);
        $this->actingAs($other)->get(route('seeker.saved.index'))
            ->assertSee('Belum ada lowongan tersimpan')
            ->assertDontSee('PT Nusantara Digital');
    }

    public function test_closed_jobs_stay_listed_with_a_label_but_hidden_companies_do_not(): void
    {
        $unverified = JobListing::where('title', 'Customer Support (Chat)')->firstOrFail();
        $this->seeker->savedJobs()->attach([$this->job->id, $unverified->id]);
        $this->job->update(['status' => 'closed']);

        $this->actingAs($this->seeker)->get(route('seeker.saved.index'))
            ->assertSee('UI/UX Designer')
            ->assertSee('Ditutup')
            ->assertDontSee('Customer Support (Chat)');
    }

    public function test_a_job_that_is_not_public_cannot_be_saved(): void
    {
        $unverified = JobListing::where('title', 'Customer Support (Chat)')->firstOrFail();

        $this->actingAs($this->seeker)->post(route('seeker.saved.store', $unverified))->assertNotFound();
        $this->assertDatabaseCount('saved_jobs', 0);
    }

    public function test_buttons_reflect_the_saved_state(): void
    {
        $this->actingAs($this->seeker);

        $this->get(route('jobs.index'))->assertSee('Simpan lowongan UI/UX Designer');
        $this->get(route('jobs.show', $this->job))->assertSee(route('seeker.saved.store', $this->job), false);

        $this->seeker->savedJobs()->attach($this->job);
        $this->seeker->unsetRelation('savedJobs');

        $this->get(route('jobs.index'))->assertSee('Hapus UI/UX Designer dari tersimpan');
        $this->get(route('jobs.show', $this->job))->assertSee('Tersimpan ✓');
    }

    public function test_guest_is_sent_to_login_and_other_roles_get_no_button(): void
    {
        $this->from(route('jobs.index'))
            ->post(route('seeker.saved.store', $this->job))
            ->assertRedirect(route('login'));

        $employer = User::where('email', 'hr@nusantaradigital.test')->firstOrFail();
        $this->actingAs($employer);
        $this->post(route('seeker.saved.store', $this->job))->assertForbidden();
        $this->get(route('jobs.index'))->assertDontSee('Simpan lowongan');
    }
}
