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
            ->assertSee('<loc>'.route('spmb.create').'</loc>', false)
            ->assertSee('<loc>'.route('spmb.status').'</loc>', false)
            ->assertSee('<loc>'.route('news.show', $published->slug).'</loc>', false)
            ->assertSee('<lastmod>', false)
            ->assertDontSee($draft->slug);

        $this->assertStringStartsWith('<'.'?xml version="1.0" encoding="UTF-8"?'.">\n", $response->getContent());
        $this->assertNotFalse(simplexml_load_string($response->getContent()));
    }
}
