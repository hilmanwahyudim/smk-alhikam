<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\ActivityPhoto;
use App\Models\Major;
use App\Models\NewsPost;
use App\Models\SchoolSetting;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_populates_school_settings_and_dummy_content(): void
    {
        $this->seed();

        $setting = SchoolSetting::current();
        $this->assertSame('SMK PLUS AL-HIKAM', $setting->name);
        $this->assertSame('https://ujiancbt.smk-alhikam.me', $setting->cbt_url);
        $this->assertSame('https://elarning.smk-alhikam.me', $setting->elearning_url);
        $this->assertSame(3, Major::count());
        $this->assertDatabaseHas('majors', ['code' => 'PPLG']);
        $this->assertDatabaseHas('majors', ['code' => 'MPLB']);
        $this->assertDatabaseHas('majors', ['code' => 'AT']);
        $this->assertGreaterThanOrEqual(4, ActivityPhoto::count());
        $this->assertDatabaseMissing('activity_photos', ['image_path' => '/images/dummy/news-1.svg']);
        $this->assertGreaterThanOrEqual(3, Achievement::count());
        $this->assertGreaterThanOrEqual(4, NewsPost::published()->count());
        $this->assertGreaterThanOrEqual(4, Teacher::count());
        $this->assertDatabaseHas('users', ['email' => 'admin@smk-alhikam.me']);
    }

    public function test_seeder_deletes_activity_photos_using_dummy_news_svg(): void
    {
        ActivityPhoto::create([
            'title' => 'Foto Dummy Berita Lama',
            'category' => 'Keasramaan',
            'activity_date' => '2026-09-01',
            'description' => 'Entri lama dengan grafis berita.',
            'image_path' => '/images/dummy/news-1.svg',
        ]);

        $this->seed();

        $this->assertDatabaseMissing('activity_photos', ['title' => 'Foto Dummy Berita Lama']);
        $this->assertDatabaseMissing('activity_photos', ['image_path' => '/images/dummy/news-1.svg']);
        $this->assertGreaterThanOrEqual(4, ActivityPhoto::count());
    }
}
