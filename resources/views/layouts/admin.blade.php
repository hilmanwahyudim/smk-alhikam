@php
    $schoolSetting = $schoolSetting ?? \App\Models\SchoolSetting::current();
    $sidebarUnreadMessagesCount = \App\Models\ContactMessage::unread()->count();
    $menuItems = [
        ['label' => 'Dashboard', 'href' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard'), 'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'],
        ['label' => 'Pengaturan Sekolah', 'href' => Route::has('admin.settings.edit') ? route('admin.settings.edit') : '#', 'active' => request()->routeIs('admin.settings.*'), 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z'],
        ['label' => 'Jurusan', 'href' => Route::has('admin.majors.index') ? route('admin.majors.index') : '#', 'active' => request()->routeIs('admin.majors.*'), 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
        ['label' => 'Galeri Kegiatan', 'href' => Route::has('admin.activities.index') ? route('admin.activities.index') : '#', 'active' => request()->routeIs('admin.activities.*'), 'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
        ['label' => 'Prestasi', 'href' => Route::has('admin.achievements.index') ? route('admin.achievements.index') : '#', 'active' => request()->routeIs('admin.achievements.*'), 'icon' => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z'],
        ['label' => 'Karya Siswa', 'href' => Route::has('admin.works.index') ? route('admin.works.index') : '#', 'active' => request()->routeIs('admin.works.*'), 'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
        ['label' => 'Berita & Pengumuman', 'href' => Route::has('admin.news.index') ? route('admin.news.index') : '#', 'active' => request()->routeIs('admin.news.*'), 'icon' => 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z'],
        ['label' => 'Pendaftar SPMB', 'href' => Route::has('admin.spmb.index') ? route('admin.spmb.index') : '#', 'active' => request()->routeIs('admin.spmb.*'), 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01'],
        ['label' => 'Kotak Pesan', 'href' => Route::has('admin.messages.index') ? route('admin.messages.index') : '#', 'active' => request()->routeIs('admin.messages.*'), 'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'badge' => $sidebarUnreadMessagesCount],
        ['label' => 'Profil Guru', 'href' => Route::has('admin.teachers.index') ? route('admin.teachers.index') : '#', 'active' => request()->routeIs('admin.teachers.*'), 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
        ['label' => 'Mitra Industri', 'href' => Route::has('admin.partners.index') ? route('admin.partners.index') : '#', 'active' => request()->routeIs('admin.partners.*'), 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
        ['label' => 'Testimoni', 'href' => Route::has('admin.testimonials.index') ? route('admin.testimonials.index') : '#', 'active' => request()->routeIs('admin.testimonials.*'), 'icon' => 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z'],
        ['label' => 'Ubah Kata Sandi', 'href' => Route::has('admin.password.edit') ? route('admin.password.edit') : '#', 'active' => request()->routeIs('admin.password.*'), 'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard V22') — {{ $schoolSetting->name }}</title>
    @php
        $faviconUrl = $schoolSetting->logo_path ?: asset('images/dummy/logo-smk-alhikam.svg');
    @endphp
    <link rel="icon" href="{{ $faviconUrl }}">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen v22-canvas text-slate-900 font-sans antialiased">
    <div id="route-progress" class="v22-route-progress" aria-hidden="true"></div>
    <div x-data="{ sidebarOpen: false }" class="min-h-screen flex gap-4 p-3 sm:p-4 lg:p-5">
        <!-- Floating White Glassmorphism Sidebar V22 -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-[115%] lg:translate-x-0'"
            class="v22-sidebar fixed inset-y-3 left-3 z-40 w-64 rounded-3xl flex flex-col justify-between p-4 transition-transform duration-200 lg:static lg:inset-auto"
        >
            <div>
                <div class="flex items-center justify-between border-b border-slate-200/70 pb-4 px-1">
                    <div class="flex items-center gap-2.5">
                        @if ($schoolSetting->logo_path)
                            <img
                                src="{{ $schoolSetting->logo_path }}"
                                alt="Logo {{ $schoolSetting->name }}"
                                class="h-9 w-9 shrink-0 rounded-xl border border-white/90 bg-white/90 object-contain p-1 shadow-xs"
                            >
                        @else
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-sky-200/80 bg-sky-500/15 text-sky-700 font-extrabold text-sm">
                                //
                            </div>
                        @endif
                        <div class="min-w-0">
                            <span class="block truncate text-sm font-extrabold tracking-wide text-slate-900">{{ $schoolSetting->name }}</span>
                            <span class="block font-mono text-[10px] font-semibold uppercase tracking-widest text-sky-700">Dashboard V22</span>
                        </div>
                    </div>
                    <button
                        type="button"
                        @click="sidebarOpen = false"
                        class="rounded-lg border border-slate-200/80 bg-white/80 p-1.5 text-slate-700 hover:bg-white lg:hidden"
                        aria-label="Tutup sidebar"
                    >
                        &times;
                    </button>
                </div>

                <nav class="mt-5 space-y-1.5" aria-label="Menu Admin">
                    @foreach ($menuItems as $item)
                        <a
                            href="{{ $item['href'] }}"
                            class="group flex items-center gap-3 rounded-2xl px-3 py-2.5 text-xs font-bold transition {{ $item['active'] ? 'bg-sky-500/15 text-slate-900 ring-1 ring-sky-400/40 shadow-xs' : 'text-slate-700 hover:bg-white/75 hover:text-slate-900' }}"
                        >
                            <svg class="h-4 w-4 shrink-0 transition {{ $item['active'] ? 'text-sky-600' : 'text-slate-400 group-hover:text-sky-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}" />
                            </svg>
                            <span class="truncate flex-1">{{ $item['label'] }}</span>
                            @if (($item['badge'] ?? 0) > 0)
                                <span class="inline-flex min-w-5 items-center justify-center rounded-full bg-rose-500 px-1.5 py-0.5 font-mono text-[10px] font-extrabold leading-none text-white shadow-2xs">
                                    {{ $item['badge'] }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="border-t border-slate-200/70 pt-4 space-y-2">
                <a
                    href="{{ route('home') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="block rounded-2xl border border-slate-200/80 bg-white/75 px-3.5 py-2 text-center text-xs font-bold text-slate-800 shadow-2xs hover:border-sky-300/80 hover:bg-white hover:text-sky-800 transition"
                >
                    Lihat Website Publik &nearr;
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full rounded-2xl border border-rose-200/80 bg-rose-50/85 px-3.5 py-2 text-xs font-bold text-rose-700 hover:bg-rose-100/85 hover:border-rose-300 transition"
                    >
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-1 flex flex-col min-w-0 gap-4">
            <header class="v22-bento-card sticky top-3 z-30 flex items-center justify-between rounded-2xl px-4 py-3 sm:px-6">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="rounded-xl border border-slate-200/80 bg-white/80 px-2.5 py-1.5 text-sm text-slate-700 hover:bg-white lg:hidden"
                        aria-label="Buka menu"
                    >
                        &#9776;
                    </button>
                    <div>
                        <h1 class="text-base font-extrabold text-slate-900 sm:text-lg">@yield('page_title', 'Dashboard V22')</h1>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 text-xs">
                    <span class="hidden sm:inline font-mono text-slate-600">{{ auth()->user()?->email }}</span>
                    <span class="rounded-full border border-sky-200/80 bg-sky-500/15 px-3 py-1 font-bold text-sky-900">
                        Admin
                    </span>
                </div>
            </header>

            <main data-motion-main class="flex-1 space-y-5">
                @if ($flashMessage = session('status') ?? session('success'))
                    <div class="rounded-2xl border border-emerald-200/90 bg-emerald-50/85 backdrop-blur-md px-4 py-3 text-sm font-semibold text-emerald-900 shadow-xs">
                        {{ $flashMessage }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded-2xl border border-rose-200/90 bg-rose-50/85 backdrop-blur-md px-4 py-3 text-sm text-rose-800 shadow-xs">
                        <p class="font-semibold">Terdapat kesalahan input:</p>
                        <ul class="mt-1 list-disc list-inside space-y-0.5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
