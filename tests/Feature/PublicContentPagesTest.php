<?php

namespace Tests\Feature;

use App\Models\NewsPost;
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

        $this->get('/prestasi-galeri')->assertOk();
        $this->get('/guru')->assertOk();
        $this->get('/berita?type=announcement')->assertOk();
        $this->get('/berita/' . $draft->slug)->assertNotFound();

        $published = NewsPost::published()->firstOrFail();
        $this->get('/berita/' . $published->slug)
            ->assertOk()
            ->assertSee($published->title);
    }
}
