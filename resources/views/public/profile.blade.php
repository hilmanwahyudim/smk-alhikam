@extends('layouts.app')

@section('title', 'Profil & Jurusan — ' . $schoolSetting->name)
@section('meta_description', $schoolSetting->vision)

@section('content')
    @php
        $yearsConsistent = max(1, (int) date('Y') - (int) ($schoolSetting->founded_year ?: 2012));
        $missionItems = array_values(array_filter(array_map('trim', explode("\n", (string) $schoolSetting->mission))));
    @endphp

    <!-- Profile Header -->
    <section class="relative overflow-hidden border-b border-slate-800/80 bg-[#060b18]">
        <div class="pointer-events-none absolute inset-0 bg-cyber-grid opacity-70" aria-hidden="true"></div>
        <div
            data-parallax
            data-parallax-speed="0.16"
            data-parallax-mode="scroll"
            class="pointer-events-none absolute -top-20 right-0 h-80 w-80 rounded-full bg-cyan-500/15 blur-[100px]"
            aria-hidden="true"
        ></div>

        <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <span class="inline-flex items-center gap-2 rounded-full border border-cyan-400/30 bg-cyan-500/10 px-3.5 py-1 font-mono text-xs text-cyan-300">
                PROFIL SEKOLAH &bull; EST. {{ $schoolSetting->founded_year }}
            </span>
            <h1 class="mt-4 text-3xl font-extrabold text-white sm:text-4xl lg:text-5xl">
                Mengenal {{ $schoolSetting->name }}
            </h1>
            <p class="mt-3 max-w-2xl text-base text-slate-300">
                {{ $schoolSetting->tagline }} &mdash; {{ $yearsConsistent }}+ tahun konsisten menyelenggarakan pendidikan vokasi berbasis teknologi dan karakter.
            </p>
        </div>
    </section>

    <!-- Sejarah, Visi & Misi -->
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-12">
            <!-- Sejarah -->
            <div class="glass-card rounded-2xl p-6 sm:p-8 lg:col-span-7">
                <p class="font-mono text-xs uppercase tracking-widest text-cyan-400">Sejarah &amp; Konsistensi</p>
                <h2 class="mt-2 text-2xl font-bold text-white">
                    Perjalanan Sejak Tahun {{ $schoolSetting->founded_year }}
                </h2>
                <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-300 sm:text-base">
                    {!! nl2br(e($schoolSetting->history)) !!}
                </div>
            </div>

            <!-- Visi & Misi -->
            <div class="space-y-6 lg:col-span-5">
                <div class="glass-card rounded-2xl p-6">
                    <p class="font-mono text-xs uppercase tracking-widest text-emerald-400">Visi Sekolah</p>
                    <p class="mt-3 text-base font-medium leading-relaxed text-white">
                        {{ $schoolSetting->vision }}
                    </p>
                </div>

                <div class="glass-card rounded-2xl p-6">
                    <p class="font-mono text-xs uppercase tracking-widest text-indigo-400">Misi Sekolah</p>
                    <ul class="mt-3 space-y-2.5 text-sm leading-relaxed text-slate-300">
                        @foreach ($missionItems as $item)
                            <li class="flex items-start gap-2.5">
                                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-cyan-400"></span>
                                <span>{{ preg_replace('/^\d+\.\s*/', '', $item) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Daftar Lengkap Program Keahlian / Jurusan -->
    <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
        <div>
            <p class="font-mono text-xs uppercase tracking-widest text-cyan-400">Kompetensi Keahlian</p>
            <h2 class="mt-2 text-2xl font-extrabold text-white sm:text-3xl">
                Program Keahlian &amp; Prospek Karier
            </h2>
        </div>

        <div class="mt-8 space-y-6">
            @foreach ($majors as $major)
                <article class="glass-card rounded-2xl p-6 sm:p-8 {{ $major->is_featured ? 'ring-1 ring-cyan-400/45' : '' }}">
                    <div class="grid items-center gap-6 lg:grid-cols-12">
                        @if ($major->image_path)
                            <div class="lg:col-span-4">
                                <img
                                    src="{{ $major->image_path }}"
                                    alt="{{ $major->name }}"
                                    class="h-48 w-full rounded-xl border border-slate-800 bg-slate-900 object-cover"
                                >
                            </div>
                        @endif

                        <div class="{{ $major->image_path ? 'lg:col-span-8' : 'lg:col-span-12' }}">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span class="rounded-lg border border-cyan-400/30 bg-cyan-500/10 px-3 py-1 font-mono text-xs font-bold text-cyan-300">
                                    {{ $major->code }}
                                </span>
                                @if ($major->is_featured)
                                    <span class="rounded-full bg-emerald-500/15 px-3 py-1 text-xs font-semibold text-emerald-300">
                                        Program Unggulan
                                    </span>
                                @endif
                            </div>

                            <h3 class="mt-3 text-xl font-bold text-white sm:text-2xl">{{ $major->name }}</h3>
                            <p class="mt-2 text-sm font-medium text-cyan-200/90">{{ $major->summary }}</p>

                            @if ($major->description)
                                <p class="mt-3 text-sm leading-relaxed text-slate-300">
                                    {{ $major->description }}
                                </p>
                            @endif

                            @if ($major->career_prospects)
                                <div class="mt-5 border-t border-slate-800/80 pt-4">
                                    <p class="font-mono text-[11px] uppercase tracking-wider text-slate-400">Prospek Karier</p>
                                    <div class="mt-2 flex flex-wrap gap-2">
                                        @foreach (array_filter(array_map('trim', explode("\n", $major->career_prospects))) as $prospect)
                                            <span class="rounded-lg border border-slate-700/80 bg-slate-900/80 px-3 py-1 text-xs text-slate-200">
                                                {{ $prospect }}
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
