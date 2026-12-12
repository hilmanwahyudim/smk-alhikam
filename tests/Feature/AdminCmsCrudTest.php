<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\ActivityPhoto;
use App\Models\IndustryPartner;
use App\Models\Major;
use App\Models\NewsPost;
use App\Models\SchoolSetting;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminCmsCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->admin = User::where('email', 'admin@smk-alhikam.me')->firstOrFail();
    }

    public function test_admin_can_update_school_settings(): void
    {
        $response = $this->actingAs($this->admin)->put('/admin/settings', [
            'name' => 'SMK AL HIKAM TECH',
            'tagline' => 'Inovasi Tanpa Batas',
            'founded_year' => 2010,
            'history' => 'Sejarah terbaru sekolah.',
            'vision' => 'Visi terbaru.',
            'mission' => 'Misi terbaru.',
            'address' => 'Jl. Pendidikan No. 1',
            'phone' => '08123456789',
            'email' => 'info@smk-alhikam.me',
            'cbt_url' => 'https://ujiancbt.smk-alhikam.me',
            'elearning_url' => 'https://elarning.smk-alhikam.me',
        ]);

        $response->assertRedirect('/admin/settings');
        $setting = SchoolSetting::current();
        $this->assertSame('SMK AL HIKAM TECH', $setting->name);
        $this->assertSame(2010, $setting->founded_year);
        $this->assertSame('Sejarah terbaru sekolah.', $setting->history);
    }

    public function test_admin_can_update_spmb_settings_and_homepage_reflects_changes(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/settings')
            ->assertOk()
            ->assertSee('spmb_title')
            ->assertSee('spmb_wave_1')
            ->assertSee('spmb_wa_1_number');

        $response = $this->actingAs($this->admin)->put('/admin/settings', [
            'name' => 'SMK PLUS AL-HIKAM',
            'tagline' => 'PANJI TEKNO KARYA',
            'founded_year' => 2016,
            'history' => 'Sejarah sekolah.',
            'vision' => 'Visi sekolah.',
            'mission' => 'Misi sekolah.',
            'address' => 'Jl. Sukamantri No. 85',
            'phone' => '082117872516',
            'email' => 'info@smk-alhikam.me',
            'cbt_url' => 'https://ujiancbt.smk-alhikam.me',
            'elearning_url' => 'https://elarning.smk-alhikam.me',
            'spmb_title' => 'SPMB Tahun Ajaran 2028-2029 • Gelombang Baru',
            'spmb_wave_1' => "01 Des 2027 – 28 Feb 2028\nTes Seleksi: 01 Mar 2028",
            'spmb_wave_2' => "02 Mar – 30 Apr 2028\nTes Seleksi: 02 Mei 2028",
            'spmb_wave_3' => "03 Mei – 20 Jun 2028\nTes Seleksi: 22 Jun 2028",
            'spmb_requirements' => 'Fc. KK • Fc. Akta • Pas Foto 3x4 • Surat Keterangan Lulus.',
            'spmb_form_url' => 'https://daftar.smk-alhikam.me/2028',
            'spmb_service_hours' => 'Senin–Sabtu 07.30 – 15.30 WIB',
            'spmb_wa_1_name' => 'Ustadz Ahmad',
            'spmb_wa_1_number' => '0852-1122-3344',
            'spmb_wa_2_name' => 'Ibu Siti',
            'spmb_wa_2_number' => '+62 819-5566-7788',
        ]);

        $response->assertRedirect('/admin/settings');

        $setting = SchoolSetting::current();
        $this->assertSame('SPMB Tahun Ajaran 2028-2029 • Gelombang Baru', $setting->spmb_title);
        $this->assertSame('https://daftar.smk-alhikam.me/2028', $setting->spmb_form_url);
        $this->assertSame('0852-1122-3344', $setting->spmb_wa_1_number);

        $this->get('/')
            ->assertOk()
            ->assertSee('SPMB Tahun Ajaran 2028-2029 • Gelombang Baru')
            ->assertSee('01 Des 2027 – 28 Feb 2028')
            ->assertSee('Tes Seleksi: 01 Mar 2028')
            ->assertSee('02 Mar – 30 Apr 2028')
            ->assertSee('03 Mei – 20 Jun 2028')
            ->assertSee('Fc. KK • Fc. Akta • Pas Foto 3x4 • Surat Keterangan Lulus.')
            ->assertSee('https://daftar.smk-alhikam.me/2028')
            ->assertSee('Senin–Sabtu 07.30 – 15.30 WIB')
            ->assertSee('WA Ustadz Ahmad (0852-1122-3344)')
            ->assertSee('https://wa.me/6285211223344?text=', false)
            ->assertSee('WA Ibu Siti (+62 819-5566-7788)')
            ->assertSee('https://wa.me/6281955667788?text=', false);
    }

    public function test_admin_can_crud_majors_with_unique_slugs(): void
    {
        $this->actingAs($this->admin)->post('/admin/majors', [
            'name' => 'Teknik Komputer Jaringan',
            'code' => 'TKJ',
            'summary' => 'Kompetensi jaringan dan server.',
            'description' => 'Fokus jaringan dan cloud.',
            'career_prospects' => 'Network Engineer',
            'is_featured' => '1',
        ])->assertRedirect('/admin/majors');

        $this->actingAs($this->admin)->post('/admin/majors', [
            'name' => 'Teknik Komputer Jaringan',
            'code' => 'TKJ2',
            'description' => 'Kelas lanjutan.',
            'career_prospects' => 'Cloud Architect',
        ])->assertRedirect('/admin/majors');

        $majors = Major::where('name', 'Teknik Komputer Jaringan')->orderBy('id')->get();
        $this->assertCount(2, $majors);
        $this->assertNotSame($majors[0]->slug, $majors[1]->slug);

        $this->actingAs($this->admin)->put('/admin/majors/'.$majors[1]->id, [
            'name' => 'Teknik Jaringan Komputer',
            'code' => 'TJK',
            'description' => 'Diperbarui.',
        ])->assertRedirect('/admin/majors');

        $this->assertDatabaseHas('majors', ['id' => $majors[1]->id, 'code' => 'TJK']);

        $this->actingAs($this->admin)->delete('/admin/majors/'.$majors[1]->id)
            ->assertRedirect('/admin/majors');

        $this->assertDatabaseMissing('majors', ['id' => $majors[1]->id]);
    }

    public function test_activity_photo_upload_accepts_images_and_rejects_invalid_files(): void
    {
        $invalidFile = UploadedFile::fake()->create('exploit.php', 10, 'application/x-php');

        $this->actingAs($this->admin)->post('/admin/activities', [
            'title' => 'File Berbahaya',
            'category' => 'Keamanan',
            'image' => $invalidFile,
        ])->assertSessionHasErrors('image');

        $validImage = UploadedFile::fake()->image('kegiatan.png', 640, 480);

        $this->actingAs($this->admin)->post('/admin/activities', [
            'title' => 'Workshop Laravel',
            'category' => 'PPLG',
            'activity_date' => '2026-12-01',
            'description' => 'Praktik bersama industri.',
            'image' => $validImage,
        ])->assertRedirect('/admin/activities');

        $photo = ActivityPhoto::where('title', 'Workshop Laravel')->firstOrFail();
        $this->assertStringStartsWith('/uploads/activities/', $photo->image_path);
        $this->assertFileExists(public_path(ltrim($photo->image_path, '/')));

        $this->actingAs($this->admin)->delete('/admin/activities/'.$photo->id)
            ->assertRedirect('/admin/activities');

        $this->assertDatabaseMissing('activity_photos', ['id' => $photo->id]);
    }

    public function test_admin_can_crud_achievements_news_and_teachers(): void
    {
        // Achievement
        $this->actingAs($this->admin)->post('/admin/achievements', [
            'title' => 'LKS Web Technologies',
            'rank' => 'Juara 1',
            'level' => 'Provinsi',
            'year' => 2026,
            'recipient' => 'Tim PPLG',
            'description' => 'Prestasi tingkat provinsi.',
        ])->assertRedirect('/admin/achievements');

        $achievement = Achievement::where('title', 'LKS Web Technologies')->firstOrFail();

        $this->actingAs($this->admin)->put('/admin/achievements/'.$achievement->id, [
            'title' => 'LKS Web Technologies',
            'rank' => 'Juara 1 Nasional',
            'level' => 'Nasional',
            'year' => 2026,
        ])->assertRedirect('/admin/achievements');

        $this->assertDatabaseHas('achievements', ['id' => $achievement->id, 'level' => 'Nasional']);

        $this->actingAs($this->admin)->delete('/admin/achievements/'.$achievement->id)
            ->assertRedirect('/admin/achievements');

        // NewsPost (duplicate titles -> unique slug)
        $this->actingAs($this->admin)->post('/admin/news', [
            'title' => 'Penerimaan Siswa Baru',
            'type' => 'announcement',
            'excerpt' => 'Info PPDB.',
            'content' => 'Detail PPDB.',
            'status' => 'published',
        ])->assertRedirect('/admin/news');

        $this->actingAs($this->admin)->post('/admin/news', [
            'title' => 'Penerimaan Siswa Baru',
            'type' => 'news',
            'excerpt' => 'Info PPDB gelombang 2.',
            'content' => 'Detail PPDB gelombang 2.',
            'status' => 'draft',
        ])->assertRedirect('/admin/news');

        $posts = NewsPost::where('title', 'Penerimaan Siswa Baru')->orderBy('id')->get();
        $this->assertCount(2, $posts);
        $this->assertNotSame($posts[0]->slug, $posts[1]->slug);

        $this->actingAs($this->admin)->delete('/admin/news/'.$posts[1]->id)
            ->assertRedirect('/admin/news');

        // Teacher (without photo & with photo)
        $this->actingAs($this->admin)->post('/admin/teachers', [
            'name' => 'Budi Santoso, S.Kom',
            'position' => 'Guru PPLG',
            'subject' => 'Pemrograman Web',
            'bio' => 'Pengajar web modern.',
            'sort_order' => 10,
        ])->assertRedirect('/admin/teachers');

        $teacher = Teacher::where('name', 'Budi Santoso, S.Kom')->firstOrFail();
        $this->assertNull($teacher->photo_path);

        $this->actingAs($this->admin)->put('/admin/teachers/'.$teacher->id, [
            'name' => 'Budi Santoso, M.Kom',
            'position' => 'Kepala Lab PPLG',
            'photo' => UploadedFile::fake()->image('guru.jpg', 300, 300),
        ])->assertRedirect('/admin/teachers');

        $teacher->refresh();
        $this->assertNotNull($teacher->photo_path);
        $this->assertFileExists(public_path(ltrim($teacher->photo_path, '/')));

        $this->actingAs($this->admin)->delete('/admin/teachers/'.$teacher->id)
            ->assertRedirect('/admin/teachers');
        $this->assertDatabaseMissing('teachers', ['id' => $teacher->id]);
    }

    public function test_large_uploaded_image_is_resized_to_max_1600px_preserving_aspect_ratio(): void
    {
        if (! extension_loaded('gd')) {
            $this->markTestSkipped('GD extension is required for image resize verification.');
        }

        $largeImage = UploadedFile::fake()->image('kegiatan-besar.jpg', 2400, 1800);

        $this->actingAs($this->admin)->post('/admin/activities', [
            'title' => 'Upacara Besar Sekolah',
            'category' => 'Kesiswaan',
            'activity_date' => '2026-12-02',
            'description' => 'Foto resolusi tinggi dari kamera HP.',
            'image' => $largeImage,
        ])->assertRedirect('/admin/activities');

        $photo = ActivityPhoto::where('title', 'Upacara Besar Sekolah')->firstOrFail();
        $storedFile = public_path(ltrim($photo->image_path, '/'));

        try {
            $this->assertStringStartsWith('/uploads/activities/', $photo->image_path);
            $this->assertFileExists($storedFile);

            $dimensions = getimagesize($storedFile);
            $this->assertNotFalse($dimensions);
            [$width, $height] = $dimensions;

            $this->assertLessThanOrEqual(1600, $width);
            $this->assertLessThanOrEqual(1600, $height);
            $this->assertSame(1600, $width);
            $this->assertSame(1200, $height);
        } finally {
            $this->actingAs($this->admin)->delete('/admin/activities/'.$photo->id);
        }
    }

    public function test_guests_are_redirected_from_admin_partners_and_testimonials(): void
    {
        $this->get('/admin/partners')->assertRedirect('/admin/login');
        $this->post('/admin/partners', ['name' => 'PT. Uji Coba'])->assertRedirect('/admin/login');
        $this->get('/admin/testimonials')->assertRedirect('/admin/login');
        $this->post('/admin/testimonials', [
            'name' => 'Anonim',
            'role' => 'Alumni',
            'quote' => 'Uji coba.',
        ])->assertRedirect('/admin/login');
    }

    public function test_admin_can_crud_industry_partners_with_logo_upload_and_cleanup(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/partners')
            ->assertOk()
            ->assertSee('Mitra Industri')
            ->assertSee('Testimoni');

        $this->actingAs($this->admin)
            ->get('/admin/partners/create')
            ->assertOk();

        $invalidFile = UploadedFile::fake()->create('script.php', 10, 'application/x-php');
        $this->actingAs($this->admin)
            ->post('/admin/partners', [
                'name' => 'PT. File Invalid',
                'logo' => $invalidFile,
            ])
            ->assertSessionHasErrors('logo');

        $this->actingAs($this->admin)
            ->post('/admin/partners', [
                'name' => 'PT. Digital Inovasi Sumedang',
                'sector' => 'Teknologi Informasi',
                'major_focus' => 'PPLG',
                'city' => 'Sumedang',
                'sort_order' => 12,
                'is_active' => '1',
                'logo' => UploadedFile::fake()->image('logo-1.png', 300, 300),
            ])
            ->assertRedirect('/admin/partners');

        $partner = IndustryPartner::where('name', 'PT. Digital Inovasi Sumedang')->firstOrFail();
        $firstLogoPath = $partner->logo_path;

        $this->assertTrue($partner->is_active);
        $this->assertNotNull($firstLogoPath);
        $this->assertStringStartsWith('/uploads/partners/', $firstLogoPath);
        $this->assertFileExists(public_path(ltrim($firstLogoPath, '/')));

        $this->actingAs($this->admin)
            ->get('/admin/partners/'.$partner->id.'/edit')
            ->assertOk()
            ->assertSee('PT. Digital Inovasi Sumedang');

        $this->actingAs($this->admin)
            ->put('/admin/partners/'.$partner->id, [
                'name' => 'PT. Digital Inovasi Jabar',
                'sector' => 'Cloud & DevOps',
                'major_focus' => 'PPLG',
                'city' => 'Bandung',
                'sort_order' => 4,
                'is_active' => '0',
                'logo' => UploadedFile::fake()->image('logo-2.jpg', 320, 320),
            ])
            ->assertRedirect('/admin/partners');

        $partner->refresh();
        $secondLogoPath = $partner->logo_path;

        $this->assertSame('PT. Digital Inovasi Jabar', $partner->name);
        $this->assertSame('Bandung', $partner->city);
        $this->assertFalse($partner->is_active);
        $this->assertNotSame($firstLogoPath, $secondLogoPath);
        $this->assertFileDoesNotExist(public_path(ltrim($firstLogoPath, '/')));
        $this->assertFileExists(public_path(ltrim($secondLogoPath, '/')));

        $this->actingAs($this->admin)
            ->delete('/admin/partners/'.$partner->id)
            ->assertRedirect('/admin/partners');

        $this->assertDatabaseMissing('industry_partners', ['id' => $partner->id]);
        $this->assertFileDoesNotExist(public_path(ltrim($secondLogoPath, '/')));
    }

    public function test_admin_can_crud_testimonials_with_photo_upload_and_cleanup(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/testimonials')
            ->assertOk()
            ->assertSee('Testimoni Alumni');

        $this->actingAs($this->admin)
            ->get('/admin/testimonials/create')
            ->assertOk();

        $invalidFile = UploadedFile::fake()->create('bad.exe', 10, 'application/octet-stream');
        $this->actingAs($this->admin)
            ->post('/admin/testimonials', [
                'name' => 'Test Invalid',
                'role' => 'Alumni',
                'quote' => 'Isi kutipan.',
                'photo' => $invalidFile,
            ])
            ->assertSessionHasErrors('photo');

        $this->actingAs($this->admin)
            ->post('/admin/testimonials', [
                'name' => 'Nadia Putri Lestari',
                'role' => 'Alumni MPLB 2024',
                'quote' => 'Pembelajaran administrasi modern sangat membantu saya langsung bekerja.',
                'sort_order' => 5,
                'is_active' => '1',
                'photo' => UploadedFile::fake()->image('alumni-1.png', 300, 300),
            ])
            ->assertRedirect('/admin/testimonials');

        $testimonial = Testimonial::where('name', 'Nadia Putri Lestari')->firstOrFail();
        $firstPhotoPath = $testimonial->photo_path;

        $this->assertTrue($testimonial->is_active);
        $this->assertNotNull($firstPhotoPath);
        $this->assertStringStartsWith('/uploads/testimonials/', $firstPhotoPath);
        $this->assertFileExists(public_path(ltrim($firstPhotoPath, '/')));

        $this->actingAs($this->admin)
            ->get('/admin/testimonials/'.$testimonial->id.'/edit')
            ->assertOk()
            ->assertSee('Nadia Putri Lestari');

        $this->actingAs($this->admin)
            ->put('/admin/testimonials/'.$testimonial->id, [
                'name' => 'Nadia Putri Lestari, A.Md.',
                'role' => 'Alumni MPLB 2024 • Staf Administrasi',
                'quote' => 'Kombinasi ilmu kejuruan dan akhlak pesantren adalah bekal terbaik.',
                'sort_order' => 2,
                'is_active' => '0',
                'photo' => UploadedFile::fake()->image('alumni-2.jpg', 320, 320),
            ])
            ->assertRedirect('/admin/testimonials');

        $testimonial->refresh();
        $secondPhotoPath = $testimonial->photo_path;

        $this->assertSame('Nadia Putri Lestari, A.Md.', $testimonial->name);
        $this->assertFalse($testimonial->is_active);
        $this->assertNotSame($firstPhotoPath, $secondPhotoPath);
        $this->assertFileDoesNotExist(public_path(ltrim($firstPhotoPath, '/')));
        $this->assertFileExists(public_path(ltrim($secondPhotoPath, '/')));

        $this->actingAs($this->admin)
            ->delete('/admin/testimonials/'.$testimonial->id)
            ->assertRedirect('/admin/testimonials');

        $this->assertDatabaseMissing('testimonials', ['id' => $testimonial->id]);
        $this->assertFileDoesNotExist(public_path(ltrim($secondPhotoPath, '/')));
    }
}
