<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class DeploymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    private function admin(): User
    {
        return User::where('email', 'admin@setara.test')->firstOrFail();
    }

    public function test_first_start_fills_an_empty_database_with_the_configured_password(): void
    {
        config(['app.demo_password' => 'rahasia-panjang-123']);

        $this->artisan('able:siapkan')->assertSuccessful();

        $this->assertTrue(Hash::check('rahasia-panjang-123', $this->admin()->password));
        $this->assertFalse(Hash::check('password', $this->admin()->password));
    }

    public function test_later_starts_leave_existing_data_alone(): void
    {
        $this->artisan('able:siapkan')->assertSuccessful();
        $this->admin()->update(['password' => 'sudah-diganti-sendiri']);

        $this->artisan('able:siapkan')->assertSuccessful();

        $this->assertTrue(Hash::check('sudah-diganti-sendiri', $this->admin()->password));
    }

    public function test_production_refuses_to_create_accounts_with_the_default_password(): void
    {
        $this->app['env'] = 'production';
        config(['app.demo_password' => null]);

        try {
            $this->artisan('able:siapkan')->run();
            $this->fail('Seharusnya gagal karena DEMO_PASSWORD kosong.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('DEMO_PASSWORD', $e->getMessage());
        }

        $this->assertSame(0, User::count());
    }

    public function test_links_use_https_behind_the_hosting_proxy(): void
    {
        $this->get('/', ['X-Forwarded-Proto' => 'https', 'X-Forwarded-Host' => 'able.up.railway.app'])
            ->assertOk()
            ->assertSee('https://able.up.railway.app/css/app.css', false);
    }
}
