<?php

namespace Tests\Feature;

use App\Models\SchoolSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicHomeAndProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_portal_links_parallax_and_highlights(): void
    {
        $this->seed();

        $response = $this->get('/');
        $response->assertOk()
            ->assertSee('SMK AL HIKAM')
            ->assertSee('https://ujiancbt.smk-alhikam.me')
            ->assertSee('https://elarning.smk-alhikam.me')
            ->assertSee('data-parallax')
            ->assertSee('Info PPDB')
            ->assertSee('Data &amp; Fakta', false)
            ->assertSee('Informasi Untuk')
            ->assertSee('Orang Tua / Wali Siswa')
            ->assertSee('Chat WhatsApp PPDB')
            ->assertSee('1 Jurusan')
            ->assertSee('PPLG')
            ->assertDontSee('TJKT')
            ->assertDontSee('DKV');
    }

    public function test_profile_page_renders_history_vision_mission_and_majors(): void
    {
        $this->seed();
        $setting = SchoolSetting::current();

        $this->get('/profil')
            ->assertOk()
            ->assertSee((string) $setting->founded_year)
            ->assertSee($setting->vision)
            ->assertSee('PPLG');
    }
}
