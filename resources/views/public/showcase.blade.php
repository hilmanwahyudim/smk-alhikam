@extends('layouts.app')

@section('title', 'Prestasi & Galeri Kegiatan — ' . $schoolSetting->name)

@section('content')
    <section class="relative overflow-hidden border-b border-slate-800/80 py-16">
        <div class="pointer-events-none absolute inset-0 bg-cyber-grid opacity-30"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="font-mono text-xs uppercase tracking-widest text-cyan-400">Showcase</span>
            <h1 class="mt-2 text-3xl font-extrabold text-white sm:text-4xl">Prestasi &amp; Galeri Kegiatan</h1>
            <p class="mt-3 max-w-2xl text-slate-400">
                Rekam jejak capaian siswa {{ $schoolSetting->name }} serta dokumentasi aktivitas pembelajaran, praktik industri, dan karya teknologi.
            </p>
        </div>
    </section>

    <!-- Daftar Prestasi + Filter Level -->
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="font-mono text-xs uppercase tracking-widest text-amber-400">Hall of Fame</span>
                <h2 class="mt-1 text-2xl font-extrabold text-white">Daftar Prestasi Siswa</h2>
            </div>

            <div class="flex flex-wrap gap-2">
                <a
                    href="{{ route('showcase.index') }}"
                    class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $activeLevel === '' ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-400/50' : 'border border-slate-700 bg-slate-900/70 text-slate-300 hover:border-cyan-400/40 hover:text-white' }}"
                >
                    Semua Tingkat
                </a>
                @foreach ($levels as $level)
                    <a
                        href="{{ route('showcase.index', ['level' => $level]) }}"
                        class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $activeLevel === $level ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-400/50' : 'border border-slate-700 bg-slate-900/70 text-slate-300 hover:border-cyan-400/40 hover:text-white' }}"
                    >
                        {{ $level }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($achievements as $achievement)
                <article class="glass-card glass-card-hover overflow-hidden rounded-2xl flex flex-col">
                    @if ($achievement->image_path)
                        <img
                            src="{{ $achievement->image_path }}"
                            alt="{{ $achievement->title }}"
                            class="h-44 w-full object-cover border-b border-slate-800/80"
                        >
                    @else
                        <div class="flex h-44 w-full items-center justify-center border-b border-slate-800/80 bg-gradient-to-br from-amber-500/15 via-slate-900 to-cyan-500/15">
                            <span class="font-mono text-sm font-bold uppercase tracking-widest text-amber-300">
                                {{ $achievement->rank }}
                            </span>
                        </div>
                    @endif
                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="rounded-full border border-amber-400/30 bg-amber-500/10 px-2.5 py-0.5 font-semibold text-amber-300">
                                {{ $achievement->level }}
                            </span>
                            <span class="font-mono text-slate-400">{{ $achievement->year }}</span>
                        </div>
                        <h3 class="mt-3 text-lg font-bold text-white">{{ $achievement->title }}</h3>
                        <p class="mt-1 text-sm font-semibold text-cyan-300">{{ $achievement->rank }}</p>
                        @if ($achievement->recipient)
                            <p class="mt-1 text-xs text-slate-400">Peraih: {{ $achievement->recipient }}</p>
                        @endif
                        @if ($achievement->description)
                            <p class="mt-3 text-sm leading-relaxed text-slate-300">{{ $achievement->description }}</p>
                        @endif
                    </div>
                </article>
            @empty
                <div class="glass-card col-span-full rounded-2xl p-8 text-center text-slate-400">
                    Belum ada data prestasi untuk filter ini.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Galeri Foto Kegiatan + Lightbox Alpine.js -->
    <section
        x-data="{
            lightboxOpen: false,
            activePhoto: { title: '', category: '', date: '', description: '', image: '' },
            openLightbox(photo) {
                this.activePhoto = photo;
                this.lightboxOpen = true;
            }
        }"
        @keydown.escape.window="lightboxOpen = false"
        class="border-t border-slate-800/80 bg-slate-950/40 py-14"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="font-mono text-xs uppercase tracking-widest text-cyan-400">Gallery</span>
            <h2 class="mt-1 text-2xl font-extrabold text-white">Galeri Foto Kegiatan</h2>

            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($photos as $photo)
                    <button
                        type="button"
                        @click="openLightbox({
                            title: @js($photo->title),
                            category: @js($photo->category),
                            date: @js(optional($photo->activity_date)->translatedFormat('d M Y') ?? ''),
                            description: @js($photo->description ?? ''),
                            image: @js($photo->image_path)
                        })"
                        class="glass-card glass-card-hover group overflow-hidden rounded-2xl text-left"
                    >
                        <div class="relative h-52 overflow-hidden bg-slate-900">
                            <img
                                src="{{ $photo->image_path }}"
                                alt="{{ $photo->title }}"
                                class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                            >
                            <span class="absolute left-3 top-3 rounded-full border border-cyan-400/30 bg-slate-950/80 px-2.5 py-0.5 text-[11px] font-semibold text-cyan-300 backdrop-blur-md">
                                {{ $photo->category }}
                            </span>
                        </div>
                        <div class="p-4">
                            <h3 class="font-bold text-white group-hover:text-cyan-300 transition">{{ $photo->title }}</h3>
                            @if ($photo->activity_date)
                                <p class="mt-1 font-mono text-xs text-slate-400">{{ $photo->activity_date->translatedFormat('d M Y') }}</p>
                            @endif
                        </div>
                    </button>
                @empty
                    <div class="glass-card col-span-full rounded-2xl p-8 text-center text-slate-400">
                        Belum ada foto kegiatan.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Modal Lightbox -->
        <div
            x-show="lightboxOpen"
            x-transition.opacity
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/85 p-4 backdrop-blur-md"
            @click.self="lightboxOpen = false"
        >
            <div class="glass-card relative w-full max-w-3xl overflow-hidden rounded-2xl">
                <button
                    type="button"
                    @click="lightboxOpen = false"
                    aria-label="Tutup galeri"
                    class="absolute right-3 top-3 z-10 rounded-full border border-slate-700 bg-slate-950/80 p-2 text-slate-300 hover:border-cyan-400 hover:text-white"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <img :src="activePhoto.image" :alt="activePhoto.title" class="max-h-[70vh] w-full bg-slate-950 object-contain">
                <div class="p-5">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span x-text="activePhoto.category" class="rounded-full border border-cyan-400/30 bg-cyan-500/10 px-2.5 py-0.5 font-semibold text-cyan-300"></span>
                        <span x-show="activePhoto.date" x-text="activePhoto.date" class="font-mono text-slate-400"></span>
                    </div>
                    <h3 x-text="activePhoto.title" class="mt-2 text-lg font-bold text-white"></h3>
                    <p x-show="activePhoto.description" x-text="activePhoto.description" class="mt-1 text-sm text-slate-300"></p>
                </div>
            </div>
        </div>
    </section>
@endsection
