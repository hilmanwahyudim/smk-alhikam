@extends('layouts.app')

@section('title', 'Profil Guru & Tenaga Pendidik — ' . $schoolSetting->name)

@section('content')
    <section class="relative overflow-hidden border-b border-slate-800/80 py-16">
        <div class="pointer-events-none absolute inset-0 bg-cyber-grid opacity-30"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="font-mono text-xs uppercase tracking-widest text-cyan-400">Educators</span>
            <h1 class="mt-2 text-3xl font-extrabold text-white sm:text-4xl">Profil Guru &amp; Tenaga Pendidik</h1>
            <p class="mt-3 max-w-2xl text-slate-400">
                Tim pengajar dan praktisi {{ $schoolSetting->name }} yang mendampingi siswa menguasai kompetensi teknologi dan karakter.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($teachers as $teacher)
                @php
                    $initials = collect(explode(' ', trim($teacher->name)))
                        ->filter()
                        ->take(2)
                        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                        ->implode('');
                @endphp
                <article class="glass-card glass-card-hover rounded-2xl p-6 flex flex-col">
                    <div class="flex items-center gap-4">
                        @if ($teacher->photo_path)
                            <img
                                src="{{ $teacher->photo_path }}"
                                alt="{{ $teacher->name }}"
                                class="h-16 w-16 rounded-2xl border border-cyan-400/30 object-cover bg-slate-900"
                            >
                        @else
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-cyan-400/30 bg-gradient-to-br from-cyan-500/20 to-indigo-500/20 font-mono text-lg font-extrabold text-cyan-200">
                                {{ $initials ?: 'GR' }}
                            </div>
                        @endif
                        <div>
                            <h2 class="text-lg font-bold text-white">{{ $teacher->name }}</h2>
                            <p class="text-sm font-semibold text-cyan-300">{{ $teacher->position }}</p>
                            @if ($teacher->subject)
                                <p class="text-xs font-mono text-slate-400">{{ $teacher->subject }}</p>
                            @endif
                        </div>
                    </div>

                    @if ($teacher->bio)
                        <p class="mt-4 text-sm leading-relaxed text-slate-300">{{ $teacher->bio }}</p>
                    @endif
                </article>
            @empty
                <div class="glass-card col-span-full rounded-2xl p-8 text-center text-slate-400">
                    Belum ada data guru yang terdaftar.
                </div>
            @endforelse
        </div>
    </section>
@endsection
