@extends('layouts.app')

@section('title', $schoolSetting->name . ' — Sekolah Vokasi Fokus PPLG')
@section('meta_description', $schoolSetting->tagline)

@section('content')
    @php
        $yearsConsistent = max(1, (int) date('Y') - (int) ($schoolSetting->founded_year ?: 2012));
        $primaryMajor = $featuredMajor ?? $majors->first();
        $careerList = $primaryMajor && $primaryMajor->career_prospects
            ? array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $primaryMajor->career_prospects)))
            : [];
    @endphp

    <!-- Hero Promosi Sekolah & PPDB -->
    <section class="relative overflow-hidden border-b border-slate-200 bg-gradient-to-b from-white via-sky-50/50 to-slate-50">
        <!-- Parallax Decorative Layers -->
        <div
            data-parallax
            data-parallax-speed="0.14"
            data-parallax-mode="scroll"
            class="pointer-events-none absolute inset-0 bg-cyber-grid opacity-70"
            aria-hidden="true"
        ></div>
        <div
            data-parallax
            data-parallax-speed="-0.2"
            data-parallax-mode="scroll"
            class="pointer-events-none absolute -top-24 -left-24 h-80 w-80 rounded-full bg-sky-200/50 blur-[90px]"
            aria-hidden="true"
        ></div>
        <div
            data-parallax
            data-parallax-speed="0.24"
            data-parallax-mode="scroll"
            class="pointer-events-none absolute top-16 -right-24 h-96 w-96 rounded-full bg-indigo-200/45 blur-[100px]"
            aria-hidden="true"
        ></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-14 sm:px-6 sm:py-20 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 rounded-full border border-sky-200 bg-sky-50 px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-sky-700">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    Berdiri Sejak {{ $schoolSetting->founded_year }} &bull; Fokus Keahlian PPLG
                </div>

                <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl lg:text-[3.25rem] lg:leading-[1.12]">
                    {{ $schoolSetting->name }}
                    <span class="mt-2 block text-gradient-tech text-2xl sm:text-3xl lg:text-4xl font-bold">
                        {{ $schoolSetting->tagline }}
                    </span>
                </h1>

                <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                    {{ \Illuminate\Support\Str::limit($schoolSetting->history, 220) }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3.5">
                    <a
                        href="#ppdb"
                        class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-sky-600 to-indigo-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-sky-600/20 transition hover:brightness-110"
                    >
                        <span>Info PPDB &amp; Pendaftaran</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                    <a
                        href="{{ route('profile') }}"
                        class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-6 py-3.5 text-sm font-semibold text-slate-800 shadow-sm transition hover:border-sky-400 hover:text-sky-700"
                    >
                        Kenali Jurusan PPLG
                    </a>
                    <a
                        href="{{ route('showcase.index') }}"
                        class="inline-flex items-center gap-1.5 px-2 py-2 text-sm font-semibold text-sky-700 hover:text-sky-800"
                    >
                        Lihat Prestasi Siswa &rarr;
                    </a>
                </div>
            </div>

            <!-- Kartu Fokus Jurusan Tunggal PPLG -->
            <div class="lg:col-span-5" data-parallax data-parallax-speed="-0.1" data-parallax-mode="scroll">
                <div class="glass-card rounded-3xl p-6 sm:p-7">
                    <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                        <span class="inline-flex items-center gap-2 rounded-full bg-sky-100 px-3 py-1 text-xs font-bold uppercase tracking-wider text-sky-800">
                            Program Keahlian Tunggal
                        </span>
                        <span class="font-mono text-xs font-semibold text-indigo-600">
                            {{ $primaryMajor?->code ?? 'PPLG' }}
                        </span>
                    </div>

                    @if ($primaryMajor)
                        <div class="mt-5 flex items-center gap-4">
                            @if ($primaryMajor->image_path)
                                <img
                                    src="{{ $primaryMajor->image_path }}"
                                    alt="{{ $primaryMajor->name }}"
                                    class="h-16 w-16 rounded-2xl border border-sky-200 bg-slate-900 object-cover p-1.5 shrink-0"
                                >
                            @endif
                            <div>
                                <h2 class="text-lg font-extrabold leading-snug text-slate-900">
                                    {{ $primaryMajor->name }}
                                </h2>
                                <p class="mt-0.5 text-xs font-medium text-slate-500">
                                    Kurikulum Vokasi Berbasis Proyek Industri
                                </p>
                            </div>
                        </div>

                        <p class="mt-4 text-sm leading-relaxed text-slate-600">
                            {{ $primaryMajor->summary }}
                        </p>

                        @if (count($careerList) > 0)
                            <div class="mt-4 flex flex-wrap gap-1.5">
                                @foreach (array_slice($careerList, 0, 4) as $career)
                                    <span class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-medium text-slate-700">
                                        {{ $career }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    @endif

                    <div class="mt-6 grid grid-cols-2 gap-3 border-t border-slate-200 pt-5">
                        <div class="rounded-2xl bg-sky-50/80 p-3.5">
                            <span class="text-xs font-semibold uppercase tracking-wider text-sky-700">Tahun Berdiri</span>
                            <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $schoolSetting->founded_year }}</p>
                        </div>
                        <div class="rounded-2xl bg-indigo-50/80 p-3.5">
                            <span class="text-xs font-semibold uppercase tracking-wider text-indigo-700">Fokus Jurusan</span>
                            <p class="mt-1 text-2xl font-extrabold text-slate-900">100% {{ $primaryMajor?->code ?? 'PPLG' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistik & Keunggulan Sekolah -->
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="school-card rounded-2xl p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-sky-600">Tahun Berdiri</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $schoolSetting->founded_year }}</p>
                <p class="mt-1 text-xs text-slate-500">Berpengalaman mendidik generasi vokasi</p>
            </div>
            <div class="school-card rounded-2xl p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-indigo-600">Konsistensi</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $yearsConsistent }}+ Tahun</p>
                <p class="mt-1 text-xs text-slate-500">Pembelajaran adaptif mengikuti industri</p>
            </div>
            <div class="school-card rounded-2xl p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-600">Fokus Jurusan</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $majors->count() }} Jurusan</p>
                <p class="mt-1 text-xs text-slate-500">Spesialis {{ $primaryMajor?->code ?? 'PPLG' }} tanpa terpecah fokus</p>
            </div>
            <div class="school-card rounded-2xl p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-amber-600">Prestasi Siswa</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $achievements->count() }}+</p>
                <p class="mt-1 text-xs text-slate-500">Capaian kompetisi tingkat kota hingga nasional</p>
            </div>
        </div>

        <!-- 3 Pilar Keunggulan -->
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            <div class="school-card school-card-hover rounded-2xl p-6">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-sky-100 font-bold text-sky-700">01</span>
                <h3 class="mt-4 text-lg font-bold text-slate-900">Fokus Penuh di Bidang PPLG</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Seluruh sumber daya lab, guru produktif, dan pendampingan diarahkan khusus mencetak talenta rekayasa perangkat lunak dan gim.
                </p>
            </div>
            <div class="school-card school-card-hover rounded-2xl p-6">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100 font-bold text-indigo-700">02</span>
                <h3 class="mt-4 text-lg font-bold text-slate-900">Karakter Islami &amp; Disiplin</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Memadukan kecakapan teknologi modern dengan pembinaan akhlak mulia, etos kerja amanah, dan budaya kolaborasi.
                </p>
            </div>
            <div class="school-card school-card-hover rounded-2xl p-6">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 font-bold text-emerald-700">03</span>
                <h3 class="mt-4 text-lg font-bold text-slate-900">Siap Kerja, Kuliah &amp; Berkarya</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Siswa lulus dengan portofolio proyek nyata, pengalaman praktik industri, serta kesiapan melanjutkan studi atau berkarier di dunia IT.
                </p>
            </div>
        </div>
    </section>

    <!-- Spotlight Jurusan PPLG -->
    @if ($primaryMajor)
        <section class="border-y border-slate-200 bg-white py-14">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid items-center gap-10 lg:grid-cols-12">
                    <div class="lg:col-span-7">
                        <span class="text-xs font-bold uppercase tracking-widest text-sky-600">Program Keahlian</span>
                        <h2 class="mt-2 text-2xl font-extrabold text-slate-900 sm:text-3xl">
                            {{ $primaryMajor->name }} ({{ $primaryMajor->code }})
                        </h2>
                        <p class="mt-4 text-base leading-relaxed text-slate-600">
                            {{ $primaryMajor->description }}
                        </p>
                        <div class="mt-6">
                            <a
                                href="{{ route('profile') }}"
                                class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-5 py-3 text-sm font-bold text-white transition hover:bg-sky-700"
                            >
                                Pelajari Profil &amp; Kurikulum Lengkap &rarr;
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <div class="rounded-3xl border border-sky-200 bg-gradient-to-br from-sky-50 to-indigo-50/70 p-6">
                            <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-900">
                                Prospek Karier Lulusan
                            </h3>
                            <ul class="mt-4 space-y-2.5 text-sm text-slate-700">
                                @forelse ($careerList as $career)
                                    <li class="flex items-center gap-2.5 rounded-xl bg-white/90 px-3.5 py-2.5 shadow-xs border border-slate-200/80">
                                        <span class="h-2 w-2 rounded-full bg-sky-600"></span>
                                        <span class="font-semibold">{{ $career }}</span>
                                    </li>
                                @empty
                                    <li class="text-slate-500">Software Developer, Web Engineer, UI/UX Designer.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Prestasi & Galeri Kegiatan -->
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-2">
            <!-- Prestasi -->
            <div>
                <div class="flex items-end justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-amber-600">Rekam Jejak</span>
                        <h2 class="mt-1 text-2xl font-extrabold text-slate-900">Prestasi Siswa</h2>
                    </div>
                    <a href="{{ route('showcase.index') }}" class="text-sm font-semibold text-sky-700 hover:text-sky-800">
                        Semua Prestasi &rarr;
                    </a>
                </div>
                <div class="mt-6 space-y-4">
                    @forelse ($achievements as $achievement)
                        <div class="school-card school-card-hover rounded-2xl p-5 flex items-start justify-between gap-4">
                            <div>
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    <span class="rounded-full bg-amber-100 px-2.5 py-0.5 font-semibold text-amber-800">
                                        {{ $achievement->level }}
                                    </span>
                                    <span class="font-mono text-slate-500">{{ $achievement->year }}</span>
                                </div>
                                <h3 class="mt-2 font-bold text-slate-900">{{ $achievement->title }}</h3>
                                <p class="mt-1 text-sm font-semibold text-sky-700">{{ $achievement->rank }}</p>
                                @if ($achievement->recipient)
                                    <p class="mt-1 text-xs text-slate-500">Peraih: {{ $achievement->recipient }}</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada data prestasi.</p>
                    @endforelse
                </div>
            </div>

            <!-- Galeri Kegiatan -->
            <div>
                <div class="flex items-end justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-sky-600">Aktivitas Sekolah</span>
                        <h2 class="mt-1 text-2xl font-extrabold text-slate-900">Galeri Kegiatan</h2>
                    </div>
                    <a href="{{ route('showcase.index') }}" class="text-sm font-semibold text-sky-700 hover:text-sky-800">
                        Lihat Galeri &rarr;
                    </a>
                </div>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    @forelse ($activityPhotos as $photo)
                        <a href="{{ route('showcase.index') }}" class="school-card school-card-hover overflow-hidden rounded-2xl group block">
                            <div class="relative h-36 overflow-hidden bg-slate-900">
                                <img
                                    src="{{ $photo->image_path }}"
                                    alt="{{ $photo->title }}"
                                    class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                >
                                <span class="absolute left-3 top-3 rounded-full bg-white/90 px-2.5 py-0.5 text-[11px] font-semibold text-slate-800 shadow-xs">
                                    {{ $photo->category }}
                                </span>
                            </div>
                            <div class="p-4">
                                <h3 class="text-sm font-bold text-slate-900 group-hover:text-sky-700 transition">
                                    {{ $photo->title }}
                                </h3>
                            </div>
                        </a>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada foto kegiatan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- Berita & Pengumuman Terbaru -->
    <section class="border-y border-slate-200 bg-white py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-sky-600">Pusat Informasi</span>
                    <h2 class="mt-1 text-2xl font-extrabold text-slate-900 sm:text-3xl">Berita &amp; Pengumuman</h2>
                </div>
                <a href="{{ route('news.index') }}" class="text-sm font-semibold text-sky-700 hover:text-sky-800">
                    Semua Berita &rarr;
                </a>
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-3">
                @forelse ($newsPosts as $post)
                    <article class="school-card school-card-hover rounded-2xl p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="rounded-full px-2.5 py-0.5 font-semibold {{ $post->type === 'announcement' ? 'bg-indigo-100 text-indigo-800' : 'bg-sky-100 text-sky-800' }}">
                                    {{ $post->type === 'announcement' ? 'Pengumuman' : 'Berita' }}
                                </span>
                                @if ($post->published_at)
                                    <span class="font-mono text-slate-500">{{ $post->published_at->translatedFormat('d M Y') }}</span>
                                @endif
                            </div>
                            <h3 class="mt-3 text-lg font-bold text-slate-900">
                                <a href="{{ route('news.show', $post->slug) }}" class="hover:text-sky-700 transition">
                                    {{ $post->title }}
                                </a>
                            </h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $post->excerpt }}</p>
                        </div>
                        <a
                            href="{{ route('news.show', $post->slug) }}"
                            class="mt-5 inline-flex items-center text-sm font-semibold text-sky-700 hover:text-sky-800"
                        >
                            Baca selengkapnya &rarr;
                        </a>
                    </article>
                @empty
                    <p class="text-sm text-slate-500">Belum ada berita terbit.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Cuplikan Profil Guru -->
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-indigo-600">Tenaga Pendidik</span>
                <h2 class="mt-1 text-2xl font-extrabold text-slate-900 sm:text-3xl">Guru &amp; Pembimbing</h2>
            </div>
            <a href="{{ route('teachers.index') }}" class="text-sm font-semibold text-sky-700 hover:text-sky-800">
                Lihat Semua Guru &rarr;
            </a>
        </div>

        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($teachers as $teacher)
                @php
                    $initials = collect(explode(' ', trim($teacher->name)))
                        ->filter()
                        ->take(2)
                        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                        ->implode('');
                @endphp
                <div class="school-card rounded-2xl p-5 flex items-center gap-4">
                    @if ($teacher->photo_path)
                        <img src="{{ $teacher->photo_path }}" alt="{{ $teacher->name }}" class="h-14 w-14 rounded-2xl border border-slate-200 object-cover bg-slate-100 shrink-0">
                    @else
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-100 to-indigo-100 font-mono text-base font-extrabold text-sky-800">
                            {{ $initials ?: 'GR' }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <h3 class="truncate font-bold text-slate-900">{{ $teacher->name }}</h3>
                        <p class="truncate text-xs font-semibold text-sky-700">{{ $teacher->position }}</p>
                        @if ($teacher->subject)
                            <p class="truncate text-xs text-slate-500">{{ $teacher->subject }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada data guru.</p>
            @endforelse
        </div>
    </section>

    <!-- Banner Ajakan PPDB & Kontak -->
    <section id="ppdb" class="mx-auto max-w-7xl px-4 pb-6 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-gradient-to-r from-sky-700 via-indigo-700 to-slate-900 p-8 sm:p-12 text-white shadow-xl">
            <div class="grid items-center gap-8 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <span class="inline-block rounded-full bg-white/15 px-3 py-1 text-xs font-bold uppercase tracking-wider text-sky-100">
                        Penerimaan Peserta Didik Baru (PPDB)
                    </span>
                    <h2 class="mt-3 text-2xl font-extrabold sm:text-3xl">
                        Siap Bergabung di Jurusan PPLG {{ $schoolSetting->name }}?
                    </h2>
                    <p class="mt-3 max-w-2xl text-sm leading-relaxed text-sky-100 sm:text-base">
                        Dapatkan informasi jadwal pendaftaran, syarat masuk, dan konsultasi langsung bersama panitia PPDB kami.
                    </p>
                    <div class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-xs text-sky-100">
                        @if ($schoolSetting->phone)
                            <span>Telp / Info: <strong>{{ $schoolSetting->phone }}</strong></span>
                        @endif
                        @if ($schoolSetting->email)
                            <span>Email: <strong>{{ $schoolSetting->email }}</strong></span>
                        @endif
                        @if ($schoolSetting->address)
                            <span>Alamat: <strong>{{ $schoolSetting->address }}</strong></span>
                        @endif
                    </div>
                </div>
                <div class="lg:col-span-4 flex flex-wrap gap-3 lg:justify-end">
                    <a
                        href="{{ route('news.index', ['type' => 'announcement']) }}"
                        class="inline-flex items-center justify-center rounded-xl bg-white px-5 py-3 text-sm font-bold text-slate-900 shadow-md transition hover:bg-sky-50"
                    >
                        Lihat Pengumuman PPDB
                    </a>
                    @if ($schoolSetting->email)
                        <a
                            href="mailto:{{ $schoolSetting->email }}"
                            class="inline-flex items-center justify-center rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20"
                        >
                            Hubungi Sekolah
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
