<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EmployerProfileTest extends TestCase
{
    use RefreshDatabase;

    private User $employer;

    private Company $company;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $this->employer = User::where('email', 'hr@lumbung.test')->firstOrFail();
        $this->company = $this->employer->company;
    }

    private function payload(array $override = []): array
    {
        return array_merge([
            'name' => 'Lumbung Commerce Baru',
            'industry' => 'E-commerce',
            'location' => 'Bandung',
            'website' => 'https://lumbung.test',
            'description' => 'Toko daring inklusif.',
            'legal_registration_number' => '1234567890',
        ], $override);
    }

    private function pdf(string $name = 'akta.pdf'): UploadedFile
    {
        return UploadedFile::fake()->create($name, 100, 'application/pdf');
    }

    public function test_employer_sees_the_current_profile(): void
    {
        $this->actingAs($this->employer)
            ->get(route('employer.profile.edit'))
            ->assertOk()
            ->assertSee('Lumbung Commerce');
    }

    public function test_employer_updates_profile_and_uploads_legal_document_privately(): void
    {
        $this->actingAs($this->employer)
            ->put(route('employer.profile.update'), $this->payload(['legal_document' => $this->pdf()]))
            ->assertRedirect(route('employer.profile.edit'))
            ->assertSessionHasNoErrors();

        $company = $this->company->fresh();
        $this->assertSame('Lumbung Commerce Baru', $company->name);
        $this->assertSame('1234567890', $company->legal_registration_number);
        Storage::disk('local')->assertExists($company->legal_document_path);

        $admin = User::where('email', 'admin@setara.test')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.companies.document', $company))->assertOk();
    }

    public function test_new_document_replaces_the_old_file_and_saving_without_one_keeps_it(): void
    {
        $this->actingAs($this->employer);

        $this->put(route('employer.profile.update'), $this->payload(['legal_document' => $this->pdf('lama.pdf')]));
        $old = $this->company->fresh()->legal_document_path;

        $this->put(route('employer.profile.update'), $this->payload());
        $this->assertSame($old, $this->company->fresh()->legal_document_path);

        $this->put(route('employer.profile.update'), $this->payload(['legal_document' => $this->pdf('baru.pdf')]));
        $new = $this->company->fresh()->legal_document_path;

        $this->assertNotSame($old, $new);
        Storage::disk('local')->assertMissing($old);
        Storage::disk('local')->assertExists($new);
    }

    public function test_rejected_company_returns_to_pending_after_updating(): void
    {
        $this->company->reject('Dokumen tidak terbaca.');

        $this->actingAs($this->employer)->put(route('employer.profile.update'), $this->payload());

        $company = $this->company->fresh();
        $this->assertSame(Company::STATUS_PENDING, $company->verification_status);
        $this->assertNull($company->rejection_reason);
    }

    public function test_employer_cannot_verify_their_own_company(): void
    {
        $this->actingAs($this->employer)->put(route('employer.profile.update'), $this->payload([
            'is_verified' => 1,
            'verification_status' => 'verified',
        ]));

        $this->assertFalse($this->company->fresh()->is_verified);
        $this->assertSame(Company::STATUS_PENDING, $this->company->fresh()->verification_status);
    }

    public function test_invalid_input_is_rejected(): void
    {
        $this->actingAs($this->employer)
            ->put(route('employer.profile.update'), $this->payload([
                'name' => '',
                'website' => 'bukan-url',
                'legal_document' => UploadedFile::fake()->create('akta.exe', 100),
            ]))
            ->assertSessionHasErrors(['name', 'website', 'legal_document']);

        $this->put(route('employer.profile.update'), $this->payload([
            'legal_document' => UploadedFile::fake()->create('besar.pdf', 6000, 'application/pdf'),
        ]))->assertSessionHasErrors('legal_document');
    }

    public function test_only_employers_can_access(): void
    {
        $seeker = User::where('email', 'dimas@setara.test')->firstOrFail();

        $this->actingAs($seeker)->get(route('employer.profile.edit'))->assertForbidden();
        $this->put(route('employer.profile.update'), $this->payload())->assertForbidden();
    }
}
