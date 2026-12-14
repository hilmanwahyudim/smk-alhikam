<?php

namespace Tests\Feature;

use App\Models\Major;
use App\Models\SchoolSetting;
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
            ->assertSee(route('spmb.create'))
            ->assertSee('Cek Status Pendaftaran')
            ->assertSee(route('spmb.status'));
    }

    public function test_public_spmb_form_renders_majors_and_waves(): void
    {
        $majors = Major::all();
        $this->assertNotEmpty($majors);

        $response = $this->get(route('spmb.create'));

        $response->assertOk()
            ->assertSee('Formulir Pendaftaran Online')
            ->assertSee('Sudah mendaftar? Cek Status Pendaftaran')
            ->assertSee(route('spmb.status'))
            ->assertSee('Gelombang 1')
            ->assertSee('Gelombang 2')
            ->assertSee('Gelombang 3');

        foreach ($majors as $major) {
            $response->assertSee($major->name);
        }
    }

    public function test_public_spmb_form_displays_brochure_download_button_when_configured(): void
    {
        $this->get(route('spmb.create'))
            ->assertOk()
            ->assertDontSee('Unduh Brosur SPMB (PDF)');

        $setting = SchoolSetting::current();
        $setting->update([
            'spmb_brochure_path' => '/uploads/settings/spmb-brosur-2027.pdf',
        ]);

        $brochureUrl = asset('uploads/settings/spmb-brosur-2027.pdf');

        $this->get(route('spmb.create'))
            ->assertOk()
            ->assertSee('Unduh Brosur SPMB (PDF)')
            ->assertSee('href="'.$brochureUrl.'"', false)
            ->assertSee('download', false);
    }

    public function test_public_spmb_form_renders_faq_spmb_accordion_section(): void
    {
        $schoolSetting = SchoolSetting::current();

        $this->get(route('spmb.create'))
            ->assertOk()
            ->assertSee('id="faq-spmb"', false)
            ->assertSee('TANYA JAWAB SPMB')
            ->assertSee('Pertanyaan yang Sering')
            ->assertSee('Diajukan (FAQ)')
            ->assertSee('x-data="{ openFaq: 0 }"', false)
            ->assertSee('Apakah siswa baru wajib mondok (tinggal di asrama pesantren)?')
            ->assertSee('Program beasiswa apa saja yang tersedia di SMK Plus Al-Hikam?')
            ->assertSee('Apa saja berkas yang perlu disiapkan dan bagaimana alur setelah daftar online?')
            ->assertSee('Konsentrasi keahlian apa saja yang tersedia dan bagaimana program PKL-nya?')
            ->assertSee('Kapan jadwal pendaftaran Gelombang 1-3 dan jam pelayanan panitia?')
            ->assertSee($schoolSetting->effectiveSpmbRequirements())
            ->assertSee($schoolSetting->effectiveSpmbServiceHours())
            ->assertSee(route('spmb.status'));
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
            ->assertSee('Cek Status &amp; Cetak Bukti', false)
            ->assertSee(route('spmb.status', ['code' => $registration->registration_code]))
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

    public function test_spmb_status_page_renders_form_and_prefills_code_query(): void
    {
        $this->get(route('spmb.status'))
            ->assertOk()
            ->assertSee('Cek Status Pendaftaran')
            ->assertSee('SPMB-2027-XXXX')
            ->assertDontSee('Data Pendaftaran Tidak Ditemukan')
            ->assertDontSee('id="spmb-proof-card"', false)
            ->assertDontSee('Cetak / Simpan PDF Bukti');

        $this->get(route('spmb.status', ['code' => 'SPMB-2027-PRE1']))
            ->assertOk()
            ->assertSee('SPMB-2027-PRE1');
    }

    public function test_spmb_status_check_validates_required_inputs(): void
    {
        $this->from(route('spmb.status'))
            ->post(route('spmb.status.check'), [])
            ->assertRedirect(route('spmb.status'))
            ->assertSessionHasErrors(['registration_code', 'phone']);
    }

    public function test_spmb_status_check_succeeds_with_phone_normalization_and_displays_proof_card(): void
    {
        $major = Major::firstOrFail();

        $registration = $this->createRegistration([
            'registration_code' => 'SPMB-2027-OK99',
            'full_name' => 'Fatimah Az-Zahra',
            'nisn' => '0099887766',
            'origin_school' => 'MTs Negeri 2 Sumedang',
            'major_id' => $major->id,
            'wave' => 'Gelombang 2',
            'phone' => '0812-3456-7890',
            'parent_name' => 'Ustadz Ibrahim',
            'parent_phone' => '+62 813-9876-5432',
            'status' => SpmbRegistration::STATUS_ACCEPTED,
        ]);

        // Match student phone using 628... variant and lowercase code with whitespace
        $this->post(route('spmb.status.check'), [
            'registration_code' => '  spmb-2027-ok99  ',
            'phone' => '6281234567890',
        ])
            ->assertOk()
            ->assertSee('Kartu Bukti Pendaftaran SPMB 2027-2028')
            ->assertSee($registration->registration_code)
            ->assertSee('Fatimah Az-Zahra')
            ->assertSee('0099887766')
            ->assertSee('MTs Negeri 2 Sumedang')
            ->assertSee($major->name)
            ->assertSee('Gelombang 2')
            ->assertSee('0812-3456-7890')
            ->assertSee('Ustadz Ibrahim')
            ->assertSee($registration->statusLabel())
            ->assertSee('Cetak / Simpan PDF Bukti')
            ->assertSee('window.print()');

        // Match parent phone using 08... variant against stored +62... parent_phone
        $this->post(route('spmb.status.check'), [
            'registration_code' => 'SPMB-2027-OK99',
            'phone' => '081398765432',
        ])
            ->assertOk()
            ->assertSee('Fatimah Az-Zahra')
            ->assertSee('Diterima');
    }

    public function test_spmb_status_check_mismatch_and_not_found_do_not_leak_data(): void
    {
        $major = Major::firstOrFail();

        $this->createRegistration([
            'registration_code' => 'SPMB-2027-SEC1',
            'full_name' => 'Rahasia Calon Santri',
            'nisn' => '0011998877',
            'origin_school' => 'SMP Rahasia Bangsa',
            'major_id' => $major->id,
            'phone' => '081211112222',
            'parent_name' => 'Wali Rahasia',
            'parent_phone' => '081233334444',
            'status' => SpmbRegistration::STATUS_VERIFIED,
        ]);

        // Valid code, wrong phone -> must not leak any registration data
        $this->post(route('spmb.status.check'), [
            'registration_code' => 'SPMB-2027-SEC1',
            'phone' => '089999999999',
        ])
            ->assertOk()
            ->assertSee('Data Pendaftaran Tidak Ditemukan')
            ->assertSee(route('spmb.create'))
            ->assertDontSee('Rahasia Calon Santri')
            ->assertDontSee('0011998877')
            ->assertDontSee('SMP Rahasia Bangsa')
            ->assertDontSee('Wali Rahasia')
            ->assertDontSee('081211112222')
            ->assertDontSee('id="spmb-proof-card"', false)
            ->assertDontSee('Cetak / Simpan PDF Bukti');

        // Non-existent code -> friendly not-found notice, no data leakage
        $this->post(route('spmb.status.check'), [
            'registration_code' => 'SPMB-2027-NONE',
            'phone' => '081211112222',
        ])
            ->assertOk()
            ->assertSee('Data Pendaftaran Tidak Ditemukan')
            ->assertSee(route('spmb.create'))
            ->assertDontSee('Rahasia Calon Santri')
            ->assertDontSee('id="spmb-proof-card"', false)
            ->assertDontSee('Cetak / Simpan PDF Bukti');
    }

    public function test_spmb_status_check_is_throttled(): void
    {
        $payload = [
            'registration_code' => 'SPMB-2027-RATE',
            'phone' => '081200009999',
        ];

        for ($i = 0; $i < 15; $i++) {
            $this->post(route('spmb.status.check'), $payload)
                ->assertOk();
        }

        $this->post(route('spmb.status.check'), $payload)
            ->assertStatus(429);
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
