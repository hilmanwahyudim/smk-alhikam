<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\ActivityPhoto;
use App\Models\IndustryPartner;
use App\Models\SchoolSetting;
use App\Models\Testimonial;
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
            ->assertSee('Agribisnis Ternak')
            ->assertSee('https://bit.ly/pendaftaran-smkalhikam')
            ->assertSee('https://wa.me/6282117872516?text=', false)
            ->assertSee('https://wa.me/6281318627177?text=', false)
            ->assertSee('id="spmb"', false)
            ->assertSee('id="ppdb"', false)
            ->assertSee('Siap Menjadi Bagian dari')
            ->assertSee('Info &amp; Daftar Sekarang', false)
            ->assertSee('Lihat Kabar Terbaru')
            ->assertSee('PRESTASI SANTRI')
            ->assertSee('Jejak')
            ->assertSee('Prestasi Santri')
            ->assertSee('Ikuti @smkalhikam')
            ->assertSee('https://www.instagram.com/smkalhikam/', false)
            ->assertSee('DOKUMENTASI &amp; LENSA', false)
            ->assertSee('Galeri <span class="text-emerald-700">Kegiatan Sekolah</span>', false)
            ->assertSee('Eksplorasi Semua Liputan')
            ->assertSee(route('showcase.index'), false)
            ->assertSee('x-data="{ activePhoto: null }"', false)
            ->assertSee('data-gallery-lightbox', false)
            ->assertSee(route('spmb.create'), false)
            ->assertSee(route('news.index', ['type' => 'announcement']), false);
    }

    public function test_homepage_falls_back_to_default_spmb_values_when_spmb_columns_are_null(): void
    {
        $this->seed();

        SchoolSetting::query()->update([
            'spmb_title' => null,
            'spmb_wave_1' => null,
            'spmb_wave_2' => null,
            'spmb_wave_3' => null,
            'spmb_requirements' => null,
            'spmb_form_url' => null,
            'spmb_service_hours' => null,
            'spmb_wa_1_name' => null,
            'spmb_wa_1_number' => null,
            'spmb_wa_2_name' => null,
            'spmb_wa_2_number' => null,
        ]);

        $defaults = SchoolSetting::spmbDefaults();

        $this->get('/')
            ->assertOk()
            ->assertSee($defaults['spmb_title'])
            ->assertSee('01 Nov 2026 – 31 Jan 2027')
            ->assertSee('02 Feb – 28 Apr 2027')
            ->assertSee('29 Apr – 01 Jun 2027')
            ->assertSee($defaults['spmb_requirements'])
            ->assertSee($defaults['spmb_form_url'])
            ->assertSee($defaults['spmb_service_hours'])
            ->assertSee('WA M Taufik H, S.Pd (0821-1787-2516)')
            ->assertSee('https://wa.me/6282117872516?text=', false)
            ->assertSee('WA Amelisa (0813-1862-7177)')
            ->assertSee('https://wa.me/6281318627177?text=', false);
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
        $expectedMapsUrl = 'https://maps.app.goo.gl/1DPRjrr88UPCS9GV9';
        $expectedEmbedUrl = 'https://maps.google.com/maps?q=-6.7582838,107.8840802&t=&z=17&ie=UTF8&iwloc=&output=embed';

        $this->get('/')
            ->assertOk()
            ->assertSee('Lokasi Sekolah')
            ->assertSee($setting->address)
            ->assertSee($setting->effectiveSpmbServiceHours())
            ->assertSee('Buka di Google Maps')
            ->assertSee('Lihat Peta di Google Maps')
            ->assertSee($expectedMapsUrl)
            ->assertSee('-6.7582838,107.8840802')
            ->assertSee($expectedEmbedUrl)
            ->assertSee('loading="lazy"', false)
            ->assertSee('referrerpolicy="no-referrer-when-downgrade"', false);

        $this->get('/profil')
            ->assertOk()
            ->assertSee('Lokasi Sekolah')
            ->assertSee($setting->address)
            ->assertSee('Buka di Google Maps')
            ->assertSee('Lihat Peta di Google Maps')
            ->assertSee($expectedMapsUrl)
            ->assertSee('-6.7582838,107.8840802')
            ->assertSee($expectedEmbedUrl)
            ->assertSee('loading="lazy"', false)
            ->assertSee('referrerpolicy="no-referrer-when-downgrade"', false);
    }

    public function test_google_maps_section_and_footer_link_are_hidden_when_address_is_empty(): void
    {
        $this->seed();
        $setting = SchoolSetting::current();
        $setting->update(['address' => '']);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Lokasi Sekolah')
            ->assertDontSee('Buka di Google Maps')
            ->assertDontSee('Lihat Peta di Google Maps')
            ->assertDontSee('https://maps.app.goo.gl/1DPRjrr88UPCS9GV9')
            ->assertDontSee('maps.google.com/maps');

        $this->get('/profil')
            ->assertOk()
            ->assertDontSee('Buka di Google Maps')
            ->assertDontSee('Lihat Peta di Google Maps')
            ->assertDontSee('https://maps.app.goo.gl/1DPRjrr88UPCS9GV9')
            ->assertDontSee('maps.google.com/maps');
    }

    public function test_homepage_renders_spmb_welcome_popup_with_dynamic_settings_and_registration_link(): void
    {
        $this->seed();

        $setting = SchoolSetting::current();
        $setting->update([
            'spmb_title' => 'SPMB Tahun Ajaran 2029-2030 • Pendaftaran Dibuka',
            'spmb_wave_1' => "10 Nov 2028 – 20 Jan 2029\nTes Seleksi: 25 Jan 2029",
            'spmb_wave_2' => "21 Jan – 30 Mar 2029\nTes Seleksi: 05 Apr 2029",
            'spmb_wave_3' => "01 Apr – 15 Jun 2029\nTes Seleksi: 20 Jun 2029",
            'spmb_requirements' => 'Fc. KK 2 lembar • Fc. Akta 2 lembar • Pas Foto 3x4.',
            'spmb_service_hours' => 'Senin – Sabtu 08.00 – 15.00 WIB',
            'spmb_wa_1_name' => 'Panitia Putra',
            'spmb_wa_1_number' => '0812-3456-7890',
            'spmb_wa_2_name' => 'Panitia Putri',
            'spmb_wa_2_number' => '0813-9876-5432',
        ]);

        $response = $this->get('/');
        $response->assertOk();

        $html = $response->getContent();
        $popupStart = strpos($html, 'data-spmb-welcome-modal');
        $this->assertNotFalse($popupStart, 'SPMB welcome popup modal markup should be present on homepage.');

        $popupMarkup = substr($html, $popupStart);

        $this->assertStringContainsString('role="dialog"', $popupMarkup);
        $this->assertStringContainsString('aria-modal="true"', $popupMarkup);
        $this->assertStringContainsString('x-cloak', $popupMarkup);
        $this->assertStringContainsString('smk_spmb_popup_dismissed', $popupMarkup);
        $this->assertStringContainsString('@keydown.escape.window', $popupMarkup);
        $this->assertStringContainsString('@click.self="close()"', $popupMarkup);
        $this->assertStringContainsString('SPMB Tahun Ajaran 2029-2030 • Pendaftaran Dibuka', $popupMarkup);
        $this->assertStringContainsString('Pendaftaran Murid Baru '.$setting->name, $popupMarkup);
        $this->assertStringContainsString('Gelombang 1', $popupMarkup);
        $this->assertStringContainsString('10 Nov 2028 – 20 Jan 2029', $popupMarkup);
        $this->assertStringContainsString('Gelombang 2', $popupMarkup);
        $this->assertStringContainsString('21 Jan – 30 Mar 2029', $popupMarkup);
        $this->assertStringContainsString('Gelombang 3', $popupMarkup);
        $this->assertStringContainsString('01 Apr – 15 Jun 2029', $popupMarkup);
        $this->assertStringContainsString('Fc. KK 2 lembar • Fc. Akta 2 lembar • Pas Foto 3x4.', $popupMarkup);
        $this->assertStringContainsString('Senin – Sabtu 08.00 – 15.00 WIB', $popupMarkup);
        $this->assertStringContainsString('Daftar Online Sekarang', $popupMarkup);
        $this->assertStringContainsString('href="'.route('spmb.create').'"', $popupMarkup);
        $this->assertStringContainsString('/spmb/daftar', $popupMarkup);
        $this->assertStringContainsString('Info Lengkap SPMB', $popupMarkup);
        $this->assertStringContainsString('href="#spmb"', $popupMarkup);
        $this->assertStringContainsString('Tutup', $popupMarkup);
        $this->assertStringContainsString('https://wa.me/6281234567890?text=', $popupMarkup);
        $this->assertStringContainsString('https://wa.me/6281398765432?text=', $popupMarkup);

        $this->get('/profil')
            ->assertOk()
            ->assertDontSee('data-spmb-welcome-modal');
    }

    public function test_homepage_gallery_displays_at_most_six_latest_activity_photos_in_bento_layout(): void
    {
        $this->seed();

        ActivityPhoto::create([
            'title' => 'Pekan Inovasi Santri 2026',
            'category' => 'Kejuruan',
            'activity_date' => '2026-12-01',
            'description' => 'Pameran proyek dan karya teknologi santri.',
            'image_path' => '/images/dummy/activity-1.svg',
        ]);

        ActivityPhoto::create([
            'title' => 'Wisuda Tahfidz Angkatan 2026',
            'category' => 'Keasramaan',
            'activity_date' => '2026-12-10',
            'description' => 'Prosesi wisuda tahfidz Al-Qur\'an santri.',
            'image_path' => '/images/dummy/achievement-1.svg',
        ]);

        $this->assertGreaterThan(6, ActivityPhoto::count());

        $response = $this->get('/');

        $response->assertOk()
            ->assertViewHas('activityPhotos', fn ($photos) => $photos->count() === 6)
            ->assertSee('DOKUMENTASI &amp; LENSA', false)
            ->assertSee('Eksplorasi Semua Liputan')
            ->assertSee('Wisuda Tahfidz Angkatan 2026')
            ->assertSee('Pekan Inovasi Santri 2026')
            ->assertSee('Seminar Penguatan Karakter Qur&#039;ani &amp; Kesiapan Industri', false)
            ->assertSee('Praktik Administrasi Digital &amp; Layanan Bisnis MPLB', false)
            ->assertSee('Praktikum Agribisnis Ternak &amp; Ekstrakurikuler Pramuka', false)
            ->assertSee('Sidang Laporan PKL, Fiber Optik &amp; IoT Smart Home', false)
            ->assertDontSee('Pembelajaran Kitab Kuning &amp; Majelis Simaan', false)
            ->assertDontSee('Tahfidz Al-Qur&#039;an &amp; Setoran Hafalan', false);

        $html = $response->getContent();
        $galleryStart = strpos($html, 'id="galeri"');
        $this->assertNotFalse($galleryStart, 'Gallery section #galeri should be present on homepage.');
        $galleryEnd = strpos($html, '</section>', $galleryStart);
        $this->assertNotFalse($galleryEnd);

        $galleryMarkup = substr($html, $galleryStart, $galleryEnd - $galleryStart);

        $this->assertSame(2, substr_count($galleryMarkup, 'lg:col-span-2'));
        $this->assertSame(4, substr_count($galleryMarkup, 'lg:col-span-1'));
        $this->assertStringContainsString('x-show="activePhoto !== null"', $galleryMarkup);
        $this->assertStringContainsString('@keydown.escape.window="activePhoto = null"', $galleryMarkup);
        $this->assertStringContainsString('bg-gradient-to-t from-slate-950/85 via-slate-950/30 to-transparent', $galleryMarkup);
    }

    public function test_homepage_achievements_bento_displays_at_most_seven_latest_achievements(): void
    {
        $this->seed();

        Achievement::create([
            'title' => 'Kejuaraan Lama Tahun 2024',
            'rank' => 'Juara 3',
            'level' => 'Provinsi',
            'year' => 2024,
            'recipient' => 'Santri Angkatan 2024',
            'description' => 'Prestasi tingkat provinsi tahun 2024.',
            'image_path' => null,
        ]);

        Achievement::create([
            'title' => 'Juara Nasional Robotika Santri 2026',
            'rank' => 'Juara 1 Nasional',
            'level' => 'Nasional',
            'year' => 2026,
            'recipient' => 'Tim Robotika PPLG',
            'description' => 'Meraih posisi pertama kategori inovasi robotika tingkat nasional.',
            'image_path' => null,
        ]);

        $this->assertGreaterThan(7, Achievement::count());

        $this->get('/')
            ->assertOk()
            ->assertViewHas('achievements', fn ($items) => $items->count() === 7 && $items->first()->title === 'Juara Nasional Robotika Santri 2026')
            ->assertSee('Jejak')
            ->assertSee('Prestasi Santri')
            ->assertSee('Juara Nasional Robotika Santri 2026')
            ->assertSee('Tim Robotika PPLG')
            ->assertSee('aspect-[4/5]', false)
            ->assertDontSee('Kejuaraan Lama Tahun 2024');
    }

    public function test_floating_whatsapp_widget_renders_on_public_pages_with_effective_contacts(): void
    {
        $this->seed();
        $contacts = SchoolSetting::current()->effectiveSpmbWaContacts();

        $this->assertCount(2, $contacts);

        foreach (['/', '/profil'] as $url) {
            $response = $this->get($url);
            $response->assertOk();

            $html = $response->getContent();
            $widgetStart = strpos($html, 'data-floating-whatsapp');
            $this->assertNotFalse($widgetStart, "Floating WhatsApp widget should render on {$url}.");

            $widgetEnd = strpos($html, 'data-spmb-welcome-modal', $widgetStart)
                ?: strpos($html, '</body>', $widgetStart);
            $this->assertNotFalse($widgetEnd);

            $widgetMarkup = substr($html, $widgetStart, $widgetEnd - $widgetStart);

            $this->assertStringContainsString('fixed bottom-5 right-5 z-40 print:hidden', $widgetMarkup);
            $this->assertStringContainsString('x-data="{ waOpen: false }"', $widgetMarkup);
            $this->assertStringContainsString('@click.outside="waOpen = false"', $widgetMarkup);
            $this->assertStringContainsString('@keydown.escape.window="waOpen = false"', $widgetMarkup);
            $this->assertStringContainsString('x-show="waOpen"', $widgetMarkup);
            $this->assertStringContainsString('aria-label="Chat WhatsApp Panitia SPMB"', $widgetMarkup);
            $this->assertStringContainsString('Chat Panitia', $widgetMarkup);

            foreach ($contacts as $contact) {
                $this->assertStringContainsString($contact['url'], $widgetMarkup);
                $this->assertStringContainsString($contact['name'], $widgetMarkup);
                $this->assertStringContainsString($contact['number'], $widgetMarkup);
            }
        }
    }

    public function test_floating_whatsapp_widget_renders_direct_link_when_single_contact_is_available(): void
    {
        $this->seed();
        $setting = SchoolSetting::current();
        $setting->update([
            'spmb_wa_1_name' => 'Panitia Utama',
            'spmb_wa_1_number' => '0812-0000-1111',
            'spmb_wa_2_number' => '-',
        ]);

        $contacts = $setting->fresh()->effectiveSpmbWaContacts();
        $this->assertCount(1, $contacts);

        $response = $this->get('/profil');
        $response->assertOk();

        $html = $response->getContent();
        $widgetStart = strpos($html, 'data-floating-whatsapp');
        $this->assertNotFalse($widgetStart);

        $widgetEnd = strpos($html, '</body>', $widgetStart);
        $this->assertNotFalse($widgetEnd);

        $widgetMarkup = substr($html, $widgetStart, $widgetEnd - $widgetStart);

        $this->assertStringContainsString('fixed bottom-5 right-5 z-40 print:hidden', $widgetMarkup);
        $this->assertStringContainsString('href="'.$contacts[0]['url'].'"', $widgetMarkup);
        $this->assertStringContainsString('aria-label="Chat WhatsApp Panitia SPMB"', $widgetMarkup);
        $this->assertStringContainsString('Chat Panitia', $widgetMarkup);
        $this->assertStringNotContainsString('x-data="{ waOpen: false }"', $widgetMarkup);
    }

    public function test_homepage_displays_active_industry_partners_and_testimonials_and_hides_inactive_ones(): void
    {
        $this->seed();

        IndustryPartner::create([
            'name' => 'PT. Mitra Aktif Nusantara',
            'sector' => 'Rekayasa Perangkat Lunak',
            'major_focus' => 'PPLG',
            'city' => 'Sumedang',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        IndustryPartner::create([
            'name' => 'PT. Mitra Nonaktif Rahasia',
            'sector' => 'Arsip Internal',
            'major_focus' => 'MPLB',
            'city' => 'Bandung',
            'sort_order' => 0,
            'is_active' => false,
        ]);

        Testimonial::create([
            'name' => 'Ahmad Zaki Pratama',
            'role' => 'Alumni PPLG 2025',
            'quote' => 'Pengalaman PKL dan pembinaan pesantren benar-benar membentuk kesiapan karier saya.',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        Testimonial::create([
            'name' => 'Testimoni Nonaktif Tersembunyi',
            'role' => 'Wali Santri',
            'quote' => 'Kutipan ini tidak boleh tampil di halaman publik.',
            'sort_order' => 0,
            'is_active' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertViewHas('industryPartners', fn ($partners) => $partners->count() <= 8 && $partners->every(fn ($p) => $p->is_active))
            ->assertViewHas('testimonials', fn ($items) => $items->count() === 3 && $items->every(fn ($t) => $t->is_active))
            ->assertSee('id="mitra"', false)
            ->assertSee('KEMITRAAN &amp; PRAKTIK INDUSTRI', false)
            ->assertSee('Industri &amp; DUDI', false)
            ->assertSee('Alumni &amp; Wali Santri', false)
            ->assertSee('PT. Mitra Aktif Nusantara')
            ->assertSee('Rekayasa Perangkat Lunak')
            ->assertSee('Ahmad Zaki Pratama')
            ->assertSee('Pengalaman PKL dan pembinaan pesantren benar-benar membentuk kesiapan karier saya.')
            ->assertDontSee('PT. Mitra Nonaktif Rahasia')
            ->assertDontSee('Testimoni Nonaktif Tersembunyi')
            ->assertDontSee('Kutipan ini tidak boleh tampil di halaman publik.');
    }

    public function test_homepage_hides_empty_partner_and_testimonial_subsections_gracefully(): void
    {
        $this->seed();

        IndustryPartner::query()->update(['is_active' => false]);

        $this->get('/')
            ->assertOk()
            ->assertSee('id="mitra"', false)
            ->assertDontSee('KEMITRAAN &amp; PRAKTIK INDUSTRI', false)
            ->assertSee('Alumni &amp; Wali Santri', false);

        Testimonial::query()->update(['is_active' => false]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('id="mitra"', false)
            ->assertDontSee('KEMITRAAN &amp; PRAKTIK INDUSTRI', false)
            ->assertDontSee('Alumni &amp; Wali Santri', false);
    }

    public function test_homepage_displays_hero_image_and_spmb_brochure_links_when_configured(): void
    {
        $this->seed();
        $setting = SchoolSetting::current();

        // Hidden when null
        $this->get('/')
            ->assertOk()
            ->assertDontSee('Unduh Brosur (PDF)')
            ->assertDontSee('alt="Foto Hero '.$setting->name.'"', false);

        // Shown when hero_image_path and spmb_brochure_path are set
        $setting->update([
            'hero_image_path' => '/uploads/settings/hero-kampus-test.webp',
            'spmb_brochure_path' => '/uploads/settings/spmb-brosur-test.pdf',
        ]);

        $heroUrl = asset('uploads/settings/hero-kampus-test.webp');
        $brochureUrl = asset('uploads/settings/spmb-brosur-test.pdf');

        $response = $this->get('/');
        $response->assertOk()
            ->assertSee('src="'.$heroUrl.'"', false)
            ->assertSee('alt="Foto Hero '.$setting->name.'"', false)
            ->assertSee('Unduh Brosur (PDF)');

        $html = $response->getContent();

        // Verify in #spmb banner
        $spmbStart = strpos($html, 'id="spmb"');
        $this->assertNotFalse($spmbStart);
        $spmbEnd = strpos($html, '</section>', $spmbStart);
        $this->assertNotFalse($spmbEnd);
        $spmbMarkup = substr($html, $spmbStart, $spmbEnd - $spmbStart);

        $this->assertStringContainsString('Unduh Brosur (PDF)', $spmbMarkup);
        $this->assertStringContainsString('href="'.$brochureUrl.'"', $spmbMarkup);
        $this->assertStringContainsString('target="_blank"', $spmbMarkup);
        $this->assertStringContainsString('download', $spmbMarkup);

        // Verify in SPMB welcome popup modal
        $popupStart = strpos($html, 'data-spmb-welcome-modal');
        $this->assertNotFalse($popupStart);
        $popupMarkup = substr($html, $popupStart);

        $this->assertStringContainsString('Unduh Brosur (PDF)', $popupMarkup);
        $this->assertStringContainsString('href="'.$brochureUrl.'"', $popupMarkup);
        $this->assertStringContainsString('target="_blank"', $popupMarkup);
        $this->assertStringContainsString('download', $popupMarkup);
    }
}
