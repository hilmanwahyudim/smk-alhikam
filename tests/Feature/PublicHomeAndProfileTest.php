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
            ->assertSee('SMK PLUS AL-HIKAM')
            ->assertSee('https://ujiancbt.smk-alhikam.me')
            ->assertSee('https://elarning.smk-alhikam.me')
            ->assertSee('data-parallax')
            ->assertSee('Info SPMB')
            ->assertSee('Akademik')
            ->assertDontSee('Profil &amp; Jurusan', false)
            ->assertSee('Berita &amp; Pengumuman', false)
            ->assertSee('Informasi Untuk')
            ->assertSee('Orang Tua / Wali Santri')
            ->assertSee('69955220')
            ->assertSee('PPLG')
            ->assertSee('MPLB')
            ->assertSee('Agribisnis Ternak');
    }

    public function test_profile_page_renders_history_vision_mission_and_majors(): void
    {
        $this->seed();
        $setting = SchoolSetting::current();

        $this->get('/profil')
            ->assertOk()
            ->assertSee('Data &amp; Fakta', false)
            ->assertSee('3 Jurusan')
            ->assertSee((string) $setting->founded_year)
            ->assertSee($setting->vision)
            ->assertSee('PPLG');

        $this->get('/akademik')
            ->assertOk()
            ->assertSee('Program Akademik')
            ->assertSee('Kurikulum Kepesantrenan')
            ->assertSee('PPLG')
            ->assertSee('MPLB')
            ->assertSee('Agribisnis Ternak');
    }

    public function test_profile_and_footer_render_google_maps_embed_and_links(): void
    {
        $this->seed();
        $setting = SchoolSetting::current();
        $encodedAddress = rawurlencode(trim((string) $setting->address));
        $expectedSearchUrl = 'https://www.google.com/maps/search/?api=1&query='.$encodedAddress;
        $expectedEmbedUrl = 'https://maps.google.com/maps?q='.$encodedAddress.'&t=&z=15&ie=UTF8&iwloc=&output=embed';

        $this->get('/')
            ->assertOk()
            ->assertSee('Lihat Peta di Google Maps')
            ->assertSee($expectedSearchUrl);

        $this->get('/profil')
            ->assertOk()
            ->assertSee('Lokasi Sekolah')
            ->assertSee($setting->address)
            ->assertSee('Buka di Google Maps')
            ->assertSee('Lihat Peta di Google Maps')
            ->assertSee($expectedSearchUrl)
            ->assertSee($expectedEmbedUrl)
            ->assertSee('loading="lazy"', false)
            ->assertSee('referrerpolicy="no-referrer-when-downgrade"', false);
    }

    public function test_google_maps_section_and_footer_link_are_hidden_when_address_is_empty(): void
    {
        $this->seed();
        $setting = SchoolSetting::current();
        $setting->update(['address' => '']);

        $this->get('/profil')
            ->assertOk()
            ->assertDontSee('Buka di Google Maps')
            ->assertDontSee('Lihat Peta di Google Maps')
            ->assertDontSee('maps.google.com/maps');
    }
}
