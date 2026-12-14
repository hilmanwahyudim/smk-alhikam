@extends('layouts.app')

@section('title', $schoolSetting->name . ' — Panji Tekno Karya • Program Wajib Mondok')
@section('meta_description', $schoolSetting->tagline)

@section('content')
    @php
        $yearsConsistent = max(1, (int) date('Y') - (int) ($schoolSetting->founded_year ?: 2016));
        $primaryMajor = $featuredMajor ?? $majors->first();
    @endphp

    <!-- Hero Promosi Sekolah & SPMB 2027-2028 -->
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

        <div class="relative mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-4 py-12 sm:px-6 sm:py-16 lg:grid-cols-12 lg:px-8">
            <div class="min-w-0 lg:col-span-7">
                <div class="inline-flex max-w-full flex-wrap items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-emerald-800">
                    <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                    Terakreditasi &ldquo;B&rdquo; &bull; NPSN 69955220 &bull; Program Wajib Mondok
                </div>

                <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl lg:text-[3.25rem] lg:leading-[1.12]">
                    {{ $schoolSetting->name }}
                    <span class="mt-2 block text-gradient-tech text-2xl sm:text-3xl lg:text-4xl font-bold">
                        PANJI TEKNO KARYA
                    </span>
                </h1>
                <p class="mt-2 text-sm font-bold uppercase tracking-wider text-emerald-800">
                    Pandai Mengaji &bull; Pandai Berteknologi &bull; Terampil Berkarya
                </p>

                <p class="mt-4 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                    {{ \Illuminate\Support\Str::words($schoolSetting->history, 32) }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3.5">
                    <a
                        href="#spmb"
                        class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-700 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-900/20 transition hover:brightness-110"
                    >
                        <span>SPMB 2027-2028 &amp; Syarat</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                    <a
                        href="#jurusan"
                        class="inline-flex items-center gap-2 rounded-xl border border-emerald-200 bg-white px-6 py-3.5 text-sm font-semibold text-emerald-900 shadow-sm transition hover:border-emerald-500 hover:bg-emerald-50/40"
                    >
                        3 Konsentrasi Keahlian
                    </a>
                    <a
                        href="{{ route('profile') }}"
                        class="inline-flex items-center gap-1.5 px-2 py-2 text-sm font-semibold text-emerald-700 hover:text-emerald-900"
                    >
                        Program Wajib Mondok &rarr;
                    </a>
                </div>
            </div>

            <!-- Kartu Ringkas Pesantren & 3 Konsentrasi Keahlian -->
            <div class="min-w-0 lg:col-span-5" data-parallax data-parallax-speed="-0.1" data-parallax-mode="scroll">
                <div class="glass-card rounded-3xl p-6 sm:p-7">
                    @if ($schoolSetting->hero_image_path)
                        <div class="mb-5 overflow-hidden rounded-2xl border border-emerald-100 bg-emerald-950/5 shadow-xs">
                            <img
                                src="{{ asset(ltrim($schoolSetting->hero_image_path, '/')) }}"
                                alt="Foto Hero {{ $schoolSetting->name }}"
                                class="aspect-[16/10] w-full object-cover"
                            >
                        </div>
                    @endif

                    <div class="flex items-center justify-between border-b border-emerald-100 pb-4">
                        <span class="inline-flex items-center gap-2 rounded-full bg-emerald-100/80 px-3 py-1 text-xs font-bold uppercase tracking-wider text-emerald-900">
                            Pendidikan Formal + Pesantren
                        </span>
                        <span class="rounded-lg bg-amber-100 px-2.5 py-0.5 font-mono text-xs font-bold text-amber-800">
                            SPMB 2027/2028
                        </span>
                    </div>

                    <div class="mt-5">
                        <h2 class="text-lg font-extrabold leading-snug text-slate-900">
                            Tahfidz Al-Qur&rsquo;an &amp; Kitab Kuning
                        </h2>
                        <p class="mt-1 text-xs font-medium text-emerald-700">
                            Didukung Buku 9 Cara Cepat Menghafal Al-Qur&rsquo;an karya KH. Sa&rsquo;dulloh, SQ.
                        </p>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            Seluruh santri menempati asrama Pondok Pesantren Al-Hikamussalafiyyah dengan pembinaan Tahfidz, Tahsin, Muroja&rsquo;ah, dan Kitab Kuning.
                        </p>
                    </div>

                    <div class="mt-5 border-t border-emerald-100 pt-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">3 Konsentrasi Keahlian</p>
                        <div class="mt-2.5 flex flex-wrap gap-1.5">
                            @foreach ($majors as $major)
                                <span class="rounded-lg border border-emerald-100 bg-emerald-50/70 px-2.5 py-1 text-xs font-semibold text-emerald-900">
                                    {{ $major->code }} &mdash; {{ $major->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-5 grid grid-cols-2 gap-3 border-t border-emerald-100 pt-4">
                        <div class="rounded-2xl border border-emerald-100 bg-emerald-50/70 p-3.5">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-800">Akreditasi</span>
                            <p class="mt-1 text-sm font-bold text-slate-900">Peringkat &ldquo;B&rdquo;</p>
                        </div>
                        <div class="rounded-2xl border border-amber-200/70 bg-amber-50/70 p-3.5">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-amber-800">Program Beasiswa</span>
                            <p class="mt-1 text-sm font-bold text-slate-900">Akademik, Tahfidz, Afirmasi</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5 Keunggulan SMK PLUS AL-HIKAM -->
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="text-center">
            <span class="text-xs font-bold uppercase tracking-widest text-emerald-700">Keunggulan Sekolah</span>
            <h2 class="mt-1 text-2xl font-extrabold text-slate-900 sm:text-3xl">5 Pilar Keunggulan {{ $schoolSetting->name }}</h2>
        </div>
        <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ([
                ['01', 'Tahfidz Al-Qur\'an', 'Pembelajaran hafalan terarah dengan Buku 9 Cara Cepat Menghafal Al-Qur\'an.'],
                ['02', 'Lingkungan Pesantren', 'Program Wajib Mondok di asrama Pondok Pesantren Al-Hikamussalafiyyah.'],
                ['03', 'Ilmu Dunia & Akhirat', 'Keseimbangan penguasaan kompetensi vokasi modern dan ilmu agama Islam.'],
                ['04', 'Kejuruan Kompetensi', '3 konsentrasi keahlian: PPLG, MPLB, dan Agribisnis Ternak.'],
                ['05', 'Pelatihan Berkala', 'Pembekalan kompetensi industri, PKL, dan pelatihan keahlian rutin.'],
            ] as [$num, $title, $desc])
                <div class="school-card school-card-hover rounded-2xl p-5">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100 font-bold text-sm text-emerald-800">{{ $num }}</span>
                    <h3 class="mt-3 text-base font-bold text-slate-900">{{ $title }}</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Berita & Pengumuman (2/3) + Informasi Untuk (1/3) -->
    <section class="border-t border-emerald-900/10 bg-white py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                <!-- Kiri (2/3): Berita & Pengumuman -->
                <div class="min-w-0 lg:col-span-8">
                    <div class="flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-emerald-700">Pusat Informasi</span>
                            <h2 class="mt-1 text-2xl font-extrabold text-slate-900 sm:text-3xl">Berita &amp; Pengumuman</h2>
                        </div>
                        <a href="{{ route('news.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-900">
                            Semua Berita &rarr;
                        </a>
                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
                        @forelse ($newsPosts as $post)
                            <article class="school-card school-card-hover rounded-2xl p-5 flex flex-col justify-between {{ $loop->first ? 'sm:col-span-2' : '' }}">
                                <div>
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="rounded-full px-2.5 py-0.5 font-semibold {{ $post->type === 'announcement' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                            {{ $post->type === 'announcement' ? 'Pengumuman' : 'Berita' }}
                                        </span>
                                        @if ($post->published_at)
                                            <span class="font-mono text-slate-500">{{ $post->published_at->translatedFormat('d M Y') }}</span>
                                        @endif
                                    </div>
                                    <h3 class="mt-3 text-base font-bold text-slate-900 sm:text-lg">
                                        <a href="{{ route('news.show', $post->slug) }}" class="hover:text-emerald-800 transition">
                                            {{ $post->title }}
                                        </a>
                                    </h3>
                                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $post->excerpt }}</p>
                                </div>
                                <a
                                    href="{{ route('news.show', $post->slug) }}"
                                    class="mt-4 inline-flex items-center text-sm font-semibold text-emerald-700 hover:text-emerald-900"
                                >
                                    Baca selengkapnya &rarr;
                                </a>
                            </article>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada berita terbit.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Kanan (1/3): Informasi Untuk -->
                <div class="min-w-0 lg:col-span-4">
                    <div class="rounded-2xl bg-gradient-to-r from-emerald-800 to-teal-800 px-5 py-3 text-center shadow-sm">
                        <h2 class="text-sm font-extrabold uppercase tracking-wider text-white sm:text-base">
                            Informasi Untuk
                        </h2>
                    </div>

                    @php
                        $audienceLinks = [
                            [
                                'label' => 'Calon Murid (SPMB 2027-2028)',
                                'sub' => 'Jadwal Gelombang 1–3 & syarat berkas',
                                'href' => '#spmb',
                                'external' => false,
                            ],
                            [
                                'label' => 'Orang Tua / Wali Santri',
                                'sub' => 'Data & fakta, visi-misi, Wajib Mondok',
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
                                'sub' => 'Materi pelajaran & pembelajaran digital',
                                'href' => $schoolSetting->elearning_url,
                                'external' => true,
                            ],
                            [
                                'label' => 'Prestasi & Galeri Kegiatan',
                                'sub' => 'OPLAIN, ISAO Nasional, PKL & Tahfidz',
                                'href' => route('showcase.index'),
                                'external' => false,
                            ],
                            [
                                'label' => 'Etalase Karya Siswa',
                                'sub' => 'Portofolio proyek PPLG, MPLB & Agribisnis Ternak',
                                'href' => route('works.index'),
                                'external' => false,
                            ],
                            [
                                'label' => 'Pimpinan, Ustadz & Guru',
                                'sub' => 'Pengasuh pesantren & guru kejuruan',
                                'href' => route('teachers.index'),
                                'external' => false,
                            ],
                        ];
                    @endphp

                    <div class="mt-4 space-y-2.5">
                        @foreach ($audienceLinks as $item)
                            <a
                                href="{{ $item['href'] }}"
                                @if ($item['external']) target="_blank" rel="noopener noreferrer" @endif
                                class="school-card school-card-hover group flex items-center gap-3 rounded-xl px-3.5 py-3"
                            >
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 transition group-hover:bg-emerald-700 group-hover:text-white">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </span>
                                <div class="min-w-0 flex-1 border-l border-emerald-100 pl-3">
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
        </div>
    </section>

    <!-- 3 Konsentrasi Keahlian -->
    @if ($majors->isNotEmpty())
        <section id="jurusan" class="border-y border-emerald-900/10 bg-white py-14">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-emerald-700">Konsentrasi Keahlian</span>
                        <h2 class="mt-1 text-2xl font-extrabold text-slate-900 sm:text-3xl">
                            3 Program Keahlian Pilihan
                        </h2>
                    </div>
                    <a href="{{ route('profile') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-900">
                        Kurikulum &amp; Keasramaan Lengkap &rarr;
                    </a>
                </div>

                <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
                    @foreach ($majors as $major)
                        @php
                            $careers = $major->career_prospects
                                ? array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $major->career_prospects)))
                                : [];
                        @endphp
                        <article class="school-card school-card-hover flex flex-col justify-between rounded-2xl p-6 {{ $major->is_featured ? 'ring-1 ring-emerald-300' : '' }}">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="rounded-lg bg-amber-100 px-3 py-1 font-mono text-xs font-bold text-amber-800">
                                        {{ $major->code }}
                                    </span>
                                    @if ($major->is_featured)
                                        <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-800">
                                            Unggulan
                                        </span>
                                    @endif
                                </div>
                                <h3 class="mt-4 text-lg font-extrabold text-slate-900">{{ $major->name }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $major->summary }}</p>

                                @if (count($careers) > 0)
                                    <div class="mt-4 flex flex-wrap gap-1.5">
                                        @foreach (array_slice($careers, 0, 3) as $career)
                                            <span class="rounded-md border border-emerald-100 bg-emerald-50/60 px-2 py-0.5 text-[11px] font-medium text-emerald-900">
                                                {{ $career }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <a href="{{ route('profile') }}" class="mt-5 inline-flex items-center text-sm font-semibold text-emerald-700 hover:text-emerald-900">
                                Detail kompetensi &rarr;
                            </a>
                        </article>
                    @endforeach
                </div>

                <!-- Ringkasan Beasiswa & Ekstrakurikuler -->
                <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <div class="rounded-2xl border border-amber-200/80 bg-amber-50/50 p-6">
                        <span class="text-xs font-bold uppercase tracking-wider text-amber-800">Program Beasiswa</span>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach (['Prestasi Akademik', 'Tahfidz Al-Qur\'an', 'Afirmasi Pendidikan'] as $beasiswa)
                                <span class="rounded-xl border border-amber-200 bg-white px-3.5 py-1.5 text-xs font-bold text-slate-800">
                                    {{ $beasiswa }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                    <div class="rounded-2xl border border-emerald-200/80 bg-emerald-50/50 p-6">
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-800">Ekstrakurikuler</span>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach (['Pramuka', 'Drumb Band', 'Jurnalistik', 'Kaligrafi', 'Pencak Silat', 'Multimedia', 'Tilawatil Qur\'an', 'Seni Marawis & Hadroh'] as $ekskul)
                                <span class="rounded-xl border border-emerald-200 bg-white px-3 py-1 text-xs font-semibold text-slate-700">
                                    {{ $ekskul }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Jejak Prestasi Santri (Bento Grid) -->
    @php
        $leadAchievement = $achievements->first();
        $gridAchievements = $achievements->skip(1)->take(6);
    @endphp
    <section id="prestasi" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div class="min-w-0 max-w-2xl">
                <div class="flex items-center gap-3">
                    <span class="inline-block h-0.5 w-6 shrink-0 bg-amber-500" aria-hidden="true"></span>
                    <span class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-800">
                        PRESTASI SANTRI
                    </span>
                </div>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                    Jejak <span class="text-emerald-700">Prestasi Santri</span>
                </h2>
                <p class="mt-2.5 text-sm leading-relaxed text-slate-600 sm:text-base">
                    Capaian membanggakan santri {{ $schoolSetting->name }} di ajang kompetisi akademik, keagamaan, olahraga, dan kejuruan.
                </p>
            </div>

            <a
                href="https://www.instagram.com/smkalhikam/"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex shrink-0 items-center justify-center gap-2 self-start rounded-full border border-emerald-200/90 bg-white px-5 py-2.5 text-sm font-semibold text-emerald-900 shadow-xs transition hover:border-emerald-500 hover:bg-emerald-50/50 sm:self-end"
            >
                <span>Ikuti @smkalhikam</span>
                <span aria-hidden="true">&#8599;</span>
            </a>
        </div>

        @if ($leadAchievement)
            <div class="mt-8 grid grid-cols-1 gap-5 lg:grid-cols-12">
                <!-- Featured Lead Card -->
                <article class="{{ $gridAchievements->isNotEmpty() ? 'lg:col-span-5' : 'lg:col-span-12' }} group flex flex-col overflow-hidden rounded-3xl border border-emerald-900/15 bg-emerald-950 shadow-lg shadow-emerald-950/10 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-emerald-950/15">
                    <div class="relative aspect-[4/5] w-full overflow-hidden bg-gradient-to-br from-emerald-900 via-emerald-950 to-teal-950 lg:aspect-auto lg:min-h-[420px] lg:flex-1">
                        @if ($leadAchievement->image_path)
                            <img
                                src="{{ $leadAchievement->image_path }}"
                                alt="{{ $leadAchievement->title }}"
                                class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105"
                            >
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-emerald-950 via-emerald-950/20 to-transparent" aria-hidden="true"></div>
                        @else
                            <div class="absolute inset-0 flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-emerald-900 via-emerald-950 to-teal-950 p-6 text-center">
                                <span class="inline-flex h-14 w-14 items-center justify-center rounded-2xl border border-amber-400/30 bg-amber-400/15 text-amber-300">
                                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 21h8m-4-4v4m-5.5-9.5a5.5 5.5 0 0011 0V5h-11v6.5zM6.5 6H4a1 1 0 00-1 1v1a3 3 0 003 3h.5M17.5 6H20a1 1 0 011 1v1a3 3 0 01-3 3h-.5" />
                                    </svg>
                                </span>
                                <span class="mt-3 font-mono text-xs font-bold uppercase tracking-widest text-amber-300/90">
                                    {{ $leadAchievement->level }} &bull; {{ $leadAchievement->year }}
                                </span>
                            </div>
                        @endif

                        @if ($leadAchievement->rank)
                            <span class="absolute left-5 top-5 inline-flex items-center gap-1.5 rounded-full bg-amber-400 px-3.5 py-1 text-xs font-bold text-emerald-950 shadow-md">
                                {{ $leadAchievement->rank }}
                            </span>
                        @endif
                    </div>

                    <div class="bg-emerald-950 p-6 text-white">
                        <div class="flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-wider">
                            <span class="text-amber-400">{{ $leadAchievement->level }}</span>
                            <span class="text-emerald-400/70" aria-hidden="true">&bull;</span>
                            <span class="font-mono text-emerald-300">{{ $leadAchievement->year }}</span>
                        </div>

                        <h3 class="mt-2.5 text-xl font-extrabold leading-snug text-white sm:text-2xl">
                            {{ $leadAchievement->title }}
                        </h3>

                        @if ($leadAchievement->description)
                            <p class="mt-2.5 text-sm leading-relaxed text-emerald-100/80">
                                {{ $leadAchievement->description }}
                            </p>
                        @endif

                        @if ($leadAchievement->recipient)
                            <p class="mt-4 flex items-center gap-2 border-t border-emerald-800/70 pt-3.5 text-xs font-medium text-emerald-200/90">
                                <span class="inline-block h-1.5 w-1.5 rounded-full bg-amber-400" aria-hidden="true"></span>
                                <span>Peraih: {{ $leadAchievement->recipient }}</span>
                            </p>
                        @endif
                    </div>
                </article>

                <!-- Remaining Achievements Grid (up to 6 cards) -->
                @if ($gridAchievements->isNotEmpty())
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3 lg:col-span-7">
                        @foreach ($gridAchievements as $achievement)
                            <article class="school-card school-card-hover group flex flex-col overflow-hidden rounded-2xl bg-white">
                                <div class="relative aspect-[4/5] w-full overflow-hidden bg-gradient-to-br from-amber-50 via-orange-50/70 to-emerald-50">
                                    @if ($achievement->image_path)
                                        <img
                                            src="{{ $achievement->image_path }}"
                                            alt="{{ $achievement->title }}"
                                            class="absolute inset-0 h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                        >
                                    @else
                                        <div class="flex aspect-[4/5] h-full w-full items-center justify-center bg-gradient-to-br from-amber-50 via-amber-100/50 to-emerald-50 p-4 text-center">
                                            <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-800/80">
                                                {{ $achievement->level }} {{ $achievement->year }}
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                <div class="flex flex-1 flex-col justify-between p-4">
                                    <div>
                                        <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-800">
                                            {{ $achievement->rank }}
                                        </span>
                                        <h3 class="mt-2.5 line-clamp-2 text-sm font-bold leading-snug text-slate-900 transition group-hover:text-emerald-800">
                                            {{ $achievement->title }}
                                        </h3>
                                    </div>

                                    <p class="mt-3 text-xs font-medium text-slate-500">
                                        {{ $achievement->level }} {{ $achievement->year }}
                                    </p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        @else
            <div class="school-card mt-8 rounded-2xl p-8 text-center text-sm text-slate-500">
                Belum ada data prestasi.
            </div>
        @endif
    </section>

    <!-- Galeri Kegiatan (Bento Mosaic & Lightbox) -->
    <section
        id="galeri"
        x-data="{ activePhoto: null }"
        class="border-y border-emerald-900/10 bg-white py-16"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div class="min-w-0 max-w-2xl">
                    <div class="flex items-center gap-3">
                        <span class="inline-block h-0.5 w-6 shrink-0 bg-amber-500" aria-hidden="true"></span>
                        <span class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-800">
                            DOKUMENTASI &amp; LENSA
                        </span>
                    </div>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        Galeri <span class="text-emerald-700">Kegiatan Sekolah</span>
                    </h2>
                    <p class="mt-2.5 text-sm leading-relaxed text-slate-600 sm:text-base">
                        Cuplikan dokumentasi kegiatan kejuruan, praktik industri, seminar, dan keseharian santri di {{ $schoolSetting->name }}.
                    </p>
                </div>

                <a
                    href="{{ route('showcase.index') }}"
                    class="inline-flex shrink-0 items-center justify-center gap-2 self-start rounded-full border border-emerald-200/90 bg-white px-5 py-2.5 text-sm font-semibold text-emerald-900 shadow-xs transition hover:border-emerald-500 hover:bg-emerald-50/50 sm:self-end"
                >
                    <span>Eksplorasi Semua Liputan</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($activityPhotos as $photo)
                    @php
                        $isWideCard = in_array($loop->index, [0, 5], true);
                        $photoDate = $photo->activity_date?->translatedFormat('d M Y') ?? $photo->category;
                        $photoPayload = [
                            'src' => $photo->image_path,
                            'title' => $photo->title,
                            'date' => $photoDate,
                            'category' => $photo->category,
                        ];
                    @endphp
                    <button
                        type="button"
                        @click="activePhoto = {{ \Illuminate\Support\Js::from($photoPayload) }}"
                        aria-label="Perbesar foto {{ $photo->title }}"
                        class="{{ $isWideCard ? 'lg:col-span-2' : 'lg:col-span-1' }} group relative block h-64 w-full cursor-pointer overflow-hidden rounded-2xl bg-emerald-950 text-left shadow-sm transition duration-300 hover:shadow-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600 focus-visible:ring-offset-2 sm:h-72"
                    >
                        <img
                            src="{{ $photo->image_path }}"
                            alt="{{ $photo->title }}"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                        >
                        <div
                            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/30 to-transparent"
                            aria-hidden="true"
                        ></div>
                        <span
                            class="pointer-events-none absolute right-3.5 top-3.5 inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/95 text-slate-700 shadow-sm transition duration-300 group-hover:scale-105 group-hover:bg-white group-hover:text-emerald-800"
                            aria-hidden="true"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                            </svg>
                        </span>
                        <div class="pointer-events-none absolute inset-x-0 bottom-0 p-4 sm:p-5">
                            <h3 class="line-clamp-2 text-sm font-bold uppercase tracking-wide text-white sm:text-base">
                                {{ $photo->title }}
                            </h3>
                            @if ($photoDate)
                                <p class="mt-1 text-xs text-slate-200/90">
                                    {{ $photoDate }}
                                </p>
                            @endif
                        </div>
                    </button>
                @empty
                    <div class="school-card col-span-full rounded-2xl p-8 text-center text-sm text-slate-500">
                        Belum ada foto kegiatan.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Lightbox Modal Galeri Kegiatan -->
        <template x-teleport="body">
            <div
                data-gallery-lightbox
                x-show="activePhoto !== null"
                x-cloak
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @keydown.escape.window="activePhoto = null"
                @click.self="activePhoto = null"
                role="dialog"
                aria-modal="true"
                aria-labelledby="gallery-lightbox-title"
                class="fixed inset-0 z-[75] flex items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm sm:p-6"
            >
                <div
                    x-show="activePhoto !== null"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                    x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                    class="relative w-full max-w-4xl overflow-hidden rounded-3xl border border-white/15 bg-slate-950 shadow-2xl"
                >
                    <button
                        type="button"
                        @click="activePhoto = null"
                        aria-label="Tutup pratinjau foto"
                        class="absolute right-4 top-4 z-10 inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-full bg-white/95 text-slate-800 shadow-md transition hover:bg-white hover:text-emerald-800"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <div class="flex max-h-[72vh] items-center justify-center bg-slate-900/90">
                        <img
                            :src="activePhoto?.src"
                            :alt="activePhoto?.title || ''"
                            class="max-h-[72vh] w-full object-contain"
                        >
                    </div>

                    <div class="flex flex-col gap-2 border-t border-white/10 bg-slate-950 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 sm:py-5">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span
                                    x-show="activePhoto?.category"
                                    x-text="activePhoto?.category"
                                    class="inline-flex items-center rounded-full bg-emerald-500/20 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-emerald-300"
                                ></span>
                                <span
                                    x-show="activePhoto?.date"
                                    x-text="activePhoto?.date"
                                    class="text-xs font-medium text-slate-300"
                                ></span>
                            </div>
                            <h3
                                id="gallery-lightbox-title"
                                x-text="activePhoto?.title"
                                class="mt-1.5 text-base font-bold text-white sm:text-lg"
                            ></h3>
                        </div>

                        <button
                            type="button"
                            @click="activePhoto = null"
                            class="inline-flex shrink-0 cursor-pointer items-center justify-center rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold text-white transition hover:bg-white/20"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </section>

    <!-- Cuplikan Profil Guru -->
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-teal-700">Tenaga Pendidik</span>
                <h2 class="mt-1 text-2xl font-extrabold text-slate-900 sm:text-3xl">Pimpinan &amp; Tenaga Pendidik</h2>
            </div>
            <a href="{{ route('teachers.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-900">
                Lihat Semua Guru &rarr;
            </a>
        </div>

        <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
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

    <!-- Mitra Industri (DUDI / Tempat PKL) & Testimoni Alumni & Wali Santri -->
    @if ($industryPartners->isNotEmpty() || $testimonials->isNotEmpty())
        <section id="mitra" class="relative mb-12 overflow-hidden border-y border-emerald-900/10 bg-white py-16">
            <div class="pointer-events-none absolute inset-0 bg-cyber-grid opacity-45" aria-hidden="true"></div>

            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                @if ($industryPartners->isNotEmpty())
                    <!-- Top Block: Mitra Industri & Tempat PKL -->
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                        <div class="min-w-0 max-w-2xl">
                            <div class="flex items-center gap-3">
                                <span class="inline-block h-0.5 w-6 shrink-0 bg-amber-500" aria-hidden="true"></span>
                                <span class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-800">
                                    KEMITRAAN &amp; PRAKTIK INDUSTRI
                                </span>
                            </div>
                            <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                                Mitra <span class="text-emerald-700">Industri &amp; DUDI</span>
                            </h2>
                            <p class="mt-2.5 text-sm leading-relaxed text-slate-600 sm:text-base">
                                Jejaring dunia usaha, dunia industri, dan instansi tempat Praktik Kerja Lapangan (PKL) santri PPLG, MPLB, dan Agribisnis Ternak.
                            </p>
                        </div>
                        <span class="inline-flex shrink-0 items-center gap-2 self-start rounded-full border border-emerald-200/90 bg-emerald-50/70 px-4 py-2 text-xs font-bold uppercase tracking-wider text-emerald-900 sm:self-end">
                            <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                            Mitra Industri &amp; Tempat PKL
                        </span>
                    </div>

                    <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($industryPartners as $partner)
                            @php
                                $partnerWords = collect(preg_split('/\s+/', trim($partner->name)) ?: [])
                                    ->map(fn ($word) => trim($word, ".,()"))
                                    ->filter(fn ($word) => $word !== '' && ! in_array(mb_strtoupper($word), ['PT', 'CV', 'UD', 'PD', 'KOPERASI', 'KANTOR'], true));
                                if ($partnerWords->isEmpty()) {
                                    $partnerWords = collect(preg_split('/\s+/', trim($partner->name)) ?: [])->filter();
                                }
                                $partnerInitials = $partnerWords
                                    ->take(2)
                                    ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
                                    ->implode('');
                            @endphp
                            <article class="school-card school-card-hover flex flex-col justify-between rounded-2xl p-5">
                                <div>
                                    <div class="flex items-start justify-between gap-3">
                                        @if ($partner->logo_path)
                                            <img
                                                src="{{ $partner->logo_path }}"
                                                alt="Logo {{ $partner->name }}"
                                                class="h-12 w-12 shrink-0 rounded-xl border border-emerald-100 bg-white object-contain p-1.5 shadow-2xs"
                                            >
                                        @else
                                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-emerald-200/80 bg-gradient-to-br from-emerald-100 via-emerald-50 to-teal-100 font-mono text-sm font-extrabold tracking-tight text-emerald-900">
                                                {{ $partnerInitials ?: 'MI' }}
                                            </div>
                                        @endif

                                        @if ($partner->major_focus)
                                            <span class="inline-flex items-center rounded-full border border-emerald-200/80 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-800">
                                                {{ $partner->major_focus }}
                                            </span>
                                        @endif
                                    </div>

                                    <h3 class="mt-4 text-sm font-extrabold leading-snug text-slate-900 sm:text-base">
                                        {{ $partner->name }}
                                    </h3>

                                    @if ($partner->sector)
                                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
                                            {{ $partner->sector }}
                                        </p>
                                    @endif
                                </div>

                                @if ($partner->city)
                                    <div class="mt-4 flex items-center gap-1.5 border-t border-emerald-100/80 pt-3 text-xs font-medium text-slate-500">
                                        <svg class="h-3.5 w-3.5 shrink-0 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span class="truncate">{{ $partner->city }}</span>
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @endif

                @if ($testimonials->isNotEmpty())
                    <!-- Bottom Block: Kata Alumni & Wali Santri -->
                    <div class="{{ $industryPartners->isNotEmpty() ? 'mt-14 border-t border-emerald-900/10 pt-12' : '' }}">
                        <div class="max-w-2xl">
                            <div class="flex items-center gap-3">
                                <span class="inline-block h-0.5 w-6 shrink-0 bg-amber-500" aria-hidden="true"></span>
                                <span class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-800">
                                    TESTIMONI &amp; KEPERCAYAAN
                                </span>
                            </div>
                            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                                Kata <span class="text-emerald-700">Alumni &amp; Wali Santri</span>
                            </h2>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600 sm:text-base">
                                Pengalaman nyata lulusan dan orang tua santri selama menempuh pendidikan vokasi serta kepesantrenan di {{ $schoolSetting->name }}.
                            </p>
                        </div>

                        <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
                            @foreach ($testimonials as $testimonial)
                                @php
                                    $authorInitials = collect(explode(' ', trim($testimonial->name)))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                                        ->implode('');
                                @endphp
                                <article class="school-card school-card-hover relative flex flex-col justify-between rounded-3xl p-6">
                                    <div>
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl border border-amber-200/80 bg-amber-50 text-amber-600" aria-hidden="true">
                                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M11.3 5.2C7.4 6.5 5 9.6 5 13.7c0 2.9 1.9 5.1 4.5 5.1 2.3 0 4-1.7 4-3.9 0-2.1-1.5-3.6-3.5-3.6-.5 0-1 .1-1.4.3.4-2 1.8-3.6 3.7-4.5l-1-1.9zm8.4 0c-3.9 1.3-6.3 4.4-6.3 8.5 0 2.9 1.9 5.1 4.5 5.1 2.3 0 4-1.7 4-3.9 0-2.1-1.5-3.6-3.5-3.6-.5 0-1 .1-1.4.3.4-2 1.8-3.6 3.7-4.5l-1-1.9z" />
                                                </svg>
                                            </span>
                                            <span class="h-1.5 w-8 rounded-full bg-gradient-to-r from-emerald-500/50 to-amber-400/50" aria-hidden="true"></span>
                                        </div>

                                        <blockquote class="mt-4 text-sm leading-relaxed text-slate-700">
                                            &ldquo;{{ $testimonial->quote }}&rdquo;
                                        </blockquote>
                                    </div>

                                    <div class="mt-6 flex items-center gap-3.5 border-t border-emerald-100/80 pt-4">
                                        @if ($testimonial->photo_path)
                                            <img
                                                src="{{ $testimonial->photo_path }}"
                                                alt="{{ $testimonial->name }}"
                                                class="h-11 w-11 shrink-0 rounded-2xl border border-emerald-100 bg-slate-100 object-cover"
                                            >
                                        @else
                                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-100 to-amber-100 font-mono text-xs font-extrabold text-emerald-900">
                                                {{ $authorInitials ?: 'AL' }}
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-bold text-slate-900">{{ $testimonial->name }}</p>
                                            <p class="truncate text-xs font-medium text-emerald-700">{{ $testimonial->role }}</p>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>
    @endif

    <!-- Banner SPMB Minimalis -->
    @php
        $spmbTitle = $schoolSetting->effectiveSpmbTitle();
        $spmbWaves = $schoolSetting->effectiveSpmbWaves();
        $spmbRequirements = $schoolSetting->effectiveSpmbRequirements();
        $spmbFormUrl = $schoolSetting->spmbValue('spmb_form_url');
        $spmbServiceHours = $schoolSetting->effectiveSpmbServiceHours();
        $spmbWaContacts = $schoolSetting->effectiveSpmbWaContacts();
    @endphp
    <section id="spmb" class="mx-auto max-w-7xl px-4 pb-6 sm:px-6 lg:px-8">
        <div
            id="ppdb"
            class="relative overflow-hidden rounded-3xl border border-emerald-900/10 bg-gradient-to-r from-emerald-50/80 via-[#f8faf7] to-amber-50/60 p-8 shadow-sm sm:p-12"
        >
            <div class="relative flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                <div class="min-w-0 max-w-2xl">
                    <div class="flex items-center gap-3">
                        <span class="inline-block h-0.5 w-6 shrink-0 bg-amber-500" aria-hidden="true"></span>
                        <span class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-800">
                            {{ $spmbTitle }}
                        </span>
                    </div>

                    <h2 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl lg:text-4xl lg:leading-[1.15]">
                        Siap Menjadi Bagian dari <span class="text-emerald-700">{{ $schoolSetting->name }}?</span>
                    </h2>

                    <p class="mt-3.5 text-sm leading-relaxed text-slate-600 sm:text-base">
                        Raih kompetensi keahlian PPLG, MPLB, dan Agribisnis Ternak yang berpadu dengan pembinaan pesantren di PP. Al-Hikamussalafiyyah Sumedang.
                    </p>

                    <p class="mt-3 inline-flex items-center gap-1.5 text-xs font-medium text-slate-500">
                        <svg class="h-3.5 w-3.5 shrink-0 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Pelayanan SPMB: <strong class="font-semibold text-slate-700">{{ $spmbServiceHours }}</strong></span>
                    </p>
                </div>

                <div class="flex shrink-0 flex-wrap items-center gap-3 lg:justify-end">
                    <a
                        href="{{ route('spmb.create') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-full bg-emerald-800 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-900/20 transition hover:bg-emerald-900"
                    >
                        <span>Info &amp; Daftar Sekarang</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                    @if ($schoolSetting->spmb_brochure_path)
                        <a
                            href="{{ asset(ltrim($schoolSetting->spmb_brochure_path, '/')) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            download
                            class="inline-flex items-center justify-center gap-2 rounded-full border border-amber-300 bg-amber-50 px-6 py-3.5 text-sm font-bold text-amber-900 shadow-xs transition hover:border-amber-400 hover:bg-amber-100"
                        >
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Unduh Brosur (PDF)</span>
                        </a>
                    @endif
                    <a
                        href="{{ route('spmb.status') }}"
                        class="inline-flex items-center justify-center gap-1.5 rounded-full border border-emerald-300 bg-white px-6 py-3.5 text-sm font-semibold text-emerald-900 shadow-xs transition hover:border-emerald-500 hover:bg-emerald-50"
                    >
                        Cek Status Pendaftaran
                    </a>
                    <a
                        href="{{ route('news.index', ['type' => 'announcement']) }}"
                        class="inline-flex items-center justify-center rounded-full border border-slate-200 bg-white px-6 py-3.5 text-sm font-semibold text-slate-800 shadow-xs transition hover:border-emerald-400 hover:text-emerald-900"
                    >
                        Lihat Kabar Terbaru
                    </a>
                </div>
            </div>
        </div>
    </section>

    @if ($schoolSetting->address)
        @php
            $mapsUrl = 'https://maps.app.goo.gl/1DPRjrr88UPCS9GV9';
            $mapsEmbedUrl = 'https://maps.google.com/maps?q=-6.7582838,107.8840802&t=&z=17&ie=UTF8&iwloc=&output=embed';
        @endphp
        <!-- Lokasi Sekolah -->
        <section id="lokasi" class="mx-auto max-w-7xl px-4 pt-12 pb-6 sm:px-6 lg:px-8">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-emerald-700">Lokasi Sekolah</p>
                <h2 class="mt-2 text-2xl font-extrabold text-slate-900 sm:text-3xl">
                    Kunjungi Kampus {{ $schoolSetting->name }}
                </h2>
            </div>

            <div class="school-card mt-6 overflow-hidden rounded-3xl p-6 sm:p-8">
                <div class="grid gap-8 lg:grid-cols-12 lg:items-stretch">
                    <div class="flex flex-col justify-between gap-6 lg:col-span-5">
                        <div class="space-y-5">
                            <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-bold uppercase tracking-wider text-emerald-800">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                Peta &amp; Akses Kampus
                            </span>

                            <div class="space-y-4">
                                <div class="flex items-start gap-3.5 rounded-2xl border border-emerald-100 bg-emerald-50/40 p-4">
                                    <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-800">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-800">Alamat Lengkap</p>
                                        <p class="mt-1 text-sm leading-relaxed text-slate-700">
                                            {{ $schoolSetting->address }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3.5 rounded-2xl border border-amber-200/70 bg-amber-50/50 p-4">
                                    <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-800">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-amber-800">Jam Pelayanan</p>
                                        <p class="mt-1 text-sm font-semibold text-slate-800">
                                            {{ $spmbServiceHours }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <a
                                href="{{ $mapsUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-700 px-5 py-3 text-sm font-bold text-white shadow-sm shadow-emerald-900/15 transition hover:brightness-110 sm:w-auto"
                            >
                                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>Buka di Google Maps</span>
                                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-7">
                        <div class="h-full overflow-hidden rounded-2xl border border-emerald-200/80 bg-emerald-50/40">
                            <iframe
                                src="{{ $mapsEmbedUrl }}"
                                title="Peta Lokasi {{ $schoolSetting->name }}"
                                class="h-72 w-full sm:h-80 lg:h-full lg:min-h-[340px]"
                                style="border: 0;"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                allowfullscreen
                            ></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @push('modals')
        <!-- SPMB Welcome Popup Modal -->
        <div
            data-spmb-welcome-modal
            x-data="{
                open: false,
                init() {
                    let dismissed = false;
                    try {
                        dismissed = sessionStorage.getItem('smk_spmb_popup_dismissed') === '1';
                    } catch (e) {}
                    if (!dismissed) {
                        this.open = true;
                        document.body.classList.add('overflow-hidden');
                    }
                },
                markDismissed() {
                    document.body.classList.remove('overflow-hidden');
                    try {
                        sessionStorage.setItem('smk_spmb_popup_dismissed', '1');
                    } catch (e) {}
                },
                close() {
                    this.open = false;
                    this.markDismissed();
                }
            }"
            x-show="open"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @keydown.escape.window="if (open) close()"
            @click.self="close()"
            role="dialog"
            aria-modal="true"
            aria-labelledby="spmb-welcome-modal-title"
            class="fixed inset-0 z-[70] flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm"
        >
            <div
                x-show="open"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                class="relative flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden rounded-3xl border border-emerald-900/15 bg-white shadow-2xl"
            >
                <!-- Header -->
                <div class="relative shrink-0 overflow-hidden bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-900 px-6 py-5 text-white sm:px-7">
                    <div class="pointer-events-none absolute -right-12 -top-12 h-40 w-40 rounded-full bg-amber-400/20 blur-2xl" aria-hidden="true"></div>
                    <div class="relative flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-300/35 bg-amber-400/20 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-amber-200">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-300"></span>
                                {{ $spmbTitle }}
                            </span>
                            <h2 id="spmb-welcome-modal-title" class="mt-2.5 text-xl font-extrabold leading-tight text-white sm:text-2xl">
                                Pendaftaran Murid Baru {{ $schoolSetting->name }}
                            </h2>
                            <p class="mt-1 text-xs text-emerald-100/90 sm:text-sm">
                                Pendidikan Vokasi Modern &bull; Program Wajib Mondok &bull; Terakreditasi &ldquo;B&rdquo;
                            </p>
                        </div>
                        <button
                            type="button"
                            @click="close()"
                            aria-label="Tutup popup SPMB"
                            class="shrink-0 rounded-full border border-white/20 bg-white/10 p-2 text-emerald-100 transition hover:bg-white/20 hover:text-white"
                        >
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Scrollable Body -->
                <div class="flex-1 space-y-5 overflow-y-auto px-6 py-5 sm:px-7">
                    <!-- Jadwal Gelombang 1-3 -->
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-emerald-800">Jadwal Pendaftaran</p>
                        <div class="mt-2.5 grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                            @foreach ($spmbWaves as $wave)
                                <div class="rounded-2xl border border-emerald-100 bg-emerald-50/55 p-3.5 text-xs">
                                    <span class="inline-block rounded-md bg-amber-100 px-2 py-0.5 font-bold text-amber-800">
                                        {{ $wave['label'] }}
                                    </span>
                                    @if (isset($wave['lines'][0]))
                                        <p class="mt-2 font-bold text-slate-900">{{ $wave['lines'][0] }}</p>
                                    @endif
                                    @foreach (array_slice($wave['lines'], 1) as $detailLine)
                                        <p class="mt-1 text-[11px] leading-relaxed text-slate-600">{{ $detailLine }}</p>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Syarat Pendaftaran & Jam Pelayanan -->
                    <div class="rounded-2xl border border-slate-200/80 bg-slate-50/80 p-4 text-xs">
                        <p class="font-bold text-emerald-900">Syarat Pendaftaran</p>
                        <p class="mt-1.5 leading-relaxed text-slate-600 whitespace-pre-line">{{ $spmbRequirements }}</p>
                        <div class="mt-3 flex flex-wrap items-center gap-2 border-t border-slate-200/80 pt-3 text-slate-700">
                            <svg class="h-4 w-4 shrink-0 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Pelayanan: <strong class="text-slate-900">{{ $spmbServiceHours }}</strong></span>
                        </div>
                    </div>

                    <!-- WhatsApp Quick Contact Links, Brosur PDF & Formulir Eksternal -->
                    @if (count($spmbWaContacts) > 0 || $spmbFormUrl || $schoolSetting->spmb_brochure_path)
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Hubungi Panitia SPMB (WhatsApp)</p>
                            <div class="mt-2 flex flex-wrap gap-2">
                                @foreach ($spmbWaContacts as $contact)
                                    <a
                                        href="{{ $contact['url'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-200 bg-emerald-50/60 px-3.5 py-2 text-xs font-semibold text-emerald-900 transition hover:border-emerald-400 hover:bg-emerald-100/70"
                                    >
                                        <svg class="h-3.5 w-3.5 shrink-0 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                        <span>WA {{ $contact['name'] }} ({{ $contact['number'] }})</span>
                                    </a>
                                @endforeach
                                @if ($spmbFormUrl)
                                    <a
                                        href="{{ $spmbFormUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 rounded-xl border border-amber-200 bg-amber-50/70 px-3.5 py-2 text-xs font-semibold text-amber-900 transition hover:border-amber-400 hover:bg-amber-100/70"
                                    >
                                        <span>Formulir Pendaftaran Online &nearr;</span>
                                    </a>
                                @endif
                                @if ($schoolSetting->spmb_brochure_path)
                                    <a
                                        href="{{ asset(ltrim($schoolSetting->spmb_brochure_path, '/')) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        download
                                        class="inline-flex items-center gap-1.5 rounded-full border border-amber-300 bg-amber-50 px-4 py-2 text-xs font-bold text-amber-900 transition hover:border-amber-400 hover:bg-amber-100"
                                    >
                                        <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <span>Unduh Brosur (PDF)</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Footer Actions -->
                <div class="shrink-0 flex flex-col-reverse gap-2.5 border-t border-slate-100 bg-slate-50/70 px-6 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-7">
                    <button
                        type="button"
                        @click="close()"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100"
                    >
                        Tutup
                    </button>
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                        <a
                            href="{{ route('spmb.status') }}"
                            @click="markDismissed()"
                            class="inline-flex items-center justify-center rounded-xl border border-emerald-200 bg-white px-4 py-2.5 text-xs font-bold text-emerald-800 transition hover:border-emerald-400 hover:bg-emerald-50"
                        >
                            Cek Status Pendaftaran
                        </a>
                        <a
                            href="#spmb"
                            @click="close()"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 transition hover:border-emerald-400 hover:text-emerald-800"
                        >
                            Info Lengkap SPMB
                        </a>
                        <a
                            href="{{ route('spmb.create') }}"
                            @click="markDismissed()"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-700 px-5 py-2.5 text-xs font-extrabold text-white shadow-md shadow-emerald-900/20 transition hover:brightness-110"
                        >
                            <span>Daftar Online Sekarang</span>
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endpush
@endsection
