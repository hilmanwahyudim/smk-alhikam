@extends('layouts.admin')

@section('title', 'Dashboard V22')
@section('page_title', 'Dashboard V22')

@section('content')
    @php
        $totalPublishedItems = $stats['majors'] + $stats['achievements'] + $stats['activities'] + $stats['news_published'];
        $newsTotal = max(1, $stats['news_published'] + $stats['news_draft']);
        $publishedPct = (int) round(($stats['news_published'] / $newsTotal) * 100);
        $barItems = [
            ['label' => 'Jurusan', 'value' => $stats['majors'], 'highlight' => false],
            ['label' => 'Berita', 'value' => $stats['news_published'], 'highlight' => true],
            ['label' => 'Draft', 'value' => $stats['news_draft'], 'highlight' => false],
            ['label' => 'Galeri', 'value' => $stats['activities'], 'highlight' => false],
            ['label' => 'Prestasi', 'value' => $stats['achievements'], 'highlight' => false],
            ['label' => 'Guru', 'value' => $stats['teachers'], 'highlight' => false],
            ['label' => 'Total', 'value' => $totalPublishedItems, 'highlight' => false],
        ];
        $maxBar = max(1, collect($barItems)->max('value'));
    @endphp

    <div class="space-y-5">
        <!-- Top Hero Banner (Pertahankan warna #6abcd2) + Profile Header Strip -->
        <div class="v22-bento-card overflow-hidden rounded-3xl">
            <div class="v22-dark-card p-6 text-[#0a2229]">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="max-w-xl">
                        <h2 class="text-xl font-bold tracking-tight sm:text-2xl">
                            Kelola Website <span class="italic font-serif text-white">lebih mudah</span> bersama CMS
                        </h2>
                        <p class="mt-1 text-xs leading-relaxed text-[#0a2229]/85">
                            Perbarui informasi SPMB 2027-2028, berita sekolah, prestasi siswa, galeri kegiatan, serta data guru secara langsung.
                        </p>
                    </div>
                    <a
                        href="{{ route('admin.news.create') }}"
                        class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-xs font-extrabold text-[#0a2229] shadow-md transition hover:bg-slate-50"
                    >
                        + Tambah Berita
                    </a>
                </div>
            </div>

            <!-- School Profile Strip -->
            <div class="flex flex-wrap items-center justify-between gap-4 bg-white px-6 py-4">
                <div class="flex items-center gap-4 min-w-0">
                    @if ($schoolSetting->logo_path)
                        <img
                            src="{{ $schoolSetting->logo_path }}"
                            alt="Logo {{ $schoolSetting->name }}"
                            class="-mt-10 h-16 w-16 shrink-0 rounded-full border-4 border-white bg-slate-900 object-contain p-1.5 shadow-md"
                        >
                    @else
                        <div class="-mt-10 flex h-16 w-16 shrink-0 items-center justify-center rounded-full border-4 border-white bg-[#6abcd2] text-lg font-extrabold text-[#0a2229] shadow-md">
                            AH
                        </div>
                    @endif
                    <div class="min-w-0">
                        <h3 class="truncate text-lg font-extrabold text-slate-900">{{ $schoolSetting->name }}</h3>
                        <p class="truncate text-xs font-medium text-slate-500">{{ $schoolSetting->tagline }}</p>
                        <div class="mt-1 flex flex-wrap items-center gap-x-4 gap-y-1 text-[11px] text-slate-500">
                            @if ($schoolSetting->address)
                                <span>{{ $schoolSetting->address }}</span>
                            @endif
                            @if ($schoolSetting->email)
                                <span>{{ $schoolSetting->email }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Aktif
                    </span>
                    <a
                        href="{{ route('admin.settings.edit') }}"
                        class="inline-flex items-center gap-1.5 rounded-full bg-[#0a2229] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#123842]"
                    >
                        Edit Profil
                    </a>
                </div>
            </div>
        </div>

        <!-- Row 1: 5 Stat Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
            <a href="{{ route('admin.spmb.index') }}" class="v22-bento-card rounded-3xl p-5 transition hover:-translate-y-0.5 ring-1 ring-[#6abcd2]/40">
                <p class="text-xs font-semibold text-[#0e7490]">Pendaftar SPMB</p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ $stats['spmb_registrations'] }}</p>
                <p class="mt-1 text-[11px] text-slate-500">{{ $stats['spmb_pending'] }} menunggu verifikasi</p>
            </a>

            <a href="{{ route('admin.news.index') }}" class="v22-bento-card rounded-3xl p-5 transition hover:-translate-y-0.5">
                <p class="text-xs font-semibold text-slate-500">Berita &amp; Pengumuman</p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ $stats['news_published'] }}</p>
                <p class="mt-1 text-[11px] text-slate-500">{{ $stats['news_draft'] }} draft belum terbit</p>
            </a>

            <a href="{{ route('admin.activities.index') }}" class="v22-bento-card rounded-3xl p-5 transition hover:-translate-y-0.5">
                <p class="text-xs font-semibold text-slate-500">Galeri Kegiatan</p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ $stats['activities'] }}</p>
                <p class="mt-1 text-[11px] text-slate-500">Dokumentasi foto sekolah</p>
            </a>

            <a href="{{ route('admin.achievements.index') }}" class="v22-bento-card rounded-3xl p-5 transition hover:-translate-y-0.5">
                <p class="text-xs font-semibold text-slate-500">Prestasi Siswa</p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ $stats['achievements'] }}</p>
                <p class="mt-1 text-[11px] text-slate-500">Capaian kejuaraan tercatat</p>
            </a>

            <a href="{{ route('admin.teachers.index') }}" class="v22-bento-card rounded-3xl p-5 transition hover:-translate-y-0.5">
                <p class="text-xs font-semibold text-slate-500">Tenaga Pendidik</p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ $stats['teachers'] }}</p>
                <p class="mt-1 text-[11px] text-slate-500">Guru &amp; pembimbing aktif</p>
            </a>
        </div>

        <!-- Row 2: Tentang Sekolah (Left) + Ringkasan Konten Bar Chart (Right) -->
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-12">
            <div class="v22-bento-card rounded-3xl p-6 lg:col-span-7 flex flex-col justify-between">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Tentang Sekolah</h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-slate-600">
                        {{ $schoolSetting->vision }}
                    </p>
                    <p class="mt-2 text-xs leading-relaxed text-slate-500">
                        {{ \Illuminate\Support\Str::limit($schoolSetting->history, 180) }}
                    </p>
                </div>

                <div class="mt-5 pt-4 border-t border-slate-100">
                    <p class="text-xs font-bold text-slate-500">Fokus &amp; Portal Terhubung</p>
                    <div class="mt-2.5 flex flex-wrap gap-2">
                        <a href="{{ route('admin.majors.index') }}" class="inline-flex items-center gap-1.5 rounded-full bg-[#0a2229] px-3.5 py-1.5 text-xs font-bold text-white hover:opacity-90">
                            &check; {{ $stats['majors'] }} Jurusan (PPLG)
                        </a>
                        <a href="{{ $schoolSetting->cbt_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-full bg-[#2b4c56] px-3.5 py-1.5 text-xs font-bold text-white hover:opacity-90">
                            &check; Portal CBT
                        </a>
                        <a href="{{ $schoolSetting->elearning_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-full bg-[#5b737b] px-3.5 py-1.5 text-xs font-bold text-white hover:opacity-90">
                            &check; E-Learning
                        </a>
                        <a href="{{ route('admin.password.edit') }}" class="inline-flex items-center gap-1.5 rounded-full bg-[#6abcd2]/25 px-3.5 py-1.5 text-xs font-bold text-[#0a2229] hover:bg-[#6abcd2]/40">
                            Ubah Password Admin
                        </a>
                    </div>
                </div>
            </div>

            <div class="v22-bento-card rounded-3xl p-6 lg:col-span-5 flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-extrabold text-slate-900">Distribusi Konten</h3>
                    <span class="font-mono text-sm font-extrabold text-slate-900">{{ $totalPublishedItems }} item</span>
                </div>

                <div class="mt-6 grid grid-cols-7 items-end gap-2.5 h-36">
                    @foreach ($barItems as $bar)
                        @php
                            $heightPct = max(18, (int) round(($bar['value'] / $maxBar) * 100));
                        @endphp
                        <div class="flex h-full flex-col items-center justify-end gap-2">
                            <span class="font-mono text-[10px] font-bold {{ $bar['highlight'] ? 'rounded-full bg-[#0a2229] px-1.5 py-0.5 text-white' : 'text-slate-500' }}">
                                {{ $bar['value'] }}
                            </span>
                            <div class="relative flex h-24 w-full max-w-[26px] items-end rounded-full bg-slate-100 p-0.5 overflow-hidden">
                                <div
                                    class="w-full rounded-full transition-all {{ $bar['highlight'] ? 'bg-[#0d9488]' : 'bg-[#f6b187]' }}"
                                    style="height: {{ $heightPct }}%"
                                ></div>
                            </div>
                            <span class="text-[10px] font-semibold text-slate-500 truncate max-w-full">{{ $bar['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Row 3: Aktivitas Terbaru (Left) + Tim Guru (Right) -->
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-12">
            <div class="v22-bento-card rounded-3xl p-6 lg:col-span-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-extrabold text-slate-900">Aktivitas Terbaru</h3>
                    <a href="{{ route('admin.news.index') }}" class="text-xs font-bold text-[#0e7490] hover:underline">Kelola Semua</a>
                </div>

                <div class="mt-4 divide-y divide-slate-100">
                    @forelse ($recentNews as $item)
                        <div class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#6abcd2]/20 text-xs font-extrabold text-[#0a2229]">
                                    {{ $item->type === 'announcement' ? 'PG' : 'BR' }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-bold text-slate-900">{{ $item->title }}</p>
                                    <p class="mt-0.5 text-[11px] text-slate-500">
                                        {{ $item->type === 'announcement' ? 'Pengumuman' : 'Berita' }} &bull;
                                        <span class="{{ $item->status === 'published' ? 'text-emerald-700 font-semibold' : 'text-amber-700 font-semibold' }}">
                                            {{ $item->status }}
                                        </span>
                                        @if ($item->published_at)
                                            &bull; {{ $item->published_at->translatedFormat('d M Y') }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <a
                                href="{{ route('admin.news.edit', $item) }}"
                                class="shrink-0 rounded-full bg-slate-100 px-3 py-1 text-[11px] font-bold text-slate-700 hover:bg-[#6abcd2]/30 hover:text-[#0a2229] transition"
                            >
                                Edit
                            </a>
                        </div>
                    @empty
                        <p class="py-4 text-xs text-slate-500">Belum ada artikel terbaru.</p>
                    @endforelse
                </div>
            </div>

            <div class="v22-bento-card rounded-3xl p-6 lg:col-span-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-extrabold text-slate-900">Tim Guru &amp; Staf</h3>
                    <a href="{{ route('admin.teachers.index') }}" class="text-xs font-bold text-[#0e7490] hover:underline">Kelola Guru</a>
                </div>

                <div class="mt-4 divide-y divide-slate-100">
                    @forelse ($recentTeachers->take(5) as $teacher)
                        @php
                            $initials = collect(explode(' ', trim($teacher->name)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
                        @endphp
                        <div class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                            <div class="flex items-center gap-3 min-w-0">
                                @if ($teacher->photo_path)
                                    <img src="{{ $teacher->photo_path }}" alt="{{ $teacher->name }}" class="h-9 w-9 shrink-0 rounded-full border border-slate-200 object-cover bg-slate-100">
                                @else
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#6abcd2]/20 font-mono text-xs font-extrabold text-[#0a2229]">
                                        {{ $initials ?: 'GR' }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-bold text-slate-900">{{ $teacher->name }}</p>
                                    <p class="truncate text-[11px] text-slate-500">{{ $teacher->position }}{{ $teacher->subject ? ' • ' . $teacher->subject : '' }}</p>
                                </div>
                            </div>
                            <a
                                href="{{ route('admin.teachers.edit', $teacher) }}"
                                class="shrink-0 rounded-full bg-slate-100 px-3 py-1 text-[11px] font-bold text-slate-700 hover:bg-[#6abcd2]/30 hover:text-[#0a2229] transition"
                            >
                                Edit
                            </a>
                        </div>
                    @empty
                        <p class="py-4 text-xs text-slate-500">Belum ada data guru.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
