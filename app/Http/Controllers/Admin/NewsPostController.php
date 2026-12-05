<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsPost;
use App\Support\GeneratesUniqueSlug;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsPostController extends Controller
{
    use GeneratesUniqueSlug;

    public function index(): View
    {
        return view('admin.news.index', [
            'posts' => NewsPost::query()->orderByDesc('published_at')->orderByDesc('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.news.create', [
            'post' => new NewsPost(['type' => 'news', 'status' => 'published']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePost($request);
        $validated['slug'] = $this->makeUniqueSlug(NewsPost::class, $validated['title']);

        if ($validated['status'] === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail_path'] = ImageUploader::upload($request->file('thumbnail'), 'news');
        }

        unset($validated['thumbnail']);
        NewsPost::create($validated);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita/pengumuman berhasil ditambahkan.');
    }

    public function edit(NewsPost $news): View
    {
        return view('admin.news.edit', [
            'post' => $news,
        ]);
    }

    public function update(Request $request, NewsPost $news): RedirectResponse
    {
        $validated = $this->validatePost($request);
        $validated['slug'] = $this->makeUniqueSlug(NewsPost::class, $validated['title'], $news->id);

        if ($validated['status'] === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = $news->published_at ?? now();
        }

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail_path'] = ImageUploader::upload($request->file('thumbnail'), 'news', $news->thumbnail_path);
        }

        unset($validated['thumbnail']);
        $news->update($validated);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita/pengumuman berhasil diperbarui.');
    }

    public function destroy(NewsPost $news): RedirectResponse
    {
        ImageUploader::delete($news->thumbnail_path);
        $news->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita/pengumuman berhasil dihapus.');
    }

    private function validatePost(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'type' => ['required', 'in:news,announcement'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
