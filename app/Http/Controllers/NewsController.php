<?php

namespace App\Http\Controllers;

use App\Models\NewsPost;
use App\Models\SchoolSetting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->string('type')->trim()->toString();
        $search = $request->string('q')->trim()->toString();

        $posts = NewsPost::published()
            ->when(in_array($type, ['news', 'announcement'], true), fn ($q) => $q->where('type', $type))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('public.news.index', [
            'schoolSetting' => SchoolSetting::current(),
            'posts' => $posts,
            'activeType' => $type,
            'search' => $search,
        ]);
    }

    public function show(string $slug): View
    {
        $post = NewsPost::published()
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedPosts = NewsPost::published()
            ->whereKeyNot($post->getKey())
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        return view('public.news.show', [
            'schoolSetting' => SchoolSetting::current(),
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ]);
    }
}
