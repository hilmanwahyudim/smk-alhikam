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
        <div class="school-card flex flex-col gap-4 rounded-2xl p-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('news.index', $search !== '' ? ['q' => $search] : []) }}"
                    class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $activeType === '' ? 'bg-emerald-700 text-white shadow-sm' : 'border border-slate-300 bg-white text-slate-700 hover:border-emerald-500' }}"
                >
                    Semua
                </a>
                <a
                    href="{{ route('news.index', $search !== '' ? ['type' => 'news', 'q' => $search] : ['type' => 'news']) }}"
                    class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $activeType === 'news' ? 'bg-emerald-700 text-white shadow-sm' : 'border border-slate-300 bg-white text-slate-700 hover:border-emerald-500' }}"
                >
                    Berita
                </a>
                <a
                    href="{{ route('news.index', $search !== '' ? ['type' => 'announcement', 'q' => $search] : ['type' => 'announcement']) }}"
                    class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $activeType === 'announcement' ? 'bg-amber-600 text-white shadow-sm' : 'border border-slate-300 bg-white text-slate-700 hover:border-amber-500' }}"
                >
                    Pengumuman
                </a>
            </div>

            <form action="{{ route('news.index') }}" method="GET" class="flex w-full flex-wrap items-center gap-2 lg:w-auto lg:flex-nowrap">
                @if ($activeType !== '')
                    <input type="hidden" name="type" value="{{ $activeType }}">
                @endif
                <div class="relative flex-1 lg:w-72 lg:flex-initial">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                    </svg>
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari berita atau pengumuman..."
                        aria-label="Cari berita atau pengumuman"
                        class="w-full rounded-xl border border-slate-300 bg-white py-2 pl-10 pr-3.5 text-sm text-slate-900 placeholder-slate-400 transition focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/15"
                    >
                </div>
                <button
                    type="submit"
                    class="rounded-xl bg-emerald-700 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-emerald-900/15 transition hover:bg-emerald-800"
                >
                    Cari
                </button>
                @if ($search !== '')
                    <a
                        href="{{ route('news.index', $activeType ? ['type' => $activeType] : []) }}"
                        class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm font-semibold text-slate-700 transition hover:border-emerald-500 hover:text-emerald-800"
                    >
                        Reset
                    </a>
                @endif
            </form>
        </div>

        @if ($search !== '')
            <div class="mt-4 flex flex-wrap items-center justify-between gap-2 text-sm text-slate-600">
                <p>
                    Menampilkan <span class="font-semibold text-slate-900">{{ $posts->total() }}</span> hasil untuk kata kunci
                    <span class="font-semibold text-emerald-800">&ldquo;{{ $search }}&rdquo;</span>
                </p>
            </div>
        @endif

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
                <div class="school-card col-span-full rounded-2xl p-10 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                    </div>
                    <h2 class="mt-4 text-base font-bold text-slate-900">
                        @if ($search !== '')
                            Tidak ada hasil untuk &ldquo;{{ $search }}&rdquo;
                        @else
                            Belum ada berita atau pengumuman
                        @endif
                    </h2>
                    <p class="mx-auto mt-1.5 max-w-md text-sm text-slate-600">
                        @if ($search !== '')
                            Coba gunakan kata kunci yang lebih singkat atau reset pencarian untuk melihat seluruh kabar terbaru.
                        @else
                            Tidak ada berita atau pengumuman yang sesuai dengan filter saat ini.
                        @endif
                    </p>
                    @if ($search !== '' || $activeType !== '')
                        <div class="mt-5 flex flex-wrap justify-center gap-2">
                            @if ($search !== '')
                                <a
                                    href="{{ route('news.index', $activeType ? ['type' => $activeType] : []) }}"
                                    class="inline-flex items-center rounded-xl bg-emerald-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-800"
                                >
                                    Reset Pencarian
                                </a>
                            @endif
                            @if ($activeType !== '')
                                <a
                                    href="{{ route('news.index') }}"
                                    class="inline-flex items-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-emerald-500 hover:text-emerald-800"
                                >
                                    Lihat Semua Kategori
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    </section>
@endsection
