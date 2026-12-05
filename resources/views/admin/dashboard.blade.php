@extends('layouts.admin')

@section('title', 'Dashboard CMS')
@section('page_title', 'Dashboard Glassmorphism V22')

@section('content')
    <div class="glass-v22-panel rounded-3xl p-6">
        <span class="font-mono text-xs uppercase tracking-widest text-cyan-300">Control Center</span>
        <h2 class="mt-1 text-2xl font-extrabold text-white">Selamat Datang di CMS {{ $schoolSetting->name }}</h2>
        <p class="mt-2 max-w-2xl text-sm text-slate-300">
            Kelola profil sekolah, tautan portal CBT &amp; E-Learning, jurusan unggulan, galeri kegiatan, prestasi siswa, berita, serta profil guru.
        </p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div class="glass-v22-card rounded-2xl p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-cyan-300">Program Keahlian</p>
            <p class="mt-2 text-3xl font-extrabold text-white">{{ $stats['majors'] }}</p>
            <p class="mt-1 text-xs text-slate-400">Jurusan aktif di website</p>
        </div>
        <div class="glass-v22-card rounded-2xl p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-indigo-300">Berita &amp; Pengumuman</p>
            <p class="mt-2 text-3xl font-extrabold text-white">{{ $stats['news_published'] }}</p>
            <p class="mt-1 text-xs text-slate-400">{{ $stats['news_draft'] }} draft belum terbit</p>
        </div>
        <div class="glass-v22-card rounded-2xl p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-amber-300">Prestasi Siswa</p>
            <p class="mt-2 text-3xl font-extrabold text-white">{{ $stats['achievements'] }}</p>
            <p class="mt-1 text-xs text-slate-400">Capaian tercatat</p>
        </div>
        <div class="glass-v22-card rounded-2xl p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-emerald-300">Galeri Kegiatan</p>
            <p class="mt-2 text-3xl font-extrabold text-white">{{ $stats['activities'] }}</p>
            <p class="mt-1 text-xs text-slate-400">Dokumentasi foto</p>
        </div>
        <div class="glass-v22-card rounded-2xl p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-sky-300">Guru &amp; Staf</p>
            <p class="mt-2 text-3xl font-extrabold text-white">{{ $stats['teachers'] }}</p>
            <p class="mt-1 text-xs text-slate-400">Tenaga pendidik</p>
        </div>
        <div class="glass-v22-card rounded-2xl p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-purple-300">Portal Terhubung</p>
            <div class="mt-2 space-y-1 text-xs text-slate-300">
                <p class="truncate">CBT: <span class="text-cyan-300">{{ $schoolSetting->cbt_url }}</span></p>
                <p class="truncate">E-Learning: <span class="text-indigo-300">{{ $schoolSetting->elearning_url }}</span></p>
            </div>
        </div>
    </div>

    <div class="glass-v22-panel rounded-3xl p-6">
        <h3 class="text-lg font-bold text-white">Artikel Terbaru</h3>
        <div class="mt-4 divide-y divide-white/10">
            @forelse ($recentNews as $item)
                <div class="flex flex-wrap items-center justify-between gap-2 py-3 text-sm">
                    <div>
                        <p class="font-semibold text-white">{{ $item->title }}</p>
                        <p class="font-mono text-xs text-slate-400">{{ $item->type }} &bull; {{ $item->status }}</p>
                    </div>
                    <span class="font-mono text-xs text-slate-400">
                        {{ optional($item->published_at ?? $item->created_at)->translatedFormat('d M Y') }}
                    </span>
                </div>
            @empty
                <p class="py-4 text-sm text-slate-400">Belum ada artikel.</p>
            @endforelse
        </div>
    </div>
@endsection
