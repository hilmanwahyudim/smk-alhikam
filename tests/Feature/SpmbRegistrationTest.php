<?php

namespace Tests\Feature;

use App\Models\Major;
use App\Models\SpmbRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpmbRegistrationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->admin = User::where('email', 'admin@smk-alhikam.me')->firstOrFail();
    }

    public function test_homepage_links_to_internal_spmb_registration_form(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Info &amp; Daftar Sekarang', false)
            ->assertSee(route('spmb.create'));
    }

    public function test_public_spmb_form_renders_majors_and_waves(): void
    {
        $majors = Major::all();
        $this->assertNotEmpty($majors);

        $response = $this->get(route('spmb.create'));

        $response->assertOk()
            ->assertSee('Formulir Pendaftaran Online')
            ->assertSee('Gelombang 1')
            ->assertSee('Gelombang 2')
            ->assertSee('Gelombang 3');

        foreach ($majors as $major) {
            $response->assertSee($major->name);
        }
    }

    public function test_public_spmb_submission_validates_required_and_invalid_inputs(): void
    {
        $this->from(route('spmb.create'))
            ->post(route('spmb.store'), [
                'wave' => 'Gelombang 99',
                'major_id' => 999999,
            ])
            ->assertRedirect(route('spmb.create'))
            ->assertSessionHasErrors([
                'full_name',
                'origin_school',
                'major_id',
                'wave',
                'phone',
                'parent_name',
                'parent_phone',
                'address',
            ]);

        $this->assertDatabaseCount('spmb_registrations', 0);
    }

    public function test_public_spmb_submission_saves_registration_and_shows_confirmation_card(): void
    {
        $major = Major::firstOrFail();

        $response = $this->post(route('spmb.store'), [
            'full_name' => 'Ahmad Fauzi',
            'nisn' => '0098765432',
            'origin_school' => 'MTs Negeri 1 Subang',
            'major_id' => $major->id,
            'wave' => 'Gelombang 1',
            'phone' => '081234567890',
            'parent_name' => 'H. Abdullah',
            'parent_phone' => '081298765432',
            'address' => 'Jl. Pesantren No. 12, Subang',
            'notes' => 'Pengajuan Beasiswa Tahfidz 3 Juz',
        ]);

        $registration = SpmbRegistration::firstOrFail();

        $this->assertMatchesRegularExpression('/^SPMB-2027-[A-Z0-9]{4}$/', $registration->registration_code);
        $this->assertSame('Ahmad Fauzi', $registration->full_name);
        $this->assertSame($major->id, $registration->major->id);
        $this->assertSame(SpmbRegistration::STATUS_PENDING, $registration->status);

        $response->assertRedirect(route('spmb.create'))
            ->assertSessionHas('status')
            ->assertSessionHas('registration_code', $registration->registration_code);

        $this->followRedirects($response)
            ->assertOk()
            ->assertSee('Pendaftaran Berhasil Tercatat')
            ->assertSee($registration->registration_code)
            ->assertSee('Ahmad Fauzi');

        // Verify major_id is nulled on major delete
        $major->delete();
        $registration->refresh();
        $this->assertNull($registration->major_id);
    }

    public function test_public_spmb_submission_is_throttled(): void
    {
        $major = Major::firstOrFail();
        $payload = [
            'full_name' => 'Calon Murid Uji',
            'origin_school' => 'SMPN 1 Uji',
            'major_id' => $major->id,
            'wave' => 'Gelombang 2',
            'phone' => '081200000001',
            'parent_name' => 'Wali Uji',
            'parent_phone' => '081200000002',
            'address' => 'Jl. Pengujian No. 1',
        ];

        for ($i = 0; $i < 10; $i++) {
            $this->post(route('spmb.store'), $payload)
                ->assertRedirect(route('spmb.create'));
        }

        $this->post(route('spmb.store'), $payload)
            ->assertStatus(429);

        $this->assertDatabaseCount('spmb_registrations', 10);
    }

    public function test_admin_spmb_routes_require_authentication(): void
    {
        $registration = $this->createRegistration();

        $this->get('/admin/spmb')->assertRedirect('/admin/login');
        $this->get('/admin/spmb/export')->assertRedirect('/admin/login');
        $this->patch('/admin/spmb/'.$registration->id, ['status' => 'verified'])->assertRedirect('/admin/login');
        $this->delete('/admin/spmb/'.$registration->id)->assertRedirect('/admin/login');
    }

    public function test_admin_can_list_filter_search_update_status_and_delete_registrations(): void
    {
        $major = Major::firstOrFail();

        $first = $this->createRegistration([
            'registration_code' => 'SPMB-2027-AA01',
            'full_name' => 'Siti Aisyah',
            'origin_school' => 'MTs Al-Falah',
            'major_id' => $major->id,
            'status' => SpmbRegistration::STATUS_PENDING,
        ]);

        $second = $this->createRegistration([
            'registration_code' => 'SPMB-2027-BB02',
            'full_name' => 'Muhammad Rizky',
            'origin_school' => 'SMPN 2 Purwakarta',
            'major_id' => $major->id,
            'status' => SpmbRegistration::STATUS_ACCEPTED,
        ]);

        // Dashboard shows SPMB sidebar link and count
        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pendaftar SPMB');

        // Index lists both
        $this->actingAs($this->admin)
            ->get(route('admin.spmb.index'))
            ->assertOk()
            ->assertSee('SPMB-2027-AA01')
            ->assertSee('Siti Aisyah')
            ->assertSee('SPMB-2027-BB02')
            ->assertSee('Muhammad Rizky');

        // Status filter
        $this->actingAs($this->admin)
            ->get(route('admin.spmb.index', ['status' => 'accepted']))
            ->assertOk()
            ->assertSee('Muhammad Rizky')
            ->assertDontSee('Siti Aisyah');

        // Search filter
        $this->actingAs($this->admin)
            ->get(route('admin.spmb.index', ['search' => 'Al-Falah']))
            ->assertOk()
            ->assertSee('Siti Aisyah')
            ->assertDontSee('Muhammad Rizky');

        // Invalid status update rejected
        $this->actingAs($this->admin)
            ->patch(route('admin.spmb.update', $first), ['status' => 'unknown'])
            ->assertSessionHasErrors('status');

        // Valid status update
        $this->actingAs($this->admin)
            ->patch(route('admin.spmb.update', $first), ['status' => SpmbRegistration::STATUS_VERIFIED])
            ->assertRedirect(route('admin.spmb.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('spmb_registrations', [
            'id' => $first->id,
            'status' => SpmbRegistration::STATUS_VERIFIED,
        ]);

        // Delete registration
        $this->actingAs($this->admin)
            ->delete(route('admin.spmb.destroy', $second))
            ->assertRedirect(route('admin.spmb.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('spmb_registrations', ['id' => $second->id]);
    }

    public function test_admin_can_export_utf8_bom_csv_compatible_with_excel(): void
    {
        $major = Major::firstOrFail();

        $pending = $this->createRegistration([
            'registration_code' => 'SPMB-2027-CSV1',
            'full_name' => 'Zaid Al-Ghifari',
            'nisn' => '0011223344',
            'origin_school' => 'MTs Darussalam',
            'major_id' => $major->id,
            'wave' => 'Gelombang 1',
            'phone' => '081300001111',
            'parent_name' => 'Ustadz Hasan',
            'parent_phone' => '081300002222',
            'address' => 'Jl. Raya Cikampek No. 8',
            'notes' => 'Hafalan 5 Juz',
            'status' => SpmbRegistration::STATUS_PENDING,
        ]);

        $accepted = $this->createRegistration([
            'registration_code' => 'SPMB-2027-CSV2',
            'full_name' => 'Nadia Putri',
            'origin_school' => 'SMPN 3 Karawang',
            'major_id' => $major->id,
            'status' => SpmbRegistration::STATUS_ACCEPTED,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.spmb.export'));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('spmb-pendaftar.csv', (string) $response->headers->get('Content-Disposition'));

        $csv = $response->streamedContent();

        // Starts with UTF-8 BOM
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('Kode Pendaftaran', $csv);
        $this->assertStringContainsString($pending->registration_code, $csv);
        $this->assertStringContainsString('Zaid Al-Ghifari', $csv);
        $this->assertStringContainsString($major->name, $csv);
        $this->assertStringContainsString($accepted->registration_code, $csv);

        // Filtered export only includes matching status
        $filteredResponse = $this->actingAs($this->admin)->get(route('admin.spmb.export', ['status' => 'accepted']));
        $filteredCsv = $filteredResponse->streamedContent();
        $this->assertStringContainsString('SPMB-2027-CSV2', $filteredCsv);
        $this->assertStringNotContainsString('SPMB-2027-CSV1', $filteredCsv);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createRegistration(array $overrides = []): SpmbRegistration
    {
        return SpmbRegistration::create(array_merge([
            'registration_code' => SpmbRegistration::generateRegistrationCode(),
            'full_name' => 'Calon Santri Default',
            'nisn' => '0055667788',
            'origin_school' => 'MTs Al-Hikam',
            'major_id' => Major::first()?->id,
            'wave' => 'Gelombang 1',
            'phone' => '081234500001',
            'parent_name' => 'Bapak Default',
            'parent_phone' => '081234500002',
            'address' => 'Jl. Pendidikan No. 10',
            'notes' => null,
            'status' => SpmbRegistration::STATUS_PENDING,
        ], $overrides));
    }
}
