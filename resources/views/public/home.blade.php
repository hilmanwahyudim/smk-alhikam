@extends('layouts.app')

@section('title', $schoolSetting->name . ' — Sekolah Vokasi Berakhlak Mulia & Fokus PPLG')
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
    <section class="relative overflow-hidden border-b border-emerald-900/10 bg-gradient-to-b from-white via-emerald-50/45 to-[#f7faf8]">
        <!-- Parallax Decorative Layers -->
        <div
            data-parallax
            data-parallax-speed="0.14"
            data-parallax-mode="scroll"
            class="pointer-events-none absolute inset-0 bg-cyber-grid opacity-80"
            aria-hidden="true"
        ></div>
        <div
            data-parallax
            data-parallax-speed="-0.2"
            data-parallax-mode="scroll"
            class="pointer-events-none absolute -top-24 -left-24 h-80 w-80 rounded-full bg-emerald-200/45 blur-[90px]"
            aria-hidden="true"
        ></div>
        <div
            data-parallax
            data-parallax-speed="0.24"
            data-parallax-mode="scroll"
            class="pointer-events-none absolute top-16 -right-24 h-96 w-96 rounded-full bg-amber-100/60 blur-[100px]"
            aria-hidden="true"
        ></div>

        <div class="relative mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-4 py-12 sm:px-6 sm:py-18 lg:grid-cols-12 lg:px-8">
            <div class="min-w-0 lg:col-span-7">
                <div class="inline-flex max-w-full flex-wrap items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-emerald-800">
                    <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                    Berdiri Sejak {{ $schoolSetting->founded_year }} &bull; Berakhlak Mulia &amp; Fokus PPLG
                </div>

                <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl lg:text-[3.25rem] lg:leading-[1.12]">
                    {{ $schoolSetting->name }}
                    <span class="mt-2 block text-gradient-tech text-2xl sm:text-3xl lg:text-4xl font-bold">
                        {{ $schoolSetting->tagline }}
                    </span>
                </h1>

                <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                    {{ \Illuminate\Support\Str::words($schoolSetting->history, 28) }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3.5">
                    <a
                        href="#ppdb"
                        class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-700 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-900/20 transition hover:brightness-110"
                    >
                        <span>Info PPDB &amp; Pendaftaran</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                    <a
                        href="{{ route('profile') }}"
                        class="inline-flex items-center gap-2 rounded-xl border border-emerald-200 bg-white px-6 py-3.5 text-sm font-semibold text-emerald-900 shadow-sm transition hover:border-emerald-500 hover:bg-emerald-50/40"
                    >
                        Kenali Jurusan PPLG
                    </a>
                    <a
                        href="{{ route('showcase.index') }}"
                        class="inline-flex items-center gap-1.5 px-2 py-2 text-sm font-semibold text-emerald-700 hover:text-emerald-900"
                    >
                        Lihat Prestasi Siswa &rarr;
                    </a>
                </div>
            </div>

            <!-- Kartu Fokus Jurusan Tunggal PPLG + Pembinaan Karakter -->
            <div class="min-w-0 lg:col-span-5" data-parallax data-parallax-speed="-0.1" data-parallax-mode="scroll">
                <div class="glass-card rounded-3xl p-6 sm:p-7">
                    <div class="flex items-center justify-between border-b border-emerald-100 pb-4">
                        <span class="inline-flex items-center gap-2 rounded-full bg-emerald-100/80 px-3 py-1 text-xs font-bold uppercase tracking-wider text-emerald-900">
                            Program Keahlian Unggulan
                        </span>
                        <span class="rounded-lg bg-amber-100 px-2.5 py-0.5 font-mono text-xs font-bold text-amber-800">
                            {{ $primaryMajor?->code ?? 'PPLG' }}
                        </span>
                    </div>

                    @if ($primaryMajor)
                        <div class="mt-5 flex items-center gap-4">
                            @if ($primaryMajor->image_path)
                                <img
                                    src="{{ $primaryMajor->image_path }}"
                                    alt="{{ $primaryMajor->name }}"
                                    class="h-16 w-16 rounded-2xl border border-emerald-200 bg-emerald-950 object-cover p-1.5 shrink-0"
                                >
                            @endif
                            <div>
                                <h2 class="text-lg font-extrabold leading-snug text-slate-900">
                                    {{ $primaryMajor->name }}
                                </h2>
                                <p class="mt-0.5 text-xs font-medium text-emerald-700">
                                    Vokasi Berbasis Proyek Industri &amp; Adab Islami
                                </p>
                            </div>
                        </div>

                        <p class="mt-4 text-sm leading-relaxed text-slate-600">
                            {{ $primaryMajor->summary }}
                        </p>

                        @if (count($careerList) > 0)
                            <div class="mt-4 flex flex-wrap gap-1.5">
                                @foreach (array_slice($careerList, 0, 4) as $career)
                                    <span class="rounded-lg border border-emerald-100 bg-emerald-50/60 px-2.5 py-1 text-xs font-medium text-emerald-900">
                                        {{ $career }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    @endif

                    <div class="mt-6 grid grid-cols-2 gap-3 border-t border-emerald-100 pt-5">
                        <div class="rounded-2xl border border-emerald-100 bg-emerald-50/70 p-3.5">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-800">Pembinaan Karakter</span>
                            <p class="mt-1 text-sm font-bold text-slate-900">Adab, Disiplin &amp; Amanah</p>
                        </div>
                        <div class="rounded-2xl border border-amber-200/70 bg-amber-50/70 p-3.5">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-amber-800">Metode Belajar</span>
                            <p class="mt-1 text-sm font-bold text-slate-900">100% Praktik Proyek</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Data & Fakta + Informasi Untuk (Inspirasi UIN Jakarta, disesuaikan untuk SMK AL HIKAM) -->
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            <!-- Kiri: Data & Fakta Sekolah -->
            <div class="min-w-0 lg:col-span-7 flex flex-col">
                <div class="rounded-2xl bg-gradient-to-r from-emerald-800 to-teal-800 px-5 py-3 text-center shadow-sm">
                    <h2 class="text-sm font-extrabold uppercase tracking-wider text-white sm:text-base">
                        Data &amp; Fakta {{ $schoolSetting->name }}
                    </h2>
                </div>

                <div class="mt-4 grid flex-1 grid-cols-2 gap-3.5 sm:grid-cols-3">
                    <div class="school-card rounded-2xl border-t-2 border-t-emerald-600 p-4 sm:p-5">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Tahun Berdiri</p>
                        <p class="mt-2 text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ $schoolSetting->founded_year }}</p>
                        <p class="mt-1 text-xs text-slate-500">Mendidik generasi vokasi</p>
                    </div>
                    <div class="school-card rounded-2xl border-t-2 border-t-teal-600 p-4 sm:p-5">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-teal-700">Konsistensi</p>
                        <p class="mt-2 text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ $yearsConsistent }}+ Tahun</p>
                        <p class="mt-1 text-xs text-slate-500">Kurikulum adaptif industri</p>
                    </div>
                    <div class="school-card rounded-2xl border-t-2 border-t-emerald-700 p-4 sm:p-5">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-800">Fokus Jurusan</p>
                        <p class="mt-2 text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ $majors->count() }} Jurusan</p>
                        <p class="mt-1 text-xs text-slate-500">Spesialis {{ $primaryMajor?->code ?? 'PPLG' }}</p>
                    </div>
                    <div class="school-card rounded-2xl border-t-2 border-t-amber-500 p-4 sm:p-5">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Prestasi Siswa</p>
                        <p class="mt-2 text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ $achievements->count() }}+</p>
                        <p class="mt-1 text-xs text-slate-500">Kota hingga nasional</p>
                    </div>
                    <div class="school-card rounded-2xl border-t-2 border-t-emerald-600 p-4 sm:p-5">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Tenaga Pendidik</p>
                        <p class="mt-2 text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ $teachers->count() }}+</p>
                        <p class="mt-1 text-xs text-slate-500">Guru &amp; pembimbing aktif</p>
                    </div>
                    <div class="school-card rounded-2xl border-t-2 border-t-teal-600 p-4 sm:p-5">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-teal-700">Dokumentasi</p>
                        <p class="mt-2 text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ $activityPhotos->count() }}+</p>
                        <p class="mt-1 text-xs text-slate-500">Galeri praktik &amp; karya</p>
                    </div>
                </div>
            </div>

            <!-- Kanan: Informasi Untuk (Pintasan Per Peran) -->
            <div class="min-w-0 lg:col-span-5">
                <div class="rounded-2xl bg-gradient-to-r from-emerald-800 to-teal-800 px-5 py-3 text-center shadow-sm">
                    <h2 class="text-sm font-extrabold uppercase tracking-wider text-white sm:text-base">
                        Informasi Untuk
                    </h2>
                </div>

                @php
                    $audienceLinks = [
                        [
                            'label' => 'Calon Siswa (Info PPDB)',
                            'sub' => 'Jadwal, alur daftar & konsultasi jurusan PPLG',
                            'href' => '#ppdb',
                            'external' => false,
                        ],
                        [
                            'label' => 'Orang Tua / Wali Siswa',
                            'sub' => 'Profil sekolah, visi-misi islami & prospek lulusan',
                            'href' => route('profile'),
                            'external' => false,
                        ],
                        [
                            'label' => 'Siswa Aktif — Portal Ujian CBT',
                            'sub' => 'Akses langsung ujian berbasis komputer',
                            'href' => $schoolSetting->cbt_url,
                            'external' => true,
                        ],
                        [
                            'label' => 'Siswa Aktif — Portal E-Learning',
                            'sub' => 'Materi pelajaran, tugas & proyek kelas',
                            'href' => $schoolSetting->elearning_url,
                            'external' => true,
                        ],
                        [
                            'label' => 'Prestasi & Galeri Kegiatan',
                            'sub' => 'Capaian LKS, bootcamp & karya siswa PPLG',
                            'href' => route('showcase.index'),
                            'external' => false,
                        ],
                        [
                            'label' => 'Guru & Tenaga Pendidik',
                            'sub' => 'Profil pimpinan & pengajar produktif',
                            'href' => route('teachers.index'),
                            'external' => false,
                        ],
                        [
                            'label' => 'Pengumuman & Berita Resmi',
                            'sub' => 'Agenda akademik & kabar terbaru sekolah',
                            'href' => route('news.index'),
                            'external' => false,
                        ],
                    ];
                @endphp

                <div class="mt-4 space-y-2.5">
                    @foreach ($audienceLinks as $item)
                        <a
                            href="{{ $item['href'] }}"
                            @if ($item['external']) target="_blank" rel="noopener noreferrer" @endif
                            class="school-card school-card-hover group flex items-center gap-3.5 rounded-xl px-4 py-3"
                        >
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 transition group-hover:bg-emerald-700 group-hover:text-white">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </span>
                            <div class="min-w-0 flex-1 border-l border-emerald-100 pl-3.5">
                                <p class="truncate text-sm font-bold text-slate-900 group-hover:text-emerald-800 transition">
                                    {{ $item['label'] }}
                                </p>
                                <p class="truncate text-xs text-slate-500">
                                    {{ $item['sub'] }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- 3 Pilar Keunggulan -->
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            <div class="school-card school-card-hover rounded-2xl p-6">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 font-bold text-emerald-800">01</span>
                <h3 class="mt-4 text-lg font-bold text-slate-900">Fokus Penuh di Bidang PPLG</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Seluruh sumber daya lab, guru produktif, dan pendampingan diarahkan khusus mencetak talenta rekayasa perangkat lunak dan gim.
                </p>
            </div>
            <div class="school-card school-card-hover rounded-2xl p-6">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 font-bold text-amber-800">02</span>
                <h3 class="mt-4 text-lg font-bold text-slate-900">Karakter Islami &amp; Disiplin</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Memadukan kecakapan teknologi modern dengan pembinaan akhlak mulia, etos kerja amanah, dan budaya kolaborasi.
                </p>
            </div>
            <div class="school-card school-card-hover rounded-2xl p-6">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-teal-100 font-bold text-teal-800">03</span>
                <h3 class="mt-4 text-lg font-bold text-slate-900">Siap Kerja, Kuliah &amp; Berkarya</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Siswa lulus dengan portofolio proyek nyata, pengalaman praktik industri, serta kesiapan melanjutkan studi atau berkarier di dunia IT.
                </p>
            </div>
        </div>
    </section>

    <!-- Spotlight Jurusan PPLG -->
    @if ($primaryMajor)
        <section class="border-y border-emerald-900/10 bg-white py-14">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                    <div class="min-w-0 lg:col-span-7">
                        <span class="text-xs font-bold uppercase tracking-widest text-emerald-700">Program Keahlian</span>
                        <h2 class="mt-2 text-2xl font-extrabold text-slate-900 sm:text-3xl">
                            {{ $primaryMajor->name }} ({{ $primaryMajor->code }})
                        </h2>
                        <p class="mt-4 text-base leading-relaxed text-slate-600">
                            {{ $primaryMajor->description }}
                        </p>
                        <div class="mt-6">
                            <a
                                href="{{ route('profile') }}"
                                class="inline-flex items-center gap-2 rounded-xl bg-emerald-900 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-700"
                            >
                                Pelajari Profil &amp; Kurikulum Lengkap &rarr;
                            </a>
                        </div>
                    </div>

                    <div class="min-w-0 lg:col-span-5">
                        <div class="rounded-3xl border border-emerald-200 bg-gradient-to-br from-emerald-50/80 to-amber-50/50 p-6">
                            <h3 class="text-sm font-extrabold uppercase tracking-wider text-emerald-950">
                                Prospek Karier Lulusan
                            </h3>
                            <ul class="mt-4 space-y-2.5 text-sm text-slate-700">
                                @forelse ($careerList as $career)
                                    <li class="flex items-center gap-2.5 rounded-xl border border-emerald-100 bg-white/95 px-3.5 py-2.5 shadow-xs">
                                        <span class="h-2 w-2 rounded-full bg-emerald-600"></span>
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
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-2">
            <!-- Prestasi -->
            <div class="min-w-0">
                <div class="flex items-end justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-amber-700">Rekam Jejak</span>
                        <h2 class="mt-1 text-2xl font-extrabold text-slate-900">Prestasi Siswa</h2>
                    </div>
                    <a href="{{ route('showcase.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-900">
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
                                <p class="mt-1 text-sm font-semibold text-emerald-700">{{ $achievement->rank }}</p>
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
            <div class="min-w-0">
                <div class="flex items-end justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-emerald-700">Aktivitas Sekolah</span>
                        <h2 class="mt-1 text-2xl font-extrabold text-slate-900">Galeri Kegiatan</h2>
                    </div>
                    <a href="{{ route('showcase.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-900">
                        Lihat Galeri &rarr;
                    </a>
                </div>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    @forelse ($activityPhotos as $photo)
                        <a href="{{ route('showcase.index') }}" class="school-card school-card-hover overflow-hidden rounded-2xl group block">
                            <div class="relative h-36 overflow-hidden bg-emerald-950">
                                <img
                                    src="{{ $photo->image_path }}"
                                    alt="{{ $photo->title }}"
                                    class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                >
                                <span class="absolute left-3 top-3 rounded-full bg-white/95 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-950 shadow-xs">
                                    {{ $photo->category }}
                                </span>
                            </div>
                            <div class="p-4">
                                <h3 class="text-sm font-bold text-slate-900 group-hover:text-emerald-800 transition">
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
    <section class="border-y border-emerald-900/10 bg-white py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-emerald-700">Pusat Informasi</span>
                    <h2 class="mt-1 text-2xl font-extrabold text-slate-900 sm:text-3xl">Berita &amp; Pengumuman</h2>
                </div>
                <a href="{{ route('news.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-900">
                    Semua Berita &rarr;
                </a>
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-3">
                @forelse ($newsPosts as $post)
                    <article class="school-card school-card-hover rounded-2xl p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="rounded-full px-2.5 py-0.5 font-semibold {{ $post->type === 'announcement' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                    {{ $post->type === 'announcement' ? 'Pengumuman' : 'Berita' }}
                                </span>
                                @if ($post->published_at)
                                    <span class="font-mono text-slate-500">{{ $post->published_at->translatedFormat('d M Y') }}</span>
                                @endif
                            </div>
                            <h3 class="mt-3 text-lg font-bold text-slate-900">
                                <a href="{{ route('news.show', $post->slug) }}" class="hover:text-emerald-800 transition">
                                    {{ $post->title }}
                                </a>
                            </h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $post->excerpt }}</p>
                        </div>
                        <a
                            href="{{ route('news.show', $post->slug) }}"
                            class="mt-5 inline-flex items-center text-sm font-semibold text-emerald-700 hover:text-emerald-900"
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
                <span class="text-xs font-bold uppercase tracking-widest text-teal-700">Tenaga Pendidik</span>
                <h2 class="mt-1 text-2xl font-extrabold text-slate-900 sm:text-3xl">Guru &amp; Pembimbing</h2>
            </div>
            <a href="{{ route('teachers.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-900">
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
                        <img src="{{ $teacher->photo_path }}" alt="{{ $teacher->name }}" class="h-14 w-14 rounded-2xl border border-emerald-100 object-cover bg-slate-100 shrink-0">
                    @else
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-100 to-teal-100 font-mono text-base font-extrabold text-emerald-900">
                            {{ $initials ?: 'GR' }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <h3 class="truncate font-bold text-slate-900">{{ $teacher->name }}</h3>
                        <p class="truncate text-xs font-semibold text-emerald-700">{{ $teacher->position }}</p>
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
    @php
        $waDigits = preg_replace('/\D+/', '', (string) $schoolSetting->phone);
        if (str_starts_with($waDigits, '0')) {
            $waDigits = '62' . substr($waDigits, 1);
        }
        $waUrl = $waDigits !== ''
            ? 'https://wa.me/' . $waDigits . '?text=' . rawurlencode('Assalamualaikum, saya ingin bertanya informasi PPDB Jurusan PPLG ' . $schoolSetting->name . '.')
            : null;
    @endphp
    <section id="ppdb" class="mx-auto max-w-7xl px-4 pb-6 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-900 p-8 sm:p-12 text-white shadow-xl">
            <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-amber-400/15 blur-3xl" aria-hidden="true"></div>
            <div class="relative grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
                <div class="min-w-0 lg:col-span-8">
                    <span class="inline-block rounded-full border border-amber-300/30 bg-amber-400/15 px-3 py-1 text-xs font-bold uppercase tracking-wider text-amber-200">
                        Penerimaan Peserta Didik Baru (PPDB)
                    </span>
                    <h2 class="mt-3 text-2xl font-extrabold sm:text-3xl">
                        Siap Bergabung di Jurusan PPLG {{ $schoolSetting->name }}?
                    </h2>
                    <p class="mt-3 max-w-2xl text-sm leading-relaxed text-emerald-100 sm:text-base">
                        Dapatkan informasi jadwal pendaftaran, syarat masuk, dan konsultasi langsung bersama panitia PPDB kami.
                    </p>
                    <div class="mt-5 grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                        <div class="rounded-2xl border border-white/15 bg-white/10 px-3.5 py-2.5 text-xs">
                            <span class="font-bold text-amber-300">1. Konsultasi &amp; Daftar</span>
                            <p class="mt-0.5 text-emerald-100/90">Hubungi panitia atau lengkapi berkas awal</p>
                        </div>
                        <div class="rounded-2xl border border-white/15 bg-white/10 px-3.5 py-2.5 text-xs">
                            <span class="font-bold text-amber-300">2. Wawancara Minat</span>
                            <p class="mt-0.5 text-emerald-100/90">Pemetaan minat belajar PPLG &amp; adab</p>
                        </div>
                        <div class="rounded-2xl border border-white/15 bg-white/10 px-3.5 py-2.5 text-xs">
                            <span class="font-bold text-amber-300">3. Daftar Ulang</span>
                            <p class="mt-0.5 text-emerald-100/90">Penetapan kelas &amp; orientasi siswa baru</p>
                        </div>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-xs text-emerald-100/90">
                        @if ($schoolSetting->phone)
                            <span>Telp / Info: <strong class="text-white">{{ $schoolSetting->phone }}</strong></span>
                        @endif
                        @if ($schoolSetting->email)
                            <span>Email: <strong class="text-white">{{ $schoolSetting->email }}</strong></span>
                        @endif
                        @if ($schoolSetting->address)
                            <span>Alamat: <strong class="text-white">{{ $schoolSetting->address }}</strong></span>
                        @endif
                    </div>
                </div>
                <div class="min-w-0 lg:col-span-4 flex flex-wrap gap-3 lg:justify-end">
                    @if ($waUrl)
                        <a
                            href="{{ $waUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center rounded-xl bg-amber-400 px-5 py-3 text-sm font-bold text-emerald-950 shadow-md transition hover:bg-amber-300"
                        >
                            Chat WhatsApp PPDB
                        </a>
                    @endif
                    <a
                        href="{{ route('news.index', ['type' => 'announcement']) }}"
                        class="inline-flex items-center justify-center rounded-xl {{ $waUrl ? 'border border-white/30 bg-white/10 text-white hover:bg-white/20' : 'bg-amber-400 text-emerald-950 shadow-md hover:bg-amber-300' }} px-5 py-3 text-sm font-bold transition"
                    >
                        Lihat Pengumuman PPDB
                    </a>
                    @if ($schoolSetting->email)
                        <a
                            href="mailto:{{ $schoolSetting->email }}"
                            class="inline-flex items-center justify-center rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20"
                        >
                            Email Sekolah
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
