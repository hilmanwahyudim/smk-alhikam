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
        <!-- Top Hero Banner (White Glassmorphism) + Profile Header Strip -->
        <div class="v22-bento-card overflow-hidden rounded-3xl">
            <div class="v22-dark-card rounded-none border-x-0 border-t-0 border-b border-white/80 p-6 text-slate-900 shadow-none">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="max-w-xl">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-sky-200/80 bg-sky-500/12 px-2.5 py-0.5 font-mono text-[10px] font-bold uppercase tracking-widest text-sky-800">
                            Panel Administrasi Sekolah
                        </span>
                        <h2 class="mt-2 text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">
                            Kelola Website <span class="italic font-serif text-sky-700">lebih mudah</span> bersama CMS
                        </h2>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
                            Perbarui informasi SPMB 2027-2028, berita sekolah, prestasi siswa, galeri kegiatan, serta data guru secara langsung.
                        </p>
                    </div>
                    <a
                        href="{{ route('admin.news.create') }}"
                        class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-sky-600 to-teal-600 px-4 py-2 text-xs font-extrabold text-white shadow-md shadow-sky-600/20 transition hover:brightness-105"
                    >
                        + Tambah Berita
                    </a>
                </div>
            </div>

            <!-- School Profile Strip -->
            <div class="flex flex-wrap items-center justify-between gap-4 bg-white/55 px-6 py-4">
                <div class="flex items-center gap-4 min-w-0">
                    @if ($schoolSetting->logo_path)
                        <img
                            src="{{ $schoolSetting->logo_path }}"
                            alt="Logo {{ $schoolSetting->name }}"
                            class="-mt-10 h-16 w-16 shrink-0 rounded-full border-4 border-white/95 bg-white object-contain p-1.5 shadow-md"
                        >
                    @else
                        <div class="-mt-10 flex h-16 w-16 shrink-0 items-center justify-center rounded-full border-4 border-white/95 bg-gradient-to-br from-sky-500 to-teal-500 text-lg font-extrabold text-white shadow-md">
                            AH
                        </div>
                    @endif
                    <div class="min-w-0">
                        <h3 class="truncate text-lg font-extrabold text-slate-900">{{ $schoolSetting->name }}</h3>
                        <p class="truncate text-xs font-medium text-slate-600">{{ $schoolSetting->tagline }}</p>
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
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200/80 bg-emerald-500/12 px-3 py-1.5 text-xs font-bold text-emerald-800">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Aktif
                    </span>
                    <a
                        href="{{ route('admin.settings.edit') }}"
                        class="inline-flex items-center gap-1.5 rounded-full bg-slate-900 px-4 py-2 text-xs font-bold text-white shadow-xs transition hover:bg-slate-800"
                    >
                        Edit Profil
                    </a>
                </div>
            </div>
        </div>

        <!-- Row 1: 6 Stat Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
            <a href="{{ route('admin.spmb.index') }}" class="v22-bento-card rounded-3xl p-5 transition hover:-translate-y-0.5 ring-1 ring-sky-300/60">
                <p class="text-xs font-bold text-sky-700">Pendaftar SPMB</p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ $stats['spmb_registrations'] }}</p>
                <p class="mt-1 text-[11px] text-slate-500">{{ $stats['spmb_pending'] }} menunggu verifikasi</p>
            </a>

            <a href="{{ route('admin.messages.index') }}" class="v22-bento-card rounded-3xl p-5 transition hover:-translate-y-0.5 {{ $unreadMessagesCount > 0 ? 'ring-1 ring-amber-300/80' : '' }}">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-bold {{ $unreadMessagesCount > 0 ? 'text-amber-700' : 'text-slate-600' }}">Kotak Pesan</p>
                    @if ($unreadMessagesCount > 0)
                        <span class="rounded-full bg-rose-500 px-2 py-0.5 font-mono text-[10px] font-extrabold text-white">
                            {{ $unreadMessagesCount }} baru
                        </span>
                    @endif
                </div>
                <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ $totalMessagesCount }}</p>
                <p class="mt-1 text-[11px] text-slate-500">{{ $unreadMessagesCount }} belum dibaca</p>
            </a>

            <a href="{{ route('admin.news.index') }}" class="v22-bento-card rounded-3xl p-5 transition hover:-translate-y-0.5">
                <p class="text-xs font-semibold text-slate-600">Berita &amp; Pengumuman</p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ $stats['news_published'] }}</p>
                <p class="mt-1 text-[11px] text-slate-500">{{ $stats['news_draft'] }} draft belum terbit</p>
            </a>

            <a href="{{ route('admin.activities.index') }}" class="v22-bento-card rounded-3xl p-5 transition hover:-translate-y-0.5">
                <p class="text-xs font-semibold text-slate-600">Galeri Kegiatan</p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ $stats['activities'] }}</p>
                <p class="mt-1 text-[11px] text-slate-500">Dokumentasi foto sekolah</p>
            </a>

            <a href="{{ route('admin.achievements.index') }}" class="v22-bento-card rounded-3xl p-5 transition hover:-translate-y-0.5">
                <p class="text-xs font-semibold text-slate-600">Prestasi Siswa</p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ $stats['achievements'] }}</p>
                <p class="mt-1 text-[11px] text-slate-500">Capaian kejuaraan tercatat</p>
            </a>

            <a href="{{ route('admin.teachers.index') }}" class="v22-bento-card rounded-3xl p-5 transition hover:-translate-y-0.5">
                <p class="text-xs font-semibold text-slate-600">Tenaga Pendidik</p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ $stats['teachers'] }}</p>
                <p class="mt-1 text-[11px] text-slate-500">Guru &amp; pembimbing aktif</p>
            </a>
        </div>

        <!-- Row 2: Tentang Sekolah (Left) + Ringkasan Konten Bar Chart (Right) -->
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-12">
            <div class="v22-bento-card rounded-3xl p-6 lg:col-span-7 flex flex-col justify-between">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Tentang Sekolah</h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-slate-700">
                        {{ $schoolSetting->vision }}
                    </p>
                    <p class="mt-2 text-xs leading-relaxed text-slate-600">
                        {{ \Illuminate\Support\Str::limit($schoolSetting->history, 180) }}
                    </p>
                </div>

                <div class="mt-5 pt-4 border-t border-slate-200/70">
                    <p class="text-xs font-bold text-slate-600">Fokus &amp; Portal Terhubung</p>
                    <div class="mt-2.5 flex flex-wrap gap-2">
                        <a href="{{ route('admin.majors.index') }}" class="inline-flex items-center gap-1.5 rounded-full bg-slate-900 px-3.5 py-1.5 text-xs font-bold text-white shadow-2xs hover:bg-slate-800 transition">
                            &check; {{ $stats['majors'] }} Jurusan (PPLG)
                        </a>
                        <a href="{{ $schoolSetting->cbt_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-full bg-sky-600 px-3.5 py-1.5 text-xs font-bold text-white shadow-2xs hover:bg-sky-700 transition">
                            &check; Portal CBT
                        </a>
                        <a href="{{ $schoolSetting->elearning_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-full bg-teal-600 px-3.5 py-1.5 text-xs font-bold text-white shadow-2xs hover:bg-teal-700 transition">
                            &check; E-Learning
                        </a>
                        <a href="{{ route('admin.password.edit') }}" class="inline-flex items-center gap-1.5 rounded-full border border-sky-200/80 bg-sky-500/12 px-3.5 py-1.5 text-xs font-bold text-sky-900 hover:bg-sky-500/20 transition">
                            Ubah Password Admin
                        </a>
                    </div>
                </div>
            </div>

            <div class="v22-bento-card rounded-3xl p-6 lg:col-span-5 flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-extrabold text-slate-900">Distribusi Konten</h3>
                    <span class="rounded-full border border-sky-200/80 bg-sky-500/12 px-2.5 py-0.5 font-mono text-xs font-extrabold text-sky-900">{{ $totalPublishedItems }} item</span>
                </div>

                <div class="mt-6 grid grid-cols-7 items-end gap-2.5 h-36">
                    @foreach ($barItems as $bar)
                        @php
                            $heightPct = max(18, (int) round(($bar['value'] / $maxBar) * 100));
                        @endphp
                        <div class="flex h-full flex-col items-center justify-end gap-2">
                            <span class="font-mono text-[10px] font-bold {{ $bar['highlight'] ? 'rounded-full bg-sky-600 px-1.5 py-0.5 text-white shadow-2xs' : 'text-slate-600' }}">
                                {{ $bar['value'] }}
                            </span>
                            <div class="relative flex h-24 w-full max-w-[26px] items-end rounded-full border border-white/80 bg-slate-200/55 p-0.5 overflow-hidden">
                                <div
                                    class="w-full rounded-full transition-all {{ $bar['highlight'] ? 'bg-gradient-to-t from-sky-600 to-teal-400' : 'bg-gradient-to-t from-sky-300 to-emerald-200' }}"
                                    style="height: {{ $heightPct }}%"
                                ></div>
                            </div>
                            <span class="text-[10px] font-semibold text-slate-600 truncate max-w-full">{{ $bar['label'] }}</span>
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
                    <a href="{{ route('admin.news.index') }}" class="text-xs font-bold text-sky-700 hover:text-sky-900 hover:underline">Kelola Semua</a>
                </div>

                <div class="mt-4 divide-y divide-slate-200/60">
                    @forelse ($recentNews as $item)
                        <div class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-sky-200/70 bg-sky-500/12 text-xs font-extrabold text-sky-900">
                                    {{ $item->type === 'announcement' ? 'PG' : 'BR' }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-bold text-slate-900">{{ $item->title }}</p>
                                    <p class="mt-0.5 text-[11px] text-slate-600">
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
                                class="shrink-0 rounded-full border border-slate-200/80 bg-white/75 px-3 py-1 text-[11px] font-bold text-slate-700 hover:border-sky-300 hover:bg-sky-50/90 hover:text-sky-800 transition"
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
                    <a href="{{ route('admin.teachers.index') }}" class="text-xs font-bold text-sky-700 hover:text-sky-900 hover:underline">Kelola Guru</a>
                </div>

                <div class="mt-4 divide-y divide-slate-200/60">
                    @forelse ($recentTeachers->take(5) as $teacher)
                        @php
                            $initials = collect(explode(' ', trim($teacher->name)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
                        @endphp
                        <div class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                            <div class="flex items-center gap-3 min-w-0">
                                @if ($teacher->photo_path)
                                    <img src="{{ $teacher->photo_path }}" alt="{{ $teacher->name }}" class="h-9 w-9 shrink-0 rounded-full border border-white/90 object-cover bg-white shadow-2xs">
                                @else
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-sky-200/70 bg-sky-500/12 font-mono text-xs font-extrabold text-sky-900">
                                        {{ $initials ?: 'GR' }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-bold text-slate-900">{{ $teacher->name }}</p>
                                    <p class="truncate text-[11px] text-slate-600">{{ $teacher->position }}{{ $teacher->subject ? ' • ' . $teacher->subject : '' }}</p>
                                </div>
                            </div>
                            <a
                                href="{{ route('admin.teachers.edit', $teacher) }}"
                                class="shrink-0 rounded-full border border-slate-200/80 bg-white/75 px-3 py-1 text-[11px] font-bold text-slate-700 hover:border-sky-300 hover:bg-sky-50/90 hover:text-sky-800 transition"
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
