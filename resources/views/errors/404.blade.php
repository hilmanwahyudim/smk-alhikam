@php
    try {
        $schoolSetting = \App\Models\SchoolSetting::current();
    } catch (\Throwable) {
        $schoolSetting = new \App\Models\SchoolSetting(array_merge([
            'name' => 'SMK AL HIKAM',
            'tagline' => 'Unggul dalam Teknologi, Berakhlak Mulia',
            'founded_year' => 2012,
            'cbt_url' => 'https://ujiancbt.smk-alhikam.me',
            'elearning_url' => 'https://elarning.smk-alhikam.me',
        ], \App\Models\SchoolSetting::spmbDefaults()));
    }
@endphp
@extends('layouts.app')

@section('title', '404 — Halaman Tidak Ditemukan — ' . $schoolSetting->name)
@section('meta_description', 'Maaf, halaman yang Anda cari tidak ditemukan di portal resmi ' . $schoolSetting->name . '.')

@section('content')
    <section class="relative overflow-hidden py-16 sm:py-24">
        <!-- Decorative Islamic Modern Tech Background -->
        <div class="pointer-events-none absolute inset-0 bg-cyber-grid opacity-75" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -top-24 -left-24 h-72 w-72 rounded-full bg-emerald-200/45 blur-[90px]" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-24 -right-24 h-80 w-80 rounded-full bg-amber-100/60 blur-[100px]" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="glass-card rounded-3xl px-6 py-12 text-center sm:px-12 sm:py-16">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl border border-emerald-200/80 bg-emerald-50 text-emerald-700 shadow-sm">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                    </svg>
                </div>

                <div class="mt-6 inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-4 py-1.5 font-mono text-xs font-bold uppercase tracking-wider text-emerald-800">
                    <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                    <span>404 • HALAMAN TIDAK DITEMUKAN</span>
                </div>

                <p class="mt-5 font-mono text-6xl font-extrabold tracking-tight text-gradient-tech sm:text-7xl" aria-hidden="true">
                    404
                </p>

                <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                    Halaman Tidak Ditemukan
                </h1>

                <p class="mx-auto mt-4 max-w-xl text-base leading-relaxed text-slate-600 sm:text-lg">
                    Maaf, halaman yang Anda cari mungkin telah dipindahkan, dihapus, atau alamat URL-nya kurang tepat.
                </p>

                <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                    <a
                        href="{{ route('home') }}"
                        class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-emerald-700 to-teal-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-900/20 transition hover:brightness-110"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Kembali ke Beranda</span>
                    </a>

                    <a
                        href="{{ route('spmb.create') }}"
                        class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-white px-6 py-3 text-sm font-semibold text-emerald-900 shadow-sm transition hover:border-emerald-500 hover:bg-emerald-50/50"
                    >
                        <span>Pendaftaran SPMB</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>

                <div class="mt-6 border-t border-emerald-100 pt-6">
                    <a
                        href="{{ route('news.index') }}"
                        class="inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-700 transition hover:text-emerald-900"
                    >
                        <span>Berita &amp; Pengumuman</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
