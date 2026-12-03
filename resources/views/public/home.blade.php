@extends('layouts.app')

@section('title', $schoolSetting->name . ' — Beranda')
@section('meta_description', $schoolSetting->tagline)

@section('content')
    @php
        $yearsConsistent = max(1, (int) date('Y') - (int) ($schoolSetting->founded_year ?: 2012));
    @endphp

    <!-- Hero Parallax Futuristik -->
    <section class="relative overflow-hidden border-b border-slate-800/80 bg-[#060b18]">
        <!-- Parallax Background Layers -->
        <div
            data-parallax
            data-parallax-speed="0.18"
            data-parallax-mode="scroll"
            class="pointer-events-none absolute inset-0 bg-cyber-grid opacity-80"
            aria-hidden="true"
        ></div>
        <div
            data-parallax
            data-parallax-speed="-0.25"
            data-parallax-mode="scroll"
            class="pointer-events-none absolute -top-28 -left-24 h-96 w-96 rounded-full bg-cyan-500/20 blur-[110px]"
            aria-hidden="true"
        ></div>
        <div
            data-parallax
            data-parallax-speed="0.32"
            data-parallax-mode="scroll"
            class="pointer-events-none absolute top-24 -right-24 h-[28rem] w-[28rem] rounded-full bg-indigo-500/20 blur-[120px]"
            aria-hidden="true"
        ></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 sm:py-24 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 rounded-full border border-cyan-400/30 bg-cyan-500/10 px-4 py-1.5 text-xs font-mono uppercase tracking-wider text-cyan-300">
                    <span class="h-2 w-2 rounded-full bg-cyan-400"></span>
                    Berdiri Sejak {{ $schoolSetting->founded_year }} &bull; {{ $yearsConsistent }}+ Tahun Konsistensi Vokasi
                </div>

                <h1 class="mt-6 text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl">
                    {{ $schoolSetting->name }}
                    <span class="mt-2 block text-gradient-tech text-2xl sm:text-3xl lg:text-4xl font-bold">
                        {{ $schoolSetting->tagline }}
                    </span>
                </h1>

                <p class="mt-6 max-w-2xl text-base leading-relaxed text-slate-300 sm:text-lg">
                    {{ \Illuminate\Support\Str::limit($schoolSetting->history, 210) }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3.5">
                    <a
                        href="{{ $schoolSetting->cbt_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-cyan-500 to-indigo-500 px-5 py-3 text-sm font-bold text-slate-950 shadow-lg shadow-cyan-500/25 transition hover:brightness-110"
                    >
                        <span>Masuk Portal Ujian CBT</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                    <a
                        href="{{ $schoolSetting->elearning_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-xl border border-indigo-400/40 bg-indigo-500/15 px-5 py-3 text-sm font-semibold text-indigo-200 transition hover:bg-indigo-500/25"
                    >
                        Portal E-Learning
                    </a>
                    <a
                        href="{{ route('profile') }}"
                        class="inline-flex items-center gap-2 rounded-xl border border-slate-700 bg-slate-900/70 px-5 py-3 text-sm font-semibold text-slate-200 transition hover:border-cyan-400/50 hover:text-white"
                    >
                        Profil &amp; Jurusan
                    </a>
                </div>
            </div>

            <!-- Hero Visual Telemetry Card -->
            <div class="lg:col-span-5" data-parallax data-parallax-speed="-0.12" data-parallax-mode="scroll">
                <div class="glass-card rounded-2xl p-6 sm:p-7 relative overflow-hidden">
                    <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-rose-400"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                        </div>
                        <span class="font-mono text-xs text-cyan-400">alhikam://tech-ecosystem</span>
                    </div>

                    @if ($featuredMajor)
                        <div class="mt-5 flex items-center gap-4">
                            @if ($featuredMajor->image_path)
                                <img
                                    src="{{ $featuredMajor->image_path }}"
                                    alt="{{ $featuredMajor->name }}"
                                    class="h-16 w-16 rounded-xl border border-cyan-400/30 bg-slate-900/90 object-cover p-1"
                                >
                            @endif
                            <div>
                                <span class="inline-block rounded-md bg-cyan-500/15 px-2.5 py-0.5 font-mono text-xs font-semibold text-cyan-300">
                                    UNGGULAN &bull; {{ $featuredMajor->code }}
                                </span>
                                <h2 class="mt-1 text-lg font-bold text-white">{{ $featuredMajor->name }}</h2>
                            </div>
                        </div>
                        <p class="mt-4 text-sm leading-relaxed text-slate-300">
                            {{ $featuredMajor->summary }}
                        </p>
                    @endif

                    <div class="mt-6 grid grid-cols-2 gap-3 font-mono text-xs">
                        <div class="rounded-xl border border-slate-800 bg-slate-900/70 p-3">
                            <span class="text-slate-400">TAHUN BERDIRI</span>
                            <p class="mt-1 text-xl font-bold text-cyan-300">{{ $schoolSetting->founded_year }}</p>
                        </div>
                        <div class="rounded-xl border border-slate-800 bg-slate-900/70 p-3">
                            <span class="text-slate-400">PROGRAM KEAHLIAN</span>
                            <p class="mt-1 text-xl font-bold text-emerald-300">{{ $majors->count() }} Jurusan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistik Konsistensi Pendidikan -->
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="glass-card rounded-2xl p-5">
                <p class="font-mono text-xs uppercase tracking-wider text-cyan-400">Tahun Berdiri</p>
                <p class="mt-2 text-3xl font-extrabold text-white">{{ $schoolSetting->founded_year }}</p>
                <p class="mt-1 text-xs text-slate-400">Konsisten mencetak talenta vokasi</p>
            </div>
            <div class="glass-card rounded-2xl p-5">
                <p class="font-mono text-xs uppercase tracking-wider text-indigo-400">Konsistensi Pendidikan</p>
                <p class="mt-2 text-3xl font-extrabold text-white">{{ $yearsConsistent }}+ Tahun</p>
                <p class="mt-1 text-xs text-slate-400">Pengalaman kurikulum berbasis industri</p>
            </div>
            <div class="glass-card rounded-2xl p-5">
                <p class="font-mono text-xs uppercase tracking-wider text-emerald-400">Kompetensi Keahlian</p>
                <p class="mt-2 text-3xl font-extrabold text-white">{{ $majors->count() }} Jurusan</p>
                <p class="mt-1 text-xs text-slate-400">Fokus teknologi informasi &amp; kreatif</p>
            </div>
            <div class="glass-card rounded-2xl p-5">
                <p class="font-mono text-xs uppercase tracking-wider text-amber-400">Prestasi Terdata</p>
                <p class="mt-2 text-3xl font-extrabold text-white">{{ $achievements->count() }}+</p>
                <p class="mt-1 text-xs text-slate-400">Penghargaan tingkat kota hingga nasional</p>
            </div>
        </div>
    </section>

    <!-- Highlight Jurusan -->
    <section class="relative mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="font-mono text-xs uppercase tracking-widest text-cyan-400">Program Keahlian</p>
                <h2 class="mt-2 text-2xl font-extrabold text-white sm:text-3xl">
                    Jurusan Siap Kerja &amp; Industri Digital
                </h2>
            </div>
            <a href="{{ route('profile') }}" class="text-sm font-semibold text-cyan-300 hover:text-cyan-200">
                Lihat Detail Profil &amp; Jurusan &rarr;
            </a>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-3">
            @foreach ($majors as $major)
                <article
                    data-parallax
                    data-parallax-speed="{{ $loop->index === 1 ? '0.08' : '0.04' }}"
                    class="glass-card glass-card-hover rounded-2xl p-6 flex flex-col {{ $major->is_featured ? 'ring-1 ring-cyan-400/50' : '' }}"
                >
                    <div class="flex items-start justify-between gap-4">
                        <span class="rounded-lg border border-cyan-400/30 bg-cyan-500/10 px-3 py-1 font-mono text-xs font-bold text-cyan-300">
                            {{ $major->code }}
                        </span>
                        @if ($major->is_featured)
                            <span class="rounded-full bg-emerald-500/15 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-300">
                                Unggulan
                            </span>
                        @endif
                    </div>

                    @if ($major->image_path)
                        <div class="mt-4 overflow-hidden rounded-xl border border-slate-800 bg-slate-900/70">
                            <img src="{{ $major->image_path }}" alt="{{ $major->name }}" class="h-40 w-full object-cover">
                        </div>
                    @endif

                    <h3 class="mt-5 text-lg font-bold text-white">{{ $major->name }}</h3>
                    <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-400">{{ $major->summary }}</p>

                    @if ($major->career_prospects)
                        <div class="mt-4 flex flex-wrap gap-1.5 border-t border-slate-800/80 pt-4">
                            @foreach (array_slice(array_filter(array_map('trim', explode("\n", $major->career_prospects))), 0, 3) as $prospect)
                                <span class="rounded-md bg-slate-800/90 px-2 py-0.5 text-[11px] text-slate-300">
                                    {{ $prospect }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    </section>

    <!-- Sorotan Prestasi & Galeri Kegiatan -->
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-12">
            <!-- Prestasi -->
            <div class="lg:col-span-5">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="font-mono text-xs uppercase tracking-widest text-emerald-400">Hall of Fame</p>
                        <h2 class="mt-2 text-2xl font-extrabold text-white">Prestasi Siswa</h2>
                    </div>
                    <a href="{{ url('/prestasi') }}" class="text-sm font-semibold text-cyan-300 hover:text-cyan-200">
                        Semua &rarr;
                    </a>
                </div>

                <div class="mt-6 space-y-4">
                    @forelse ($achievements as $achievement)
                        <div class="glass-card glass-card-hover rounded-2xl p-4 flex items-start gap-4">
                            @if ($achievement->image_path)
                                <img
                                    src="{{ $achievement->image_path }}"
                                    alt="{{ $achievement->title }}"
                                    class="h-14 w-14 shrink-0 rounded-xl border border-slate-700 bg-slate-900 object-cover"
                                >
                            @endif
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    <span class="rounded-md bg-amber-500/15 px-2 py-0.5 font-semibold text-amber-300">
                                        {{ $achievement->rank }}
                                    </span>
                                    <span class="font-mono text-slate-400">
                                        {{ $achievement->level }} &bull; {{ $achievement->year }}
                                    </span>
                                </div>
                                <h3 class="mt-1.5 text-sm font-bold text-white">{{ $achievement->title }}</h3>
                                @if ($achievement->recipient)
                                    <p class="mt-1 text-xs text-cyan-300">{{ $achievement->recipient }}</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">Belum ada data prestasi.</p>
                    @endforelse
                </div>
            </div>

            <!-- Galeri Kegiatan -->
            <div class="lg:col-span-7">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="font-mono text-xs uppercase tracking-widest text-indigo-400">Dokumentasi</p>
                        <h2 class="mt-2 text-2xl font-extrabold text-white">Galeri Kegiatan</h2>
                    </div>
                    <a href="{{ url('/prestasi') }}" class="text-sm font-semibold text-cyan-300 hover:text-cyan-200">
                        Lihat Galeri &rarr;
                    </a>
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($activityPhotos as $photo)
                        <figure class="glass-card glass-card-hover overflow-hidden rounded-2xl">
                            @if ($photo->image_path)
                                <img
                                    src="{{ $photo->image_path }}"
                                    alt="{{ $photo->title }}"
                                    class="h-32 w-full object-cover"
                                >
                            @endif
                            <figcaption class="p-3.5">
                                <span class="font-mono text-[11px] uppercase tracking-wider text-cyan-400">
                                    {{ $photo->category }}
                                </span>
                                <p class="mt-1 line-clamp-2 text-xs font-semibold text-slate-200">
                                    {{ $photo->title }}
                                </p>
                            </figcaption>
                        </figure>
                    @empty
                        <p class="text-sm text-slate-400">Belum ada foto kegiatan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- Berita & Pengumuman Terbaru -->
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="font-mono text-xs uppercase tracking-widest text-cyan-400">Informasi Terkini</p>
                <h2 class="mt-2 text-2xl font-extrabold text-white sm:text-3xl">Berita &amp; Pengumuman</h2>
            </div>
            <a href="{{ url('/berita') }}" class="text-sm font-semibold text-cyan-300 hover:text-cyan-200">
                Semua Berita &rarr;
            </a>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-3">
            @forelse ($newsPosts as $post)
                <article class="glass-card glass-card-hover overflow-hidden rounded-2xl flex flex-col">
                    @if ($post->thumbnail_path)
                        <img src="{{ $post->thumbnail_path }}" alt="{{ $post->title }}" class="h-44 w-full object-cover">
                    @endif
                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="rounded-md px-2 py-0.5 font-mono uppercase {{ $post->type === 'announcement' ? 'bg-amber-500/15 text-amber-300' : 'bg-cyan-500/15 text-cyan-300' }}">
                                {{ $post->type === 'announcement' ? 'Pengumuman' : 'Berita' }}
                            </span>
                            @if ($post->published_at)
                                <time datetime="{{ $post->published_at->toDateString() }}" class="text-slate-400">
                                    {{ $post->published_at->format('d M Y') }}
                                </time>
                            @endif
                        </div>
                        <h3 class="mt-3 text-base font-bold text-white line-clamp-2">{{ $post->title }}</h3>
                        <p class="mt-2 flex-1 text-sm text-slate-400 line-clamp-3">{{ $post->excerpt }}</p>
                        <a
                            href="{{ url('/berita/' . $post->slug) }}"
                            class="mt-4 inline-flex items-center text-xs font-semibold text-cyan-300 hover:text-cyan-200"
                        >
                            Baca Selengkapnya &rarr;
                        </a>
                    </div>
                </article>
            @empty
                <p class="text-sm text-slate-400">Belum ada berita terbit.</p>
            @endforelse
        </div>
    </section>

    <!-- Cuplikan Profil Guru -->
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="font-mono text-xs uppercase tracking-widest text-indigo-400">Tenaga Pendidik</p>
                <h2 class="mt-2 text-2xl font-extrabold text-white sm:text-3xl">Tim Pengajar &amp; Pembimbing</h2>
            </div>
            <a href="{{ url('/guru') }}" class="text-sm font-semibold text-cyan-300 hover:text-cyan-200">
                Lihat Semua Guru &rarr;
            </a>
        </div>

        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($teachers as $teacher)
                <article class="glass-card glass-card-hover rounded-2xl p-5 text-center">
                    @if ($teacher->photo_path)
                        <img
                            src="{{ $teacher->photo_path }}"
                            alt="{{ $teacher->name }}"
                            class="mx-auto h-20 w-20 rounded-2xl border border-cyan-400/30 bg-slate-900 object-cover p-1"
                        >
                    @endif
                    <h3 class="mt-4 text-sm font-bold text-white">{{ $teacher->name }}</h3>
                    <p class="mt-1 text-xs font-semibold text-cyan-300">{{ $teacher->position }}</p>
                    <p class="mt-1 text-xs text-slate-400">{{ $teacher->subject }}</p>
                </article>
            @empty
                <p class="text-sm text-slate-400">Belum ada data guru.</p>
            @endforelse
        </div>
    </section>
@endsection
