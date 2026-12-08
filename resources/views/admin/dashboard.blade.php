@extends('layouts.admin')

@section('title', 'Dashboard V22')
@section('page_title', 'Dashboard V22')

@section('content')
    @php
        $totalPublishedItems = $stats['majors'] + $stats['achievements'] + $stats['activities'] + $stats['news_published'];
        $newsTotal = max(1, $stats['news_published'] + $stats['news_draft']);
        $publishedPct = (int) round(($stats['news_published'] / $newsTotal) * 100);
        $today = now();
        $weekDays = collect(range(-3, 2))->map(fn ($offset) => $today->copy()->addDays($offset));
    @endphp

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
        <!-- Left Bento Workspace (8/12) -->
        <div class="min-w-0 space-y-5 xl:col-span-8">
            <!-- Top Dark Forest Banner (Hero V22) -->
            <div class="v22-dark-card rounded-3xl p-6 text-white">
                <div class="flex flex-wrap items-center justify-between gap-5">
                    <div class="max-w-lg">
                        <h2 class="text-xl font-bold tracking-tight sm:text-2xl">
                            Kelola Website <span class="italic font-serif text-[#7be3b5]">lebih mudah</span> bersama CMS
                        </h2>
                        <p class="mt-1.5 text-xs leading-relaxed text-emerald-100/75">
                            Perbarui informasi SPMB 2027-2028, berita sekolah, prestasi santri, galeri kegiatan, serta data guru secara langsung.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a
                            href="{{ route('admin.news.create') }}"
                            class="inline-flex items-center gap-2 rounded-full bg-[#f3a26d] px-4 py-2 text-xs font-extrabold text-[#10241c] shadow-md transition hover:brightness-105"
                        >
                            <span>+ Tambah Berita</span>
                        </a>
                        <div class="flex items-center -space-x-2">
                            @foreach ($recentTeachers->take(3) as $t)
                                @php
                                    $init = collect(explode(' ', trim($t->name)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
                                @endphp
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-full border-2 border-[#10241c] bg-emerald-200 text-[10px] font-extrabold text-[#10241c]" title="{{ $t->name }}">
                                    {{ $init ?: 'GR' }}
                                </span>
                            @endforeach
                            <span class="inline-flex h-8 items-center rounded-full border border-emerald-300/25 bg-white/10 px-2.5 text-[11px] font-semibold text-emerald-100">
                                {{ $stats['teachers'] }} guru
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Middle Row: 3 Bento Cards -->
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <!-- Card 1: Pimpinan & Guru -->
                <div class="v22-bento-card rounded-3xl p-5 md:col-span-5">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-extrabold text-slate-900">Tenaga Pendidik</h3>
                        <a href="{{ route('admin.teachers.index') }}" class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-800 hover:bg-emerald-100">
                            Kelola
                        </a>
                    </div>
                    <div class="mt-4 grid grid-cols-3 gap-3">
                        @forelse ($recentTeachers->take(6) as $teacher)
                            @php
                                $initials = collect(explode(' ', trim($teacher->name)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
                            @endphp
                            <div class="text-center">
                                @if ($teacher->photo_path)
                                    <img src="{{ $teacher->photo_path }}" alt="{{ $teacher->name }}" class="mx-auto h-11 w-11 rounded-full border border-emerald-100 object-cover bg-slate-100">
                                @else
                                    <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-emerald-100 font-mono text-xs font-extrabold text-emerald-900">
                                        {{ $initials ?: 'GR' }}
                                    </div>
                                @endif
                                <p class="mt-1.5 truncate text-[11px] font-semibold text-slate-700">{{ $teacher->name }}</p>
                            </div>
                        @empty
                            <p class="col-span-3 text-xs text-slate-500">Belum ada data guru.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Card 2: Total Konten + Progress -->
                <div class="v22-bento-card rounded-3xl p-5 md:col-span-4 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-500">Konten Aktif</span>
                        <a href="{{ route('admin.news.index') }}" class="text-slate-400 hover:text-slate-700" aria-label="Lihat Berita">&rarr;</a>
                    </div>
                    <div class="mt-2">
                        <p class="text-3xl font-extrabold tracking-tight text-slate-900">{{ $totalPublishedItems }}</p>
                        <p class="text-[11px] text-slate-500">Item publikasi di website</p>
                    </div>
                    <div class="mt-4 space-y-2">
                        <div class="flex h-2.5 w-full overflow-hidden rounded-full bg-slate-100 gap-0.5">
                            <div class="bg-[#10241c] rounded-full" style="width: 48%"></div>
                            <div class="bg-[#4eb88a] rounded-full" style="width: 30%"></div>
                            <div class="bg-[#f3a26d] rounded-full" style="width: 22%"></div>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-slate-600">
                            <span>Berita: <strong>{{ $stats['news_published'] }}</strong></span>
                            <span>Galeri: <strong>{{ $stats['activities'] }}</strong></span>
                            <span>Prestasi: <strong>{{ $stats['achievements'] }}</strong></span>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Impact / Portal Digital -->
                <div class="v22-bento-card rounded-3xl p-5 md:col-span-3 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-700">Portal</span>
                        <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-800">Aktif</span>
                    </div>
                    <div class="my-3 flex items-end justify-center gap-3 h-24">
                        <div class="flex flex-col items-center gap-1">
                            <div class="w-8 h-16 rounded-full bg-gradient-to-t from-[#10241c] to-[#7be3b5]"></div>
                            <span class="text-[10px] font-bold text-slate-600">CBT</span>
                        </div>
                        <div class="flex flex-col items-center gap-1">
                            <div class="w-8 h-12 rounded-full bg-gradient-to-t from-[#f3a26d] to-[#fde68a]"></div>
                            <span class="text-[10px] font-bold text-slate-600">LMS</span>
                        </div>
                    </div>
                    <a href="{{ route('admin.settings.edit') }}" class="text-center text-[11px] font-bold text-emerald-800 hover:underline">
                        Atur URL Portal &rarr;
                    </a>
                </div>
            </div>

            <!-- Bottom Row: Statistics + Quick Actions -->
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="v22-bento-card rounded-3xl p-5 md:col-span-7">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-extrabold text-slate-900">Statistik Publikasi</h3>
                        <div class="flex items-center gap-1 rounded-full bg-slate-100 p-0.5 text-[11px] font-semibold">
                            <span class="rounded-full bg-[#10241c] px-2.5 py-0.5 text-white">Terbit</span>
                            <span class="px-2.5 py-0.5 text-slate-600">{{ $stats['news_draft'] }} Draft</span>
                        </div>
                    </div>

                    <div class="mt-4 flex items-baseline gap-2">
                        <span class="text-3xl font-extrabold text-slate-900">{{ $publishedPct }}%</span>
                        <span class="text-xs text-slate-500">artikel berstatus terbit ({{ $stats['news_published'] }}/{{ $newsTotal }})</span>
                    </div>

                    <!-- Segmented V22 Bar -->
                    <div class="mt-3 grid grid-cols-12 gap-1">
                        @for ($i = 1; $i <= 12; $i++)
                            <div class="h-3.5 rounded-sm {{ ($i / 12) * 100 <= $publishedPct ? 'bg-[#10241c]' : 'bg-emerald-100' }}"></div>
                        @endfor
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <a href="{{ route('admin.majors.index') }}" class="rounded-2xl bg-[#f5f6f1] p-4 transition hover:bg-emerald-50">
                            <p class="text-2xl font-extrabold text-slate-900">{{ $stats['majors'] }}</p>
                            <p class="mt-0.5 text-xs font-medium text-slate-600">Konsentrasi Keahlian</p>
                        </a>
                        <a href="{{ route('admin.achievements.index') }}" class="rounded-2xl bg-[#f5f6f1] p-4 transition hover:bg-amber-50">
                            <p class="text-2xl font-extrabold text-slate-900">{{ $stats['achievements'] }}</p>
                            <p class="mt-0.5 text-xs font-medium text-slate-600">Prestasi Siswa</p>
                        </a>
                    </div>
                </div>

                <div class="flex flex-col gap-4 md:col-span-5">
                    <a href="{{ route('admin.settings.edit') }}" class="v22-dark-card flex items-center justify-between rounded-3xl p-4 text-white transition hover:brightness-110">
                        <div class="rounded-full bg-white px-4 py-2 text-xs font-bold text-slate-900">
                            Pengaturan Sekolah &amp; Logo
                        </div>
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#7be3b5] text-sm font-extrabold text-[#10241c]">
                            &rarr;
                        </span>
                    </a>

                    <div class="v22-bento-card flex-1 rounded-3xl p-5 flex flex-col justify-between bg-gradient-to-br from-white via-[#f7faf8] to-amber-50/60">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-extrabold text-slate-900">Keamanan &amp; SPMB</span>
                                <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[10px] font-bold text-amber-800">2027/2028</span>
                            </div>
                            <ul class="mt-3 space-y-1.5 text-xs text-slate-600">
                                <li>&check; 3 Konsentrasi Keahlian aktif</li>
                                <li>&check; Upload gambar aman (JPG/PNG/WebP)</li>
                                <li>&check; Rate limit login &amp; security headers</li>
                            </ul>
                        </div>
                        <a
                            href="{{ route('admin.password.edit') }}"
                            class="mt-4 inline-flex items-center justify-center rounded-full bg-[#b9f3d6] px-4 py-2 text-xs font-bold text-[#10241c] transition hover:bg-[#9eeac4]"
                        >
                            Ubah Kata Sandi Admin
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Warm-Cream Panel (4/12) -->
        <div class="v22-cream-panel min-w-0 rounded-3xl p-5 space-y-5 xl:col-span-4">
            <!-- Calendar Strip -->
            <div>
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-extrabold text-slate-900">{{ $today->translatedFormat('F, Y') }}</h3>
                    <span class="rounded-full bg-white px-2.5 py-1 text-[11px] font-bold text-slate-600 border border-slate-200">
                        Hari Ini
                    </span>
                </div>
                <div class="mt-3 grid grid-cols-6 gap-1.5 text-center">
                    @foreach ($weekDays as $day)
                        @php $isToday = $day->isSameDay($today); @endphp
                        <div class="rounded-2xl py-2 text-xs {{ $isToday ? 'bg-[#10241c] text-white shadow-md' : 'bg-white/70 text-slate-600' }}">
                            <span class="block text-[10px] {{ $isToday ? 'text-emerald-300' : 'text-slate-400' }}">{{ $day->translatedFormat('D') }}</span>
                            <span class="mt-0.5 block font-extrabold">{{ $day->format('d') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Galeri Terbaru -->
            <div>
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-extrabold text-slate-900">Galeri Terbaru</h3>
                    <a href="{{ route('admin.activities.index') }}" class="text-xs font-bold text-emerald-800 hover:underline">Semua</a>
                </div>
                <div class="mt-3 grid grid-cols-3 gap-2.5">
                    @forelse ($recentActivities as $activity)
                        <a href="{{ route('admin.activities.edit', $activity) }}" class="group rounded-2xl bg-white p-2 border border-slate-200/70 transition hover:border-emerald-400">
                            <img src="{{ $activity->image_path }}" alt="{{ $activity->title }}" class="h-14 w-full rounded-xl object-cover bg-slate-900">
                            <p class="mt-1.5 line-clamp-2 text-[10px] font-bold leading-tight text-slate-800 group-hover:text-emerald-800">
                                {{ $activity->title }}
                            </p>
                        </a>
                    @empty
                        <p class="col-span-3 text-xs text-slate-500">Belum ada galeri.</p>
                    @endforelse
                </div>
            </div>

            <!-- Notifikasi / Berita Terbaru -->
            <div>
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-extrabold text-slate-900">Berita &amp; Pengumuman Terbaru</h3>
                    <a href="{{ route('admin.news.index') }}" class="text-xs font-bold text-emerald-800 hover:underline">Kelola</a>
                </div>

                <div class="mt-3 space-y-2.5">
                    @forelse ($recentNews as $item)
                        <div class="flex items-center justify-between gap-2.5 rounded-2xl bg-white p-3 border border-slate-200/70">
                            <div class="min-w-0">
                                <p class="truncate text-xs font-bold text-slate-900">{{ $item->title }}</p>
                                <p class="mt-0.5 text-[10px] font-medium text-slate-500">
                                    {{ $item->type === 'announcement' ? 'Pengumuman' : 'Berita' }} &bull;
                                    <span class="{{ $item->status === 'published' ? 'text-emerald-700 font-bold' : 'text-amber-700 font-bold' }}">
                                        {{ $item->status }}
                                    </span>
                                </p>
                            </div>
                            <a
                                href="{{ route('admin.news.edit', $item) }}"
                                class="shrink-0 rounded-full bg-[#10241c] px-3 py-1 text-[10px] font-bold text-white transition hover:bg-emerald-800"
                            >
                                Edit
                            </a>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Belum ada artikel.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
