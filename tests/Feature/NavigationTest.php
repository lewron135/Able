<?php

namespace Tests\Feature;

use App\Models\JobListing;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    private function assertAvatarLinksTo(string $url, string $html): void
    {
        $this->assertMatchesRegularExpression('~<a class="avatar" href="'.preg_quote($url, '~').'"~', $html);
    }

    public function test_avatar_opens_the_profile_of_each_role(): void
    {
        $html = $this->actingAs($this->user('dimas@setara.test'))->get(route('jobs.index'))->getContent();
        $this->assertAvatarLinksTo(route('seeker.profile.show'), $html);

        $html = $this->actingAs($this->user('hr@nusantaradigital.test'))->get(route('employer.dashboard'))->getContent();
        $this->assertAvatarLinksTo(route('employer.profile.edit'), $html);

        // Admin belum punya halaman profil.
        $this->actingAs($this->user('admin@setara.test'))->get(route('admin.dashboard'))
            ->assertDontSee('<a class="avatar"', false);
    }

    public function test_employer_has_no_job_search_and_lands_on_dashboard(): void
    {
        $this->actingAs($this->user('hr@nusantaradigital.test'));

        $this->get(route('jobs.index'))->assertRedirect(route('employer.dashboard'));

        $this->get(route('employer.dashboard'))->assertOk()->assertDontSee('Cari kerja');
    }

    public function test_employer_previewing_a_job_goes_back_to_their_own_list(): void
    {
        $job = JobListing::where('title', 'UI/UX Designer')->firstOrFail();

        $this->actingAs($this->user('hr@nusantaradigital.test'))
            ->get(route('jobs.show', $job))
            ->assertOk()
            ->assertSee('Kembali ke lowongan saya');
    }

    public function test_guests_and_seekers_still_see_job_search(): void
    {
        $this->get(route('jobs.index'))->assertOk()->assertSee('Cari kerja');
        $this->actingAs($this->user('dimas@setara.test'))->get(route('jobs.index'))->assertOk()->assertSee('Cari kerja');
    }
}
