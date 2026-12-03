@extends('layouts.app')

@section('title', 'Berita & Pengumuman — ' . $schoolSetting->name)

@section('content')
    <section class="relative overflow-hidden border-b border-slate-800/80 py-16">
        <div class="pointer-events-none absolute inset-0 bg-cyber-grid opacity-30"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="font-mono text-xs uppercase tracking-widest text-cyan-400">Information Portal</span>
            <h1 class="mt-2 text-3xl font-extrabold text-white sm:text-4xl">Berita &amp; Pengumuman</h1>
            <p class="mt-3 max-w-2xl text-slate-400">
                Informasi resmi, agenda akademik, serta kabar terbaru dari {{ $schoolSetting->name }}.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <!-- Filter & Pencarian -->
        <div class="glass-card flex flex-col gap-4 rounded-2xl p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap gap-2">
                <a
                    href="{{ route('news.index', $search !== '' ? ['q' => $search] : []) }}"
                    class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $activeType === '' ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-400/50' : 'border border-slate-700 bg-slate-900/70 text-slate-300 hover:border-cyan-400/40' }}"
                >
                    Semua
                </a>
                <a
                    href="{{ route('news.index', array_filter(['type' => 'news', 'q' => $search])) }}"
                    class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $activeType === 'news' ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-400/50' : 'border border-slate-700 bg-slate-900/70 text-slate-300 hover:border-cyan-400/40' }}"
                >
                    Berita
                </a>
                <a
                    href="{{ route('news.index', array_filter(['type' => 'announcement', 'q' => $search])) }}"
                    class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $activeType === 'announcement' ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-400/50' : 'border border-slate-700 bg-slate-900/70 text-slate-300 hover:border-indigo-400/40' }}"
                >
                    Pengumuman
                </a>
            </div>

            <form action="{{ route('news.index') }}" method="GET" class="flex w-full gap-2 sm:w-auto">
                @if (in_array($activeType, ['news', 'announcement'], true))
                    <input type="hidden" name="type" value="{{ $activeType }}">
                @endif
                <input
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari berita atau pengumuman..."
                    class="w-full rounded-xl border border-slate-700 bg-slate-900/90 px-3.5 py-2 text-sm text-white placeholder-slate-500 focus:border-cyan-400 focus:outline-none sm:w-64"
                >
                <button
                    type="submit"
                    class="rounded-xl border border-cyan-400/40 bg-cyan-500/15 px-4 py-2 text-sm font-semibold text-cyan-300 transition hover:bg-cyan-500/25"
                >
                    Cari
                </button>
            </form>
        </div>

        <!-- Grid Berita -->
        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($posts as $post)
                <article class="glass-card glass-card-hover overflow-hidden rounded-2xl flex flex-col">
                    @if ($post->thumbnail_path)
                        <img
                            src="{{ $post->thumbnail_path }}"
                            alt="{{ $post->title }}"
                            class="h-44 w-full object-cover border-b border-slate-800/80"
                        >
                    @else
                        <div class="flex h-44 w-full items-center justify-center border-b border-slate-800/80 bg-gradient-to-br from-cyan-500/15 via-slate-900 to-indigo-500/15">
                            <span class="font-mono text-xs uppercase tracking-widest text-cyan-300">
                                {{ $post->type === 'announcement' ? 'Pengumuman' : 'Berita Sekolah' }}
                            </span>
                        </div>
                    @endif
                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="rounded-full px-2.5 py-0.5 font-semibold {{ $post->type === 'announcement' ? 'border border-indigo-400/30 bg-indigo-500/10 text-indigo-300' : 'border border-cyan-400/30 bg-cyan-500/10 text-cyan-300' }}">
                                {{ $post->type === 'announcement' ? 'Pengumuman' : 'Berita' }}
                            </span>
                            @if ($post->published_at)
                                <span class="font-mono text-slate-400">{{ $post->published_at->translatedFormat('d M Y') }}</span>
                            @endif
                        </div>
                        <h2 class="mt-3 text-lg font-bold text-white">
                            <a href="{{ route('news.show', $post->slug) }}" class="hover:text-cyan-300 transition">
                                {{ $post->title }}
                            </a>
                        </h2>
                        <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-400">
                            {{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 120) }}
                        </p>
                        <a
                            href="{{ route('news.show', $post->slug) }}"
                            class="mt-4 inline-flex items-center text-sm font-semibold text-cyan-300 hover:text-cyan-200"
                        >
                            Baca selengkapnya &rarr;
                        </a>
                    </div>
                </article>
            @empty
                <div class="glass-card col-span-full rounded-2xl p-8 text-center text-slate-400">
                    Tidak ada berita atau pengumuman yang sesuai.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    </section>
@endsection
