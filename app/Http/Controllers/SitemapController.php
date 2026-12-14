<?php

namespace App\Http\Controllers;

use App\Models\NewsPost;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $staticUrls = [
            ['loc' => route('home'), 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => route('profile'), 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('academic'), 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('showcase.index'), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => route('works.index'), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => route('news.index'), 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => route('teachers.index'), 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('contact.create'), 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('spmb.create'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('spmb.status'), 'changefreq' => 'weekly', 'priority' => '0.8'],
        ];

        $posts = NewsPost::published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get(['slug', 'published_at', 'updated_at']);

        $xml = '<'.'?xml version="1.0" encoding="UTF-8"?'.">\n".view('sitemap', [
            'staticUrls' => $staticUrls,
            'posts' => $posts,
        ])->render();

        return response($xml, 200)
            ->header('Content-Type', 'application/xml');
    }
}
