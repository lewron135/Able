<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogoTest extends TestCase
{
    use RefreshDatabase;

    public function test_header_and_auth_pages_use_the_logo_and_favicon(): void
    {
        foreach (['jobs.index', 'login', 'register'] as $route) {
            $this->get(route($route))
                ->assertOk()
                ->assertSee('class="logo-mark', false)
                ->assertSee('favicon.svg', false)
                ->assertSee('aria-label="'.config('app.name').'"', false);
        }

        $this->assertGreaterThan(0, filesize(public_path('favicon.ico')));
        $this->assertFileExists(public_path('favicon.svg'));
    }
}
