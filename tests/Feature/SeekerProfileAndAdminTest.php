<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\Category;
use App\Models\Company;
use App\Models\Education;
use App\Models\Experience;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeekerProfileAndAdminTest extends TestCase
{
    use RefreshDatabase;

    private function seeker(): User
    {
        return User::create(['name' => 'Pelamar Uji', 'email' => 'pelamar@test.dev', 'password' => 'password123', 'role' => 'seeker']);
    }

    private function admin(): User
    {
        return User::create(['name' => 'Admin', 'email' => 'adm@test.dev', 'password' => 'password123', 'role' => 'admin']);
    }

    private function employerWithCompany(string $name = 'PT Uji'): Company
    {
        $u = User::create(['name' => 'HR '.$name, 'email' => str($name)->slug().'@test.dev', 'password' => 'password123', 'role' => 'employer']);

        return Company::create(['user_id' => $u->id, 'name' => $name]);
    }

    // ---------- Profil pelamar ----------

    public function test_seeker_pages_load_and_are_protected(): void
    {
        $this->get('/pelamar/profil')->assertRedirect('/masuk');
        $this->actingAs($this->admin())->get('/pelamar/profil')->assertForbidden();

        $this->actingAs($this->seeker());
        $this->get('/pelamar/profil')->assertOk()->assertSee('Kelengkapan profil')->assertSee('0%');
        $this->get('/pelamar/profil/ubah')->assertOk();
        $this->get('/pelamar/profil/pengalaman/create')->assertOk();
        $this->get('/pelamar/profil/pendidikan/create')->assertOk();
    }

    public function test_seeker_updates_biodata_accommodation_and_privacy(): void
    {
        $user = $this->seeker();
        $acc = Accommodation::create(['name' => 'Juru bahasa isyarat', 'slug' => 'jbi']);

        $this->actingAs($user)->put('/pelamar/profil/ubah', [
            'name' => 'Pelamar Satu', 'phone' => '0812', 'headline' => 'Designer', 'location' => 'Bandung',
            'about' => 'Halo', 'disability_type' => 'Tuli', 'disability_visibility' => 'hidden',
            'accommodations' => [$acc->id],
        ])->assertRedirect('/pelamar/profil');

        $user->refresh();
        $this->assertSame('Pelamar Satu', $user->name);
        $this->assertSame('hidden', $user->seekerProfile->disability_visibility);
        $this->assertCount(1, $user->accommodations);

        $this->put('/pelamar/profil/ubah', ['name' => '', 'disability_visibility' => 'bogus'])
            ->assertSessionHasErrors(['name', 'disability_visibility']);
    }

    public function test_experience_education_skill_crud_and_completion(): void
    {
        $user = $this->seeker();
        $this->actingAs($user);

        $this->post('/pelamar/profil/pengalaman', [
            'title' => 'Staff', 'company_name' => 'PT A', 'start_date' => '2022-01-01', 'is_current' => '1',
        ])->assertRedirect('/pelamar/profil');
        $exp = Experience::first();
        $this->assertNull($exp->end_date);
        $this->put("/pelamar/profil/pengalaman/{$exp->id}", [
            'title' => 'Senior', 'company_name' => 'PT A', 'start_date' => '2022-01-01', 'end_date' => '2023-01-01',
        ])->assertRedirect();
        $this->assertSame('Senior', $exp->fresh()->title);
        $this->post('/pelamar/profil/pengalaman', ['title' => 'x'])->assertSessionHasErrors(['company_name', 'start_date']);

        $this->post('/pelamar/profil/pendidikan', ['institution' => 'ITB', 'start_year' => 2018, 'end_year' => 2022])->assertRedirect();
        $edu = Education::first();
        $this->put("/pelamar/profil/pendidikan/{$edu->id}", ['institution' => 'UI'])->assertRedirect();
        $this->assertSame('UI', $edu->fresh()->institution);

        $this->post('/pelamar/profil/keahlian', ['skill' => 'Excel'])->assertRedirect();
        $this->post('/pelamar/profil/keahlian', ['skill' => 'excel'])->assertSessionHasErrors('skill');
        $this->post('/pelamar/profil/keahlian', ['skill' => 'a,b'])->assertSessionHasErrors('skill');
        $this->post('/pelamar/profil/keahlian', ['skill' => 'Figma'])->assertRedirect();
        $this->put('/pelamar/profil/keahlian/0', ['skill' => 'Excel Lanjut'])->assertRedirect();
        $this->delete('/pelamar/profil/keahlian/1')->assertRedirect();
        $this->assertSame(['Excel Lanjut'], $user->fresh()->seekerProfile->skillList());
        $this->get('/pelamar/profil/keahlian/9/ubah')->assertNotFound();

        $this->get('/pelamar/profil')->assertOk()->assertSee('Excel Lanjut')->assertSee('UI')->assertSee('Senior');
        $this->assertGreaterThan(0, $user->fresh()->profileCompletion()['percent']);

        $this->delete("/pelamar/profil/pengalaman/{$exp->id}")->assertRedirect();
        $this->delete("/pelamar/profil/pendidikan/{$edu->id}")->assertRedirect();
        $this->assertDatabaseCount('experiences', 0);
        $this->assertDatabaseCount('educations', 0);
    }

    public function test_seeker_cannot_touch_other_users_records(): void
    {
        $other = $this->seeker();
        $exp = $other->experiences()->create(['title' => 'T', 'company_name' => 'C', 'start_date' => '2020-01-01']);
        $me = User::create(['name' => 'Me', 'email' => 'me@test.dev', 'password' => 'password123', 'role' => 'seeker']);

        $this->actingAs($me)->get("/pelamar/profil/pengalaman/{$exp->id}/edit")->assertForbidden();
        $this->delete("/pelamar/profil/pengalaman/{$exp->id}")->assertForbidden();
        $this->assertDatabaseCount('experiences', 1);
    }

    // ---------- Admin ----------

    public function test_admin_routes_are_protected(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/masuk');
        $this->actingAs($this->seeker())->get('/admin/dashboard')->assertForbidden();
        $this->get('/admin/pengguna')->assertForbidden();
        $this->get('/admin/kategori')->assertForbidden();
    }

    public function test_admin_dashboard_stats(): void
    {
        $this->seed();
        $this->actingAs($this->admin())->get('/admin/dashboard')
            ->assertOk()->assertSee('Total pelamar')->assertSee('Perusahaan terverifikasi')
            ->assertSee('Menunggu verifikasi')->assertSee('Lowongan aktif');
    }

    public function test_company_verification_flow(): void
    {
        $company = $this->employerWithCompany();
        $this->assertSame('pending', $company->fresh()->verification_status);
        $this->actingAs($this->admin());

        $this->get('/admin/perusahaan')->assertOk()->assertSee('PT Uji');
        $this->get('/admin/perusahaan?status=pending&q=Uji')->assertOk()->assertSee('PT Uji');
        $this->get('/admin/perusahaan?status=verified')->assertOk()->assertDontSee('PT Uji');
        $this->get("/admin/perusahaan/{$company->id}")->assertOk();
        $this->get("/admin/perusahaan/{$company->id}/dokumen")->assertNotFound();

        $this->patch("/admin/perusahaan/{$company->id}/tolak", ['rejection_reason' => 'pendek'])->assertSessionHasErrors('rejection_reason');
        $this->patch("/admin/perusahaan/{$company->id}/tolak", ['rejection_reason' => 'Dokumen NIB tidak terbaca jelas.'])->assertRedirect();
        $company->refresh();
        $this->assertSame('rejected', $company->verification_status);
        $this->assertFalse($company->is_verified);

        $this->patch("/admin/perusahaan/{$company->id}/verifikasi")->assertRedirect();
        $company->refresh();
        $this->assertSame('verified', $company->verification_status);
        $this->assertTrue($company->is_verified);
        $this->assertNull($company->rejection_reason);
    }

    public function test_is_verified_flag_stays_in_sync(): void
    {
        $u = User::create(['name' => 'E', 'email' => 'e@test.dev', 'password' => 'password123', 'role' => 'employer']);
        $c = Company::create(['user_id' => $u->id, 'name' => 'X', 'is_verified' => true]);
        $this->assertSame('verified', $c->fresh()->verification_status);
        $c->update(['is_verified' => false]);
        $this->assertSame('pending', $c->fresh()->verification_status);
    }

    public function test_user_management_search_filter_and_suspend(): void
    {
        $admin = $this->admin();
        $seeker = $this->seeker();
        $company = $this->employerWithCompany();
        $this->actingAs($admin);

        $this->get('/admin/pengguna')->assertOk()->assertSee('pelamar@test.dev')->assertSee('HR PT Uji')->assertDontSee('adm@test.dev');
        $this->get('/admin/pengguna?role=employer')->assertOk()->assertSee('HR PT Uji')->assertDontSee('pelamar@test.dev');
        $this->get('/admin/pengguna?q=pelamar@test')->assertOk()->assertSee('pelamar@test.dev')->assertDontSee('HR PT Uji');
        $this->get("/admin/pengguna/{$seeker->id}")->assertOk();
        $this->get("/admin/pengguna/{$company->user_id}")->assertOk();

        $this->patch("/admin/pengguna/{$seeker->id}/suspend")->assertRedirect();
        $this->assertTrue($seeker->fresh()->isSuspended());
        $this->get('/admin/pengguna?status=suspended')->assertOk()->assertSee('pelamar@test.dev')->assertDontSee('HR PT Uji');

        $this->patch("/admin/pengguna/{$admin->id}/suspend")->assertSessionHas('error');
        $this->assertFalse($admin->fresh()->isSuspended());

        // Suspended user is kicked out
        auth()->logout();
        $this->actingAs($seeker->fresh())->get('/pelamar/profil')->assertRedirect('/masuk');
        $this->assertGuest();

        $this->actingAs($admin)->patch("/admin/pengguna/{$seeker->id}/suspend");
        $this->assertFalse($seeker->fresh()->isSuspended());
    }

    public function test_category_crud(): void
    {
        $this->actingAs($this->admin());

        $this->get('/admin/kategori')->assertOk();
        $this->get('/admin/kategori/create')->assertOk();
        $this->post('/admin/kategori', ['name' => 'Teknologi Informasi'])->assertRedirect('/admin/kategori');
        $cat = Category::where('slug', 'teknologi-informasi')->firstOrFail();
        $this->post('/admin/kategori', ['name' => 'teknologi informasi'])->assertSessionHasErrors('slug');
        $this->post('/admin/kategori', ['name' => ''])->assertSessionHasErrors();
        $this->get("/admin/kategori/{$cat->id}/edit")->assertOk();
        $this->put("/admin/kategori/{$cat->id}", ['name' => 'TI & Data'])->assertRedirect();
        $this->assertSame('ti-data', $cat->fresh()->slug);
        $this->put("/admin/kategori/{$cat->id}", ['name' => 'TI & Data'])->assertRedirect(); // nama sendiri boleh
        $this->delete("/admin/kategori/{$cat->id}")->assertRedirect();
        $this->assertDatabaseMissing('categories', ['id' => $cat->id]);
    }
}
