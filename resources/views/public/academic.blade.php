@extends('layouts.app')

@section('title', 'Akademik & Konsentrasi Keahlian — ' . $schoolSetting->name)
@section('meta_description', 'Kurikulum nasional, kurikulum kepesantrenan, 3 konsentrasi keahlian, beasiswa, dan ekstrakurikuler di ' . $schoolSetting->name)

@section('content')
    <section class="relative overflow-hidden border-b border-emerald-900/10 bg-gradient-to-b from-white via-emerald-50/40 to-[#f7faf8] py-14">
        <div class="pointer-events-none absolute inset-0 bg-cyber-grid opacity-65" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-emerald-800">
                Akademik &bull; Kurikulum Nasional &amp; Kepesantrenan
            </span>
            <h1 class="mt-4 text-3xl font-extrabold text-slate-900 sm:text-4xl lg:text-5xl">
                Program Akademik {{ $schoolSetting->name }}
            </h1>
            <p class="mt-3 max-w-2xl text-base text-slate-600">
                Mengintegrasikan kurikulum nasional kejuruan secara utuh dengan kurikulum kepesantrenan, Program Wajib Mondok, beasiswa, dan pengembangan bakat santri.
            </p>
        </div>
    </section>

    <!-- 3 Konsentrasi Keahlian -->
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-emerald-700">Konsentrasi Keahlian</p>
            <h2 class="mt-1 text-2xl font-extrabold text-slate-900 sm:text-3xl">3 Program Keahlian</h2>
        </div>

        <div class="mt-8 space-y-6">
            @foreach ($majors as $major)
                <article class="school-card rounded-2xl p-6 sm:p-8 {{ $major->is_featured ? 'ring-1 ring-emerald-300' : '' }}">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="rounded-lg bg-amber-100 px-3 py-1 font-mono text-xs font-bold text-amber-800">
                            {{ $major->code }}
                        </span>
                        @if ($major->is_featured)
                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">
                                Program Keahlian Unggulan
                            </span>
                        @endif
                    </div>

                    <h3 class="mt-3 text-xl font-bold text-slate-900 sm:text-2xl">{{ $major->name }}</h3>
                    <p class="mt-2 text-sm font-medium text-emerald-700">{{ $major->summary }}</p>

                    @if ($major->description)
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $major->description }}</p>
                    @endif

                    @if ($major->career_prospects)
                        @php
                            $careers = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $major->career_prospects)));
                        @endphp
                        <div class="mt-5 border-t border-emerald-100 pt-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Prospek Karier</p>
                            <div class="mt-2 flex flex-wrap gap-2">
                                @foreach ($careers as $career)
                                    <span class="rounded-lg border border-emerald-100 bg-emerald-50/70 px-3 py-1 text-xs font-medium text-emerald-900">
                                        {{ $career }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    </section>

    <!-- Kurikulum Kepesantrenan, Beasiswa & Ekstrakurikuler -->
    <section class="border-t border-emerald-900/10 bg-white py-14">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">
            <div class="school-card rounded-2xl p-6">
                <p class="text-xs font-bold uppercase tracking-widest text-emerald-700">Kurikulum Kepesantrenan</p>
                <h3 class="mt-2 text-lg font-bold text-slate-900">Kajian &amp; Tahfidz</h3>
                <div class="mt-4 flex flex-wrap gap-1.5">
                    @foreach (['Tahfidz Al-Qur\'an', 'Nahwu Shorof', 'Qawaidul Fiqih', 'Tarikh Tasyri\'', 'Ulumul Qur\'an wal Hadits', 'Keterampilan Agama', 'Ahlussunnah wal Jama\'ah', 'Tauhid', 'Fiqih', 'Akhlak'] as $item)
                        <span class="rounded-lg border border-emerald-100 bg-emerald-50/70 px-2.5 py-1 text-xs font-medium text-slate-800">{{ $item }}</span>
                    @endforeach
                </div>
            </div>

            <div class="school-card rounded-2xl p-6">
                <p class="text-xs font-bold uppercase tracking-widest text-amber-700">Program Beasiswa</p>
                <h3 class="mt-2 text-lg font-bold text-slate-900">3 Jalur Beasiswa</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-700">
                    @foreach (['Prestasi Akademik', 'Tahfidz Al-Qur\'an', 'Afirmasi Pendidikan'] as $beasiswa)
                        <li class="flex items-center gap-2.5 rounded-xl border border-amber-200/70 bg-amber-50/60 px-3.5 py-2 font-semibold">
                            <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                            <span>{{ $beasiswa }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="school-card rounded-2xl p-6">
                <p class="text-xs font-bold uppercase tracking-widest text-teal-700">Pengembangan Diri</p>
                <h3 class="mt-2 text-lg font-bold text-slate-900">Ekstrakurikuler</h3>
                <div class="mt-4 flex flex-wrap gap-1.5">
                    @foreach (['Pramuka', 'Drumb Band', 'Jurnalistik', 'Kaligrafi', 'Pencak Silat', 'Multimedia', 'Tilawatil Qur\'an', 'Seni Marawis & Hadroh'] as $ekskul)
                        <span class="rounded-lg border border-teal-100 bg-teal-50/70 px-2.5 py-1 text-xs font-medium text-slate-800">{{ $ekskul }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
