<?php

namespace Tests\Feature;

use App\Models\NewsPost;
use App\Models\SchoolSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicContentPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_showcase_news_and_teachers_pages_render_and_filter_correctly(): void
    {
        $this->seed();

        $draft = NewsPost::create([
            'title' => 'Draft Rahasia',
            'slug' => 'draft-rahasia',
            'type' => 'news',
            'excerpt' => 'Ringkasan',
            'content' => 'Isi',
            'status' => 'draft',
        ]);

        $this->get('/prestasi-galeri')
            ->assertOk()
            ->assertSee('aspect-[4/5]', false);
        $this->get('/guru')->assertOk();
        $this->get('/berita?type=announcement')->assertOk();
        $this->get('/berita/'.$draft->slug)->assertNotFound();

        $published = NewsPost::published()->firstOrFail();
        $this->get('/berita/'.$published->slug)
            ->assertOk()
            ->assertSee($published->title);
    }

    public function test_opengraph_and_twitter_meta_tags_render_on_homepage_and_news_detail(): void
    {
        $this->seed();
        $setting = SchoolSetting::current();

        $this->get('/')
            ->assertOk()
            ->assertSee('<meta property="og:type" content="website">', false)
            ->assertSee('<meta property="og:site_name" content="'.e($setting->name).'">', false)
            ->assertSee('<meta property="og:title" content="'.e($setting->name.' — Panji Tekno Karya • Program Wajib Mondok').'">', false)
            ->assertSee('<meta property="og:description" content="'.e($setting->tagline).'">', false)
            ->assertSee('<meta property="og:url" content="'.url('/').'">', false)
            ->assertSee('<meta property="og:image" content="'.url($setting->logo_path).'">', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false);

        $postWithThumb = NewsPost::create([
            'title' => 'Pendaftaran SPMB Gelombang 1',
            'slug' => 'pendaftaran-spmb-gelombang-1',
            'type' => 'announcement',
            'excerpt' => 'Informasi resmi pendaftaran peserta didik baru SMK Plus Al-Hikam.',
            'content' => 'Konten lengkap informasi SPMB gelombang pertama.',
            'thumbnail_path' => '/images/dummy/news-1.svg',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->get('/berita/'.$postWithThumb->slug)
            ->assertOk()
            ->assertSee('<meta property="og:type" content="article">', false)
            ->assertSee('<meta property="og:title" content="'.e($postWithThumb->title.' — '.$setting->name).'">', false)
            ->assertSee('<meta property="og:description" content="'.e($postWithThumb->excerpt).'">', false)
            ->assertSee('<meta property="og:url" content="'.route('news.show', $postWithThumb->slug).'">', false)
            ->assertSee('<meta property="og:image" content="'.url($postWithThumb->thumbnail_path).'">', false);

        $postWithoutThumb = NewsPost::create([
            'title' => 'Pengumuman Libur Semester',
            'slug' => 'pengumuman-libur-semester',
            'type' => 'announcement',
            'excerpt' => 'Jadwal libur akhir semester genap.',
            'content' => 'Detail jadwal libur akhir semester.',
            'thumbnail_path' => null,
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->get('/berita/'.$postWithoutThumb->slug)
            ->assertOk()
            ->assertSee('<meta property="og:type" content="article">', false)
            ->assertSee('<meta property="og:image" content="'.url($setting->logo_path).'">', false);
    }

    public function test_sitemap_xml_lists_public_pages_and_published_news_only(): void
    {
        $this->seed();

        $draft = NewsPost::create([
            'title' => 'Draft Tidak Boleh Muncul',
            'slug' => 'draft-tidak-boleh-muncul',
            'type' => 'news',
            'excerpt' => 'Ringkasan draft',
            'content' => 'Isi draft',
            'status' => 'draft',
        ]);

        $published = NewsPost::published()->firstOrFail();

        $response = $this->get('/sitemap.xml');

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', false)
            ->assertSee('<loc>'.route('home').'</loc>', false)
            ->assertSee('<loc>'.route('profile').'</loc>', false)
            ->assertSee('<loc>'.route('academic').'</loc>', false)
            ->assertSee('<loc>'.route('showcase.index').'</loc>', false)
            ->assertSee('<loc>'.route('works.index').'</loc>', false)
            ->assertSee('<loc>'.route('news.index').'</loc>', false)
            ->assertSee('<loc>'.route('teachers.index').'</loc>', false)
            ->assertSee('<loc>'.route('contact.create').'</loc>', false)
            ->assertSee('<loc>'.route('spmb.create').'</loc>', false)
            ->assertSee('<loc>'.route('spmb.status').'</loc>', false)
            ->assertSee('<loc>'.route('news.show', $published->slug).'</loc>', false)
            ->assertSee('<lastmod>', false)
            ->assertDontSee($draft->slug);

        $this->assertStringStartsWith('<'.'?xml version="1.0" encoding="UTF-8"?'.">\n", $response->getContent());
        $this->assertNotFalse(simplexml_load_string($response->getContent()));
    }

    public function test_news_index_filters_published_posts_by_search_query(): void
    {
        $this->seed();

        $matchingTitle = NewsPost::create([
            'title' => 'Workshop Robotika Nasional Al-Hikam',
            'slug' => 'workshop-robotika-nasional-al-hikam',
            'type' => 'news',
            'excerpt' => 'Pelatihan perakitan robot berbasis mikrokontroler.',
            'content' => 'Siswa jurusan TKJ mengikuti pelatihan intensif di laboratorium.',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $matchingContent = NewsPost::create([
            'title' => 'Kunjungan Industri Semester Genap',
            'slug' => 'kunjungan-industri-semester-genap',
            'type' => 'news',
            'excerpt' => 'Agenda tahunan pengenalan dunia kerja.',
            'content' => 'Peserta melihat langsung lini otomasi dan robotika modern.',
            'status' => 'published',
            'published_at' => now()->subHour(),
        ]);

        $nonMatching = NewsPost::create([
            'title' => 'Lomba Kaligrafi Santri Putra',
            'slug' => 'lomba-kaligrafi-santri-putra',
            'type' => 'news',
            'excerpt' => 'Kompetisi seni tulis Arab antar kelas.',
            'content' => 'Kegiatan berlangsung di aula pondok pesantren.',
            'status' => 'published',
            'published_at' => now()->subHours(2),
        ]);

        $draftMatching = NewsPost::create([
            'title' => 'Draft Robotika Rahasia',
            'slug' => 'draft-robotika-rahasia',
            'type' => 'news',
            'excerpt' => 'Belum dipublikasikan.',
            'content' => 'Konten robotika yang masih berstatus draft.',
            'status' => 'draft',
        ]);

        $this->get('/berita?q=Robotika')
            ->assertOk()
            ->assertSee($matchingTitle->title)
            ->assertSee($matchingContent->title)
            ->assertDontSee($nonMatching->title)
            ->assertDontSee($draftMatching->title)
            ->assertSee('value="Robotika"', false)
            ->assertSee('Reset');
    }

    public function test_news_index_combines_type_filter_and_search_query(): void
    {
        $this->seed();

        $matchingAnnouncement = NewsPost::create([
            'title' => 'Pengumuman Beasiswa Prestasi Tahfidz',
            'slug' => 'pengumuman-beasiswa-prestasi-tahfidz',
            'type' => 'announcement',
            'excerpt' => 'Syarat dan jadwal pengajuan beasiswa semester baru.',
            'content' => 'Informasi resmi panitia beasiswa SMK Plus Al-Hikam.',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $newsWithSameKeyword = NewsPost::create([
            'title' => 'Liputan Penerima Beasiswa Tahun Lalu',
            'slug' => 'liputan-penerima-beasiswa-tahun-lalu',
            'type' => 'news',
            'excerpt' => 'Cerita inspiratif siswa berprestasi.',
            'content' => 'Para penerima beasiswa berhasil menjuarai lomba tingkat provinsi.',
            'status' => 'published',
            'published_at' => now()->subHour(),
        ]);

        $otherAnnouncement = NewsPost::create([
            'title' => 'Pengumuman Jadwal Pembagian Rapor',
            'slug' => 'pengumuman-jadwal-pembagian-rapor',
            'type' => 'announcement',
            'excerpt' => 'Wali murid diundang hadir pada hari Sabtu.',
            'content' => 'Pengambilan rapor dilakukan di ruang kelas masing-masing.',
            'status' => 'published',
            'published_at' => now()->subHours(2),
        ]);

        $this->get('/berita?type=announcement&q=Beasiswa')
            ->assertOk()
            ->assertSee($matchingAnnouncement->title)
            ->assertDontSee($newsWithSameKeyword->title)
            ->assertDontSee($otherAnnouncement->title)
            ->assertSee('<input type="hidden" name="type" value="announcement">', false)
            ->assertSee(route('news.index', ['type' => 'announcement']), false);
    }

    public function test_news_show_renders_whatsapp_share_and_copy_link_buttons(): void
    {
        $this->seed();

        $post = NewsPost::create([
            'title' => 'Peluncuran Laboratorium Jaringan Fiber Optik',
            'slug' => 'peluncuran-laboratorium-jaringan-fiber-optik',
            'type' => 'news',
            'excerpt' => 'Fasilitas praktik terbaru bagi siswa TJKT.',
            'content' => 'SMK Plus Al-Hikam meresmikan laboratorium jaringan fiber optik modern.',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $postUrl = route('news.show', $post->slug);
        $expectedWhatsAppUrl = 'https://wa.me/?text='.rawurlencode($post->title.' — '.$postUrl);

        $this->get('/berita/'.$post->slug)
            ->assertOk()
            ->assertSee('href="'.$expectedWhatsAppUrl.'"', false)
            ->assertSee('Bagikan ke WhatsApp')
            ->assertSee('Salin Link')
            ->assertSee('Link Tersalin!')
            ->assertSee('data-copy-url="'.$postUrl.'"', false);
    }

    public function test_custom_404_error_page_renders_school_branded_content_and_ctas(): void
    {
        $this->seed();

        $this->get('/halaman-yang-tidak-ada-xyz')
            ->assertNotFound()
            ->assertSee('404 • HALAMAN TIDAK DITEMUKAN')
            ->assertSee('Halaman Tidak Ditemukan')
            ->assertSee('Kembali ke Beranda')
            ->assertSee('Pendaftaran SPMB')
            ->assertSee('Berita &amp; Pengumuman', false)
            ->assertSee('href="'.route('home').'"', false)
            ->assertSee('href="'.route('spmb.create').'"', false)
            ->assertSee('href="'.route('news.index').'"', false);
    }

    public function test_custom_500_error_view_renders_standalone_without_database_dependency(): void
    {
        $html = view('errors.500')->render();

        $this->assertStringContainsString('500 • Terjadi Gangguan Sementara', $html);
        $this->assertStringContainsString('Kembali ke Beranda', $html);
        $this->assertStringContainsString('href="/"', $html);
    }

    public function test_robots_txt_disallows_admin_and_declares_sitemap(): void
    {
        $robotsPath = public_path('robots.txt');

        $this->assertFileExists($robotsPath);

        $content = file_get_contents($robotsPath);

        $this->assertIsString($content);
        $this->assertStringContainsString('Disallow: /admin', $content);
        $this->assertStringContainsString('Sitemap: https://smk-alhikam.me/sitemap.xml', $content);
    }
}
