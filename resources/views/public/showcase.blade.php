@extends('layouts.app')

@section('title', 'Prestasi & Galeri Kegiatan — ' . $schoolSetting->name)

@section('content')
    <section class="relative overflow-hidden border-b border-slate-200 bg-gradient-to-b from-white to-slate-50 py-14">
        <div class="pointer-events-none absolute inset-0 bg-cyber-grid opacity-50"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-widest text-sky-600">Showcase</span>
            <h1 class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">Prestasi &amp; Galeri Kegiatan</h1>
            <p class="mt-3 max-w-2xl text-slate-600">
                Rekam jejak capaian siswa {{ $schoolSetting->name }} serta dokumentasi aktivitas pembelajaran, praktik industri, dan karya teknologi.
            </p>
        </div>
    </section>

    <!-- Daftar Prestasi + Filter Level -->
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-amber-600">Hall of Fame</span>
                <h2 class="mt-1 text-2xl font-extrabold text-slate-900">Daftar Prestasi Siswa</h2>
            </div>

            <div class="flex flex-wrap gap-2">
                <a
                    href="{{ route('showcase.index') }}"
                    class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $activeLevel === '' ? 'bg-sky-600 text-white shadow-sm' : 'border border-slate-300 bg-white text-slate-700 hover:border-sky-400' }}"
                >
                    Semua Tingkat
                </a>
                @foreach ($levels as $level)
                    <a
                        href="{{ route('showcase.index', ['level' => $level]) }}"
                        class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $activeLevel === $level ? 'bg-sky-600 text-white shadow-sm' : 'border border-slate-300 bg-white text-slate-700 hover:border-sky-400' }}"
                    >
                        {{ $level }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($achievements as $achievement)
                <article class="school-card school-card-hover overflow-hidden rounded-2xl flex flex-col">
                    @if ($achievement->image_path)
                        <img
                            src="{{ $achievement->image_path }}"
                            alt="{{ $achievement->title }}"
                            class="h-44 w-full object-cover border-b border-slate-200"
                        >
                    @else
                        <div class="flex h-44 w-full items-center justify-center border-b border-slate-200 bg-gradient-to-br from-amber-50 via-white to-sky-50">
                            <span class="font-mono text-sm font-bold uppercase tracking-widest text-amber-700">
                                {{ $achievement->rank }}
                            </span>
                        </div>
                    @endif
                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="rounded-full bg-amber-100 px-2.5 py-0.5 font-semibold text-amber-800">
                                {{ $achievement->level }}
                            </span>
                            <span class="font-mono text-slate-500">{{ $achievement->year }}</span>
                        </div>
                        <h3 class="mt-3 text-lg font-bold text-slate-900">{{ $achievement->title }}</h3>
                        <p class="mt-1 text-sm font-semibold text-sky-700">{{ $achievement->rank }}</p>
                        @if ($achievement->recipient)
                            <p class="mt-1 text-xs text-slate-500">Peraih: {{ $achievement->recipient }}</p>
                        @endif
                        @if ($achievement->description)
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $achievement->description }}</p>
                        @endif
                    </div>
                </article>
            @empty
                <div class="school-card col-span-full rounded-2xl p-8 text-center text-slate-500">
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
        class="border-t border-slate-200 bg-white py-14"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-widest text-sky-600">Gallery</span>
            <h2 class="mt-1 text-2xl font-extrabold text-slate-900">Galeri Foto Kegiatan</h2>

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
                        class="school-card school-card-hover group overflow-hidden rounded-2xl text-left"
                    >
                        <div class="relative h-52 overflow-hidden bg-slate-900">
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
                            <h3 class="font-bold text-slate-900 group-hover:text-sky-700 transition">{{ $photo->title }}</h3>
                            @if ($photo->activity_date)
                                <p class="mt-1 font-mono text-xs text-slate-500">{{ $photo->activity_date->translatedFormat('d M Y') }}</p>
                            @endif
                        </div>
                    </button>
                @empty
                    <div class="school-card col-span-full rounded-2xl p-8 text-center text-slate-500">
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
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm"
            @click.self="lightboxOpen = false"
        >
            <div class="relative w-full max-w-3xl overflow-hidden rounded-2xl bg-white shadow-2xl">
                <button
                    type="button"
                    @click="lightboxOpen = false"
                    aria-label="Tutup galeri"
                    class="absolute right-3 top-3 z-10 rounded-full border border-slate-200 bg-white/90 p-2 text-slate-700 hover:bg-slate-100"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <img :src="activePhoto.image" :alt="activePhoto.title" class="max-h-[70vh] w-full bg-slate-900 object-contain">
                <div class="p-5">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span x-text="activePhoto.category" class="rounded-full bg-sky-100 px-2.5 py-0.5 font-semibold text-sky-800"></span>
                        <span x-show="activePhoto.date" x-text="activePhoto.date" class="font-mono text-slate-500"></span>
                    </div>
                    <h3 x-text="activePhoto.title" class="mt-2 text-lg font-bold text-slate-900"></h3>
                    <p x-show="activePhoto.description" x-text="activePhoto.description" class="mt-1 text-sm text-slate-600"></p>
                </div>
            </div>
        </div>
    </section>
@endsection
