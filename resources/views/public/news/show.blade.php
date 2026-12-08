@extends('layouts.app')

@section('title', $post->title . ' — ' . $schoolSetting->name)
@section('meta_description', $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 150))
@section('og_type', 'article')
@if ($post->thumbnail_path)
    @section('og_image', url($post->thumbnail_path))
@endif

@section('content')
    <article class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
        <a href="{{ route('news.index') }}" class="inline-flex items-center text-sm font-semibold text-emerald-700 hover:text-emerald-900">
            &larr; Kembali ke Berita &amp; Pengumuman
        </a>

        <header class="mt-6">
            <div class="flex flex-wrap items-center gap-3 text-xs">
                <span class="rounded-full px-3 py-1 font-semibold {{ $post->type === 'announcement' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                    {{ $post->type === 'announcement' ? 'Pengumuman' : 'Berita' }}
                </span>
                @if ($post->published_at)
                    <span class="font-mono text-slate-500">
                        Diterbitkan {{ $post->published_at->translatedFormat('d F Y') }}
                    </span>
                @endif
            </div>

            <h1 class="mt-4 text-3xl font-extrabold leading-tight text-slate-900 sm:text-4xl">
                {{ $post->title }}
            </h1>

            @if ($post->excerpt)
                <p class="mt-4 text-lg text-slate-600">{{ $post->excerpt }}</p>
            @endif
        </header>

        @if ($post->thumbnail_path)
            <div class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white">
                <img src="{{ $post->thumbnail_path }}" alt="{{ $post->title }}" class="max-h-[460px] w-full object-cover">
            </div>
        @endif

        <div class="school-card mt-8 rounded-2xl p-6 sm:p-8 text-base leading-relaxed text-slate-700 space-y-4">
            {!! nl2br(e($post->content)) !!}
        </div>
    </article>

    @if ($relatedPosts->isNotEmpty())
        <section class="border-t border-emerald-900/10 bg-white py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 class="text-xl font-extrabold text-slate-900">Kabar Lainnya</h2>
                <div class="mt-6 grid gap-6 md:grid-cols-3">
                    @foreach ($relatedPosts as $related)
                        <a href="{{ route('news.show', $related->slug) }}" class="school-card school-card-hover rounded-2xl p-5 block">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">
                                {{ $related->type === 'announcement' ? 'Pengumuman' : 'Berita' }}
                            </span>
                            <h3 class="mt-2 font-bold text-slate-900">{{ $related->title }}</h3>
                            @if ($related->published_at)
                                <p class="mt-2 font-mono text-xs text-slate-500">{{ $related->published_at->translatedFormat('d M Y') }}</p>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
