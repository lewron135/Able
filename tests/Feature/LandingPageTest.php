<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_front_page_explains_able_instead_of_listing_jobs(): void
    {
        $response = $this->get('/')
            ->assertOk()
            ->assertSeeText('Anything is possible with Able.')
            ->assertSee(route('jobs.index'), false)
            ->assertSee(route('register'), false)
            ->assertSee('img/landing/tim-kantor.jpg')
            ->assertSee('img/landing/barista.jpg')
            ->assertDontSee('Rekomendasi lowongan');

        foreach (Accommodation::all() as $accommodation) {
            $response->assertSee($accommodation->name);
        }
    }

    public function test_job_list_has_its_own_address(): void
    {
        $this->assertSame(url('/lowongan'), route('jobs.index'));
        $this->get('/lowongan')->assertOk()->assertSee('Rekomendasi lowongan');
    }

    public function test_every_role_can_open_the_front_page_and_gets_its_own_button(): void
    {
        $cases = [
            'dimas@setara.test' => route('jobs.index'),
            'hr@nusantaradigital.test' => route('employer.dashboard'),
            'admin@setara.test' => route('admin.dashboard'),
        ];

        foreach ($cases as $email => $url) {
            $this->actingAs(User::where('email', $email)->firstOrFail())
                ->get('/')
                ->assertOk()
                ->assertSee('data-cta="utama" href="'.$url.'"', false)
                ->assertDontSee('Daftar gratis');
        }
    }

    public function test_images_used_on_the_page_exist(): void
    {
        preg_match_all('~<img[^>]+src="[^"]*/(img/landing/[^"]+)"~', $this->get('/')->getContent(), $found);

        $this->assertNotEmpty($found[1]);
        foreach ($found[1] as $path) {
            $this->assertFileExists(public_path($path));
        }
    }
}
