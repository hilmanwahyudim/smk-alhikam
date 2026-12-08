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

    <!-- Data & Fakta + Informasi Untuk -->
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
                        <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Konsentrasi</p>
                        <p class="mt-2 text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ $majors->count() }} Jurusan</p>
                        <p class="mt-1 text-xs text-slate-500">PPLG, MPLB &amp; Agribisnis Ternak</p>
                    </div>
                    <div class="school-card rounded-2xl border-t-2 border-t-teal-600 p-4 sm:p-5">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-teal-700">Akreditasi</p>
                        <p class="mt-2 text-2xl font-extrabold text-slate-900 sm:text-3xl">&ldquo;B&rdquo;</p>
                        <p class="mt-1 text-xs text-slate-500">SK 477/BAN-SM/SK/2023</p>
                    </div>
                    <div class="school-card rounded-2xl border-t-2 border-t-emerald-700 p-4 sm:p-5">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-800">NPSN Resmi</p>
                        <p class="mt-2 text-xl font-extrabold text-slate-900 sm:text-2xl font-mono">69955220</p>
                        <p class="mt-1 text-xs text-slate-500">Terdaftar di Kemendikdasmen</p>
                    </div>
                    <div class="school-card rounded-2xl border-t-2 border-t-amber-500 p-4 sm:p-5">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Prestasi Siswa</p>
                        <p class="mt-2 text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ $achievements->count() }}+</p>
                        <p class="mt-1 text-xs text-slate-500">Kecamatan hingga Nasional</p>
                    </div>
                    <div class="school-card rounded-2xl border-t-2 border-t-emerald-600 p-4 sm:p-5">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Asrama</p>
                        <p class="mt-2 text-xl font-extrabold text-slate-900 sm:text-2xl">Wajib Mondok</p>
                        <p class="mt-1 text-xs text-slate-500">PP. Al-Hikamussalafiyyah</p>
                    </div>
                    <div class="school-card rounded-2xl border-t-2 border-t-teal-600 p-4 sm:p-5">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-teal-700">Beasiswa</p>
                        <p class="mt-2 text-2xl font-extrabold text-slate-900 sm:text-3xl">3 Jalur</p>
                        <p class="mt-1 text-xs text-slate-500">Prestasi, Tahfidz &amp; Afirmasi</p>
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
                            'label' => 'Calon Murid (SPMB 2027-2028)',
                            'sub' => 'Jadwal Gelombang 1–3, syarat berkas & link daftar',
                            'href' => '#spmb',
                            'external' => false,
                        ],
                        [
                            'label' => 'Orang Tua / Wali Santri',
                            'sub' => 'Visi-misi, Program Wajib Mondok & keasramaan',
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
                            'sub' => 'Materi pelajaran, tugas & pembelajaran digital',
                            'href' => $schoolSetting->elearning_url,
                            'external' => true,
                        ],
                        [
                            'label' => 'Prestasi & Galeri Kegiatan',
                            'sub' => 'OPLAIN, ISAO Nasional, PKL, Tahfidz & Kitab Kuning',
                            'href' => route('showcase.index'),
                            'external' => false,
                        ],
                        [
                            'label' => 'Pimpinan, Ustadz & Tenaga Pendidik',
                            'sub' => 'Pengasuh pesantren & jajaran guru kejuruan',
                            'href' => route('teachers.index'),
                            'external' => false,
                        ],
                        [
                            'label' => 'Pengumuman & Berita Resmi',
                            'sub' => 'Info SPMB, program beasiswa & agenda sekolah',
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

        <!-- 5 Keunggulan SMK PLUS AL-HIKAM -->
        <div class="mt-12">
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
                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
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

            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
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

    <!-- Banner SPMB 2027-2028 (Jadwal Gelombang, Syarat & Narahubung WhatsApp) -->
    <section id="spmb" class="mx-auto max-w-7xl px-4 pb-6 sm:px-6 lg:px-8">
        <div id="ppdb" class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-900 p-8 sm:p-12 text-white shadow-xl">
            <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-amber-400/15 blur-3xl" aria-hidden="true"></div>
            <div class="relative grid grid-cols-1 gap-8 lg:grid-cols-12">
                <div class="min-w-0 lg:col-span-8">
                    <span class="inline-block rounded-full border border-amber-300/30 bg-amber-400/15 px-3 py-1 text-xs font-bold uppercase tracking-wider text-amber-200">
                        SPMB Tahun Ajaran 2027-2028 &bull; Sistem Penerimaan Murid Baru
                    </span>
                    <h2 class="mt-3 text-2xl font-extrabold sm:text-3xl">
                        Daftar Sekarang di {{ $schoolSetting->name }}
                    </h2>

                    <!-- Jadwal Gelombang 1-3 -->
                    <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-3">
                        <div class="rounded-2xl border border-white/15 bg-white/10 p-3.5 text-xs">
                            <span class="font-bold text-amber-300">Gelombang 1</span>
                            <p class="mt-1 text-white font-semibold">01 Nov 2026 &ndash; 31 Jan 2027</p>
                            <p class="mt-1 text-emerald-100/85">Tes Seleksi: 01 Feb 2027 (08.00 WIB)</p>
                        </div>
                        <div class="rounded-2xl border border-white/15 bg-white/10 p-3.5 text-xs">
                            <span class="font-bold text-amber-300">Gelombang 2</span>
                            <p class="mt-1 text-white font-semibold">02 Feb &ndash; 28 Apr 2027</p>
                            <p class="mt-1 text-emerald-100/85">Tes Seleksi: 28 Apr 2027 (08.00 WIB)</p>
                        </div>
                        <div class="rounded-2xl border border-white/15 bg-white/10 p-3.5 text-xs">
                            <span class="font-bold text-amber-300">Gelombang 3</span>
                            <p class="mt-1 text-white font-semibold">29 Apr &ndash; 01 Jun 2027</p>
                            <p class="mt-1 text-emerald-100/85">Tes Seleksi: 01 Jun 2027 (08.00 WIB)</p>
                        </div>
                    </div>

                    <!-- Syarat Berkas -->
                    <div class="mt-4 rounded-2xl border border-white/15 bg-emerald-950/40 p-4 text-xs text-emerald-100">
                        <p class="font-bold text-amber-200">Syarat Pendaftaran (Fotocopy Berkas masing-masing 2 lembar):</p>
                        <p class="mt-1.5 leading-relaxed">
                            Formulir Pendaftaran &bull; Fc. Akta Kelahiran &bull; Fc. Kartu Keluarga &bull; Fc. KTP Orang Tua &bull; Fc. Ijazah dilegalisir &bull; Fc. NISN &bull; Fc. Rapor Semester Akhir dilegalisir.
                        </p>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-xs text-emerald-100/90">
                        <span>Pelayanan: <strong class="text-white">Setiap Hari 08.00 &ndash; 16.00 WIB</strong></span>
                        @if ($schoolSetting->address)
                            <span>Alamat: <strong class="text-white">{{ $schoolSetting->address }}</strong></span>
                        @endif
                    </div>
                </div>

                <div class="min-w-0 lg:col-span-4 flex flex-col justify-center gap-3">
                    <a
                        href="https://bit.ly/pendaftaran-smkalhikam"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center rounded-xl bg-amber-400 px-5 py-3 text-sm font-bold text-emerald-950 shadow-md transition hover:bg-amber-300"
                    >
                        Formulir Pendaftaran Online &nearr;
                    </a>
                    <a
                        href="https://wa.me/6282117872516?text={{ rawurlencode('Assalamualaikum, saya ingin bertanya informasi SPMB 2027-2028 SMK Plus Al-Hikam.') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center rounded-xl border border-white/30 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20"
                    >
                        WA M Taufik H, S.Pd (0821-1787-2516)
                    </a>
                    <a
                        href="https://wa.me/6281318627177?text={{ rawurlencode('Assalamualaikum, saya ingin bertanya informasi SPMB 2027-2028 SMK Plus Al-Hikam.') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center rounded-xl border border-white/30 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20"
                    >
                        WA Amelisa (0813-1862-7177)
                    </a>
                    <a
                        href="{{ route('news.index', ['type' => 'announcement']) }}"
                        class="inline-flex items-center justify-center rounded-xl border border-white/20 px-5 py-2.5 text-xs font-semibold text-emerald-100 transition hover:bg-white/10"
                    >
                        Lihat Pengumuman SPMB &rarr;
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
