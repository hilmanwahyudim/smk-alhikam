<?php

namespace Tests\Feature;

use App\Models\Major;
use App\Models\StudentWork;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class StudentWorkTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->admin = User::where('email', 'admin@smk-alhikam.me')->firstOrFail();
    }

    public function test_public_works_page_renders_seeded_works_and_filters_by_major(): void
    {
        $this->get('/karya')
            ->assertOk()
            ->assertSee('Etalase Karya Siswa')
            ->assertSee('Aplikasi Manajemen Hafalan &amp; Absensi Santri', false)
            ->assertSee('Sistem Arsip Digital Surat Menyurat Sekolah')
            ->assertSee('Monitoring Pakan &amp; Ternak Berbasis Catatan Digital', false);

        $this->get('/karya?major=pplg')
            ->assertOk()
            ->assertSee('Aplikasi Manajemen Hafalan &amp; Absensi Santri', false)
            ->assertDontSee('Sistem Arsip Digital Surat Menyurat Sekolah')
            ->assertDontSee('Monitoring Pakan &amp; Ternak Berbasis Catatan Digital', false);

        $this->get('/karya?major=mplb')
            ->assertOk()
            ->assertSee('Sistem Arsip Digital Surat Menyurat Sekolah')
            ->assertDontSee('Aplikasi Manajemen Hafalan &amp; Absensi Santri', false)
            ->assertDontSee('Monitoring Pakan &amp; Ternak Berbasis Catatan Digital', false);

        $this->get('/karya?major=agribisnis-ternak')
            ->assertOk()
            ->assertSee('Monitoring Pakan &amp; Ternak Berbasis Catatan Digital', false)
            ->assertDontSee('Aplikasi Manajemen Hafalan &amp; Absensi Santri', false)
            ->assertDontSee('Sistem Arsip Digital Surat Menyurat Sekolah');
    }

    public function test_home_and_showcase_pages_link_to_student_works(): void
    {
        $worksUrl = route('works.index');

        $this->get('/')
            ->assertOk()
            ->assertSee($worksUrl, false);

        $this->get('/prestasi-galeri')
            ->assertOk()
            ->assertSee($worksUrl, false)
            ->assertSee('Etalase Karya Siswa');
    }

    public function test_guest_cannot_access_admin_works_routes(): void
    {
        $work = StudentWork::firstOrFail();

        $this->get('/admin/works')->assertRedirect('/admin/login');
        $this->get('/admin/works/create')->assertRedirect('/admin/login');
        $this->post('/admin/works', [])->assertRedirect('/admin/login');
        $this->get('/admin/works/'.$work->id.'/edit')->assertRedirect('/admin/login');
        $this->put('/admin/works/'.$work->id, [])->assertRedirect('/admin/login');
        $this->delete('/admin/works/'.$work->id)->assertRedirect('/admin/login');
    }

    public function test_admin_can_create_update_and_delete_student_works_with_image_cleanup(): void
    {
        $pplg = Major::where('slug', 'pplg')->firstOrFail();
        $mplb = Major::where('slug', 'mplb')->firstOrFail();

        $this->actingAs($this->admin)->get('/admin/works')->assertOk();
        $this->actingAs($this->admin)->get('/admin/works/create')->assertOk();

        // Reject invalid file upload
        $invalidFile = UploadedFile::fake()->create('script.php', 10, 'application/x-php');
        $this->actingAs($this->admin)->post('/admin/works', [
            'title' => 'Proyek Tidak Valid',
            'major_id' => $pplg->id,
            'student_name' => 'Tim Uji',
            'class_year' => 'XII PPLG / 2026',
            'summary' => 'Ringkasan uji.',
            'image' => $invalidFile,
        ])->assertSessionHasErrors('image');

        // Create with valid image
        $firstImage = UploadedFile::fake()->image('karya-1.png', 800, 600);
        $this->actingAs($this->admin)->post('/admin/works', [
            'title' => 'Portal Jadwal Piket Asrama',
            'major_id' => $pplg->id,
            'student_name' => 'Zaki & Tim PPLG',
            'class_year' => 'XII PPLG / 2026',
            'summary' => 'Aplikasi jadwal piket harian santri asrama.',
            'description' => 'Memudahkan penjadwalan kebersihan kamar dan laporan musyrif.',
            'project_url' => 'https://example.com/piket',
            'is_featured' => '1',
            'sort_order' => 5,
            'image' => $firstImage,
        ])->assertRedirect('/admin/works');

        // Duplicate title produces unique slug
        $this->actingAs($this->admin)->post('/admin/works', [
            'title' => 'Portal Jadwal Piket Asrama',
            'major_id' => $mplb->id,
            'student_name' => 'Nadia & Tim MPLB',
            'class_year' => 'XII MPLB / 2026',
            'summary' => 'Versi administrasi arsip piket.',
        ])->assertRedirect('/admin/works');

        $works = StudentWork::where('title', 'Portal Jadwal Piket Asrama')->orderBy('id')->get();
        $this->assertCount(2, $works);
        $this->assertNotSame($works[0]->slug, $works[1]->slug);

        $work = $works[0];
        $this->assertSame($pplg->id, $work->major_id);
        $this->assertTrue($work->is_featured);
        $this->assertNotNull($work->image_path);
        $this->assertStringStartsWith('/uploads/works/', $work->image_path);
        $firstImageFullPath = public_path(ltrim($work->image_path, '/'));
        $this->assertFileExists($firstImageFullPath);

        // Edit page renders
        $this->actingAs($this->admin)->get('/admin/works/'.$work->id.'/edit')->assertOk();

        // Update with replacement image -> old image deleted
        $secondImage = UploadedFile::fake()->image('karya-2.jpg', 800, 600);
        $this->actingAs($this->admin)->put('/admin/works/'.$work->id, [
            'title' => 'Portal Jadwal Piket Asrama V2',
            'major_id' => $mplb->id,
            'student_name' => 'Zaki & Tim Gabungan',
            'class_year' => 'XII PPLG / 2027',
            'summary' => 'Ringkasan pembaruan versi 2.',
            'description' => 'Fitur notifikasi jadwal otomatis.',
            'project_url' => 'https://example.com/piket-v2',
            'sort_order' => 2,
            'image' => $secondImage,
        ])->assertRedirect('/admin/works');

        $work->refresh();
        $this->assertSame('Portal Jadwal Piket Asrama V2', $work->title);
        $this->assertSame($mplb->id, $work->major_id);
        $this->assertFalse($work->is_featured);
        $this->assertFileDoesNotExist($firstImageFullPath);

        $secondImageFullPath = public_path(ltrim($work->image_path, '/'));
        $this->assertFileExists($secondImageFullPath);

        // Delete removes DB record and uploaded file
        $this->actingAs($this->admin)->delete('/admin/works/'.$work->id)
            ->assertRedirect('/admin/works');

        $this->assertDatabaseMissing('student_works', ['id' => $work->id]);
        $this->assertFileDoesNotExist($secondImageFullPath);

        // Cleanup second test record
        $this->actingAs($this->admin)->delete('/admin/works/'.$works[1]->id)
            ->assertRedirect('/admin/works');
    }
}
