@extends('layouts.app')

@section('title', 'Profil, Keasramaan & Jurusan — ' . $schoolSetting->name)
@section('meta_description', $schoolSetting->vision)

@section('content')
    @php
        $yearsConsistent = max(1, (int) date('Y') - (int) ($schoolSetting->founded_year ?: 2012));
        $missionItems = array_values(array_filter(array_map('trim', explode("\n", (string) $schoolSetting->mission))));
    @endphp

    <!-- Profile Header -->
    <section class="relative overflow-hidden border-b border-emerald-900/10 bg-gradient-to-b from-white via-emerald-50/40 to-[#f7faf8]">
        <div class="pointer-events-none absolute inset-0 bg-cyber-grid opacity-70" aria-hidden="true"></div>
        <div
            data-parallax
            data-parallax-speed="0.16"
            data-parallax-mode="scroll"
            class="pointer-events-none absolute -top-20 right-0 h-80 w-80 rounded-full bg-emerald-200/45 blur-[90px]"
            aria-hidden="true"
        ></div>

        <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-emerald-800">
                Terakreditasi &ldquo;B&rdquo; &bull; NPSN 69955220 &bull; Est. {{ $schoolSetting->founded_year }}
            </span>
            <h1 class="mt-4 text-3xl font-extrabold text-slate-900 sm:text-4xl lg:text-5xl">
                Mengenal {{ $schoolSetting->name }}
            </h1>
            <p class="mt-3 max-w-2xl text-base text-slate-600">
                {{ $schoolSetting->tagline }} &mdash; {{ $yearsConsistent }}+ tahun konsisten menyelenggarakan pendidikan vokasi berbasis teknologi dan karakter.
            </p>
        </div>
    </section>

    <!-- Data & Fakta Sekolah -->
    <section class="mx-auto max-w-7xl px-4 pt-12 sm:px-6 lg:px-8">
        <div class="rounded-2xl bg-gradient-to-r from-emerald-800 to-teal-800 px-5 py-3 text-center shadow-sm">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-white sm:text-base">
                Data &amp; Fakta {{ $schoolSetting->name }}
            </h2>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-3.5 sm:grid-cols-3 lg:grid-cols-6">
            <div class="school-card rounded-2xl border-t-2 border-t-emerald-600 p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Konsentrasi</p>
                <p class="mt-1.5 text-2xl font-extrabold text-slate-900">{{ $majors->count() }} Jurusan</p>
                <p class="mt-1 text-xs text-slate-500">PPLG, MPLB &amp; AT</p>
            </div>
            <div class="school-card rounded-2xl border-t-2 border-t-teal-600 p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-teal-700">Akreditasi</p>
                <p class="mt-1.5 text-2xl font-extrabold text-slate-900">&ldquo;B&rdquo;</p>
                <p class="mt-1 text-xs text-slate-500">477/BAN-SM/SK/2023</p>
            </div>
            <div class="school-card rounded-2xl border-t-2 border-t-emerald-700 p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-800">NPSN Resmi</p>
                <p class="mt-1.5 font-mono text-xl font-extrabold text-slate-900">69955220</p>
                <p class="mt-1 text-xs text-slate-500">Kemendikdasmen</p>
            </div>
            <div class="school-card rounded-2xl border-t-2 border-t-amber-500 p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Prestasi</p>
                <p class="mt-1.5 text-2xl font-extrabold text-slate-900">{{ $achievementCount }}+</p>
                <p class="mt-1 text-xs text-slate-500">Hingga Nasional</p>
            </div>
            <div class="school-card rounded-2xl border-t-2 border-t-emerald-600 p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Asrama</p>
                <p class="mt-1.5 text-lg font-extrabold text-slate-900">Wajib Mondok</p>
                <p class="mt-1 text-xs text-slate-500">PP. Al-Hikamussalafiyyah</p>
            </div>
            <div class="school-card rounded-2xl border-t-2 border-t-teal-600 p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-teal-700">Beasiswa</p>
                <p class="mt-1.5 text-2xl font-extrabold text-slate-900">3 Jalur</p>
                <p class="mt-1 text-xs text-slate-500">Akademik, Tahfidz, Afirmasi</p>
            </div>
        </div>
    </section>

    <!-- Sejarah, Visi & Misi -->
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-12">
            <div class="school-card rounded-2xl p-6 sm:p-8 lg:col-span-7">
                <p class="text-xs font-bold uppercase tracking-widest text-emerald-700">Sejarah &amp; Konsistensi</p>
                <h2 class="mt-2 text-2xl font-bold text-slate-900">
                    Perjalanan Sejak Tahun {{ $schoolSetting->founded_year }}
                </h2>
                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    {!! nl2br(e($schoolSetting->history)) !!}
                </div>
            </div>

            <div class="space-y-6 lg:col-span-5">
                <div class="school-card rounded-2xl p-6">
                    <p class="text-xs font-bold uppercase tracking-widest text-emerald-600">Visi Sekolah</p>
                    <p class="mt-3 text-base font-semibold leading-relaxed text-slate-900">
                        {{ $schoolSetting->vision }}
                    </p>
                </div>

                <div class="school-card rounded-2xl p-6">
                    <p class="text-xs font-bold uppercase tracking-widest text-amber-700">Misi Sekolah</p>
                    <ul class="mt-3 space-y-2.5 text-sm leading-relaxed text-slate-600">
                        @foreach ($missionItems as $item)
                            <li class="flex items-start gap-2.5">
                                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-emerald-600"></span>
                                <span>{{ preg_replace('/^\d+\.\s*/', '', $item) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Program Wajib Mondok, Kurikulum Kepesantrenan & Keasramaan -->
    <section class="mx-auto max-w-7xl px-4 pb-14 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-3">
            <div class="school-card rounded-2xl p-6">
                <p class="text-xs font-bold uppercase tracking-widest text-emerald-700">Program Wajib Mondok</p>
                <h3 class="mt-2 text-lg font-bold text-slate-900">Pendidikan Formal &amp; Pesantren</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Seluruh siswa/i menempati asrama Pondok Pesantren Al-Hikamussalafiyyah dengan program Tahfidz Al-Qur&rsquo;an (Buku 9 Cara Cepat Menghafal Al-Qur&rsquo;an), Tahsin, Muroja&rsquo;ah, dan Kitab Kuning.
                </p>
            </div>
            <div class="school-card rounded-2xl p-6">
                <p class="text-xs font-bold uppercase tracking-widest text-amber-700">Kurikulum Kepesantrenan</p>
                <div class="mt-3 flex flex-wrap gap-1.5">
                    @foreach (['Tahfidz Al-Qur\'an', 'Nahwu Shorof', 'Qawaidul Fiqih', 'Tarikh Tasyri\'', 'Ulumul Qur\'an wal Hadits', 'Ahlussunnah wal Jama\'ah', 'Tauhid & Fiqih', 'Akhlak'] as $kitab)
                        <span class="rounded-lg border border-amber-200/70 bg-amber-50/70 px-2.5 py-1 text-xs font-medium text-slate-800">{{ $kitab }}</span>
                    @endforeach
                </div>
            </div>
            <div class="school-card rounded-2xl p-6">
                <p class="text-xs font-bold uppercase tracking-widest text-teal-700">Kegiatan Keasramaan</p>
                <div class="mt-3 flex flex-wrap gap-1.5">
                    @foreach (['Tahsin Al-Qur\'an', 'Khitobah', 'Simaan Al-Qur\'an', 'Majelis Dzikir', 'Majelis Al Barzanji', 'Bahtsul Masail', 'Ziarah Maqbarah', 'Manaqib'] as $asrama)
                        <span class="rounded-lg border border-emerald-200/70 bg-emerald-50/70 px-2.5 py-1 text-xs font-medium text-slate-800">{{ $asrama }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Program Keahlian -->
    <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-emerald-700">Kompetensi Keahlian</p>
            <h2 class="mt-2 text-2xl font-extrabold text-slate-900 sm:text-3xl">
                Program Keahlian &amp; Prospek Karier
            </h2>
        </div>

        <div class="mt-8 space-y-6">
            @foreach ($majors as $major)
                <article class="school-card rounded-2xl p-6 sm:p-8 {{ $major->is_featured ? 'ring-1 ring-emerald-300' : '' }}">
                    <div class="grid items-center gap-6 lg:grid-cols-12">
                        @if ($major->image_path)
                            <div class="lg:col-span-4">
                                <img
                                    src="{{ $major->image_path }}"
                                    alt="{{ $major->name }}"
                                    class="h-48 w-full rounded-xl border border-emerald-200 bg-emerald-950 object-cover"
                                >
                            </div>
                        @endif

                        <div class="{{ $major->image_path ? 'lg:col-span-8' : 'lg:col-span-12' }}">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span class="rounded-lg bg-amber-100 px-3 py-1 font-mono text-xs font-bold text-amber-800">
                                    {{ $major->code }}
                                </span>
                                @if ($major->is_featured)
                                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">
                                        Program Keahlian Utama
                                    </span>
                                @endif
                            </div>

                            <h3 class="mt-3 text-xl font-bold text-slate-900 sm:text-2xl">{{ $major->name }}</h3>
                            <p class="mt-2 text-sm font-medium text-emerald-700">{{ $major->summary }}</p>

                            @if ($major->description)
                                <p class="mt-3 text-sm leading-relaxed text-slate-600">
                                    {{ $major->description }}
                                </p>
                            @endif

                            @if ($major->career_prospects)
                                @php
                                    $careers = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $major->career_prospects)));
                                @endphp
                                <div class="mt-5 border-t border-slate-200 pt-4">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Prospek Karier</p>
                                    <div class="mt-2 flex flex-wrap gap-2">
                                        @foreach ($careers as $career)
                                            <span class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-700">
                                                {{ $career }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
