<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class EnsureRoleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(['web', 'role:employer,admin'])->get('/_test/role', fn () => 'ok');
    }

    public function test_allowed_role_passes(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'employer']))
            ->get('/_test/role')
            ->assertOk();
    }

    public function test_other_role_gets_403(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'seeker']))
            ->get('/_test/role')
            ->assertForbidden();
    }
}
