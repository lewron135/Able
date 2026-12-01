<?php

namespace Tests\Feature;

use Database\Seeders\AccommodationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_with_layout(): void
    {
        $this->seed(AccommodationSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('Lewati ke konten utama')
            ->assertSee('id="konten"', false)
            ->assertSee('Ramp kursi roda');
    }

    public function test_ui_kit_page_renders(): void
    {
        $this->get('/ui-kit')->assertOk()->assertSee('In Review');
    }

    public function test_flash_message_is_announced(): void
    {
        $this->withSession(['success' => 'Profil disimpan.'])
            ->get('/ui-kit')
            ->assertSee('role="status"', false)
            ->assertSee('Profil disimpan.');
    }
}
