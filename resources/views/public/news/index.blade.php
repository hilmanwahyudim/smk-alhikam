@extends('layouts.app')

@section('title', 'Berita & Pengumuman — ' . $schoolSetting->name)
@section('meta_description', 'Informasi resmi, info PPDB/SPMB, agenda akademik, serta kabar terbaru dari ' . $schoolSetting->name . '.')

@section('content')
    <section class="relative overflow-hidden border-b border-emerald-900/10 bg-gradient-to-b from-white via-emerald-50/35 to-[#f7faf8] py-14">
        <div class="pointer-events-none absolute inset-0 bg-cyber-grid opacity-65"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-widest text-emerald-700">Pusat Informasi</span>
            <h1 class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">Berita &amp; Pengumuman</h1>
            <p class="mt-3 max-w-2xl text-slate-600">
                Informasi resmi, info PPDB, agenda akademik, serta kabar terbaru dari {{ $schoolSetting->name }}.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <!-- Filter & Pencarian -->
        <div class="school-card flex flex-col gap-4 rounded-2xl p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap gap-2">
                <a
                    href="{{ route('news.index', $search !== '' ? ['q' => $search] : []) }}"
                    class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $activeType === '' ? 'bg-emerald-700 text-white shadow-sm' : 'border border-slate-300 bg-white text-slate-700 hover:border-emerald-500' }}"
                >
                    Semua
                </a>
                <a
                    href="{{ route('news.index', array_filter(['type' => 'news', 'q' => $search])) }}"
                    class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $activeType === 'news' ? 'bg-emerald-700 text-white shadow-sm' : 'border border-slate-300 bg-white text-slate-700 hover:border-emerald-500' }}"
                >
                    Berita
                </a>
                <a
                    href="{{ route('news.index', array_filter(['type' => 'announcement', 'q' => $search])) }}"
                    class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $activeType === 'announcement' ? 'bg-amber-600 text-white shadow-sm' : 'border border-slate-300 bg-white text-slate-700 hover:border-amber-500' }}"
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
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-emerald-600 focus:outline-none sm:w-64"
                >
                <button
                    type="submit"
                    class="rounded-xl bg-emerald-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-800"
                >
                    Cari
                </button>
            </form>
        </div>

        <!-- Grid Berita -->
        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($posts as $post)
                <article class="school-card school-card-hover overflow-hidden rounded-2xl flex flex-col">
                    @if ($post->thumbnail_path)
                        <img
                            src="{{ $post->thumbnail_path }}"
                            alt="{{ $post->title }}"
                            class="h-44 w-full object-cover border-b border-slate-200"
                        >
                    @else
                        <div class="flex h-44 w-full items-center justify-center border-b border-emerald-100 bg-gradient-to-br from-emerald-50 via-white to-amber-50">
                            <span class="font-mono text-xs font-bold uppercase tracking-widest text-emerald-700">
                                {{ $post->type === 'announcement' ? 'Pengumuman' : 'Berita Sekolah' }}
                            </span>
                        </div>
                    @endif
                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="rounded-full px-2.5 py-0.5 font-semibold {{ $post->type === 'announcement' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                {{ $post->type === 'announcement' ? 'Pengumuman' : 'Berita' }}
                            </span>
                            @if ($post->published_at)
                                <span class="font-mono text-slate-500">{{ $post->published_at->translatedFormat('d M Y') }}</span>
                            @endif
                        </div>
                        <h2 class="mt-3 text-lg font-bold text-slate-900">
                            <a href="{{ route('news.show', $post->slug) }}" class="hover:text-emerald-800 transition">
                                {{ $post->title }}
                            </a>
                        </h2>
                        <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-600">
                            {{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 120) }}
                        </p>
                        <a
                            href="{{ route('news.show', $post->slug) }}"
                            class="mt-5 inline-flex items-center text-sm font-semibold text-emerald-700 hover:text-emerald-900"
                        >
                            Baca selengkapnya &rarr;
                        </a>
                    </div>
                </article>
            @empty
                <div class="school-card col-span-full rounded-2xl p-8 text-center text-slate-500">
                    Tidak ada berita atau pengumuman yang sesuai.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    </section>
@endsection
