<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\ActivityPhoto;
use App\Models\Major;
use App\Models\NewsPost;
use App\Models\SchoolSetting;
use App\Models\Teacher;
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

        $this->actingAs($this->admin)->put('/admin/majors/' . $majors[1]->id, [
            'name' => 'Teknik Jaringan Komputer',
            'code' => 'TJK',
            'description' => 'Diperbarui.',
        ])->assertRedirect('/admin/majors');

        $this->assertDatabaseHas('majors', ['id' => $majors[1]->id, 'code' => 'TJK']);

        $this->actingAs($this->admin)->delete('/admin/majors/' . $majors[1]->id)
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

        $this->actingAs($this->admin)->delete('/admin/activities/' . $photo->id)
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

        $this->actingAs($this->admin)->put('/admin/achievements/' . $achievement->id, [
            'title' => 'LKS Web Technologies',
            'rank' => 'Juara 1 Nasional',
            'level' => 'Nasional',
            'year' => 2026,
        ])->assertRedirect('/admin/achievements');

        $this->assertDatabaseHas('achievements', ['id' => $achievement->id, 'level' => 'Nasional']);

        $this->actingAs($this->admin)->delete('/admin/achievements/' . $achievement->id)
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

        $this->actingAs($this->admin)->delete('/admin/news/' . $posts[1]->id)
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

        $this->actingAs($this->admin)->put('/admin/teachers/' . $teacher->id, [
            'name' => 'Budi Santoso, M.Kom',
            'position' => 'Kepala Lab PPLG',
            'photo' => UploadedFile::fake()->image('guru.jpg', 300, 300),
        ])->assertRedirect('/admin/teachers');

        $teacher->refresh();
        $this->assertNotNull($teacher->photo_path);
        $this->assertFileExists(public_path(ltrim($teacher->photo_path, '/')));

        $this->actingAs($this->admin)->delete('/admin/teachers/' . $teacher->id)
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
            $this->actingAs($this->admin)->delete('/admin/activities/' . $photo->id);
        }
    }
}
