@php
    $schoolSetting = $schoolSetting ?? \App\Models\SchoolSetting::current();
    $menuItems = [
        ['label' => 'Dashboard', 'href' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard')],
        ['label' => 'Pengaturan Sekolah', 'href' => Route::has('admin.settings.edit') ? route('admin.settings.edit') : '#', 'active' => request()->routeIs('admin.settings.*')],
        ['label' => 'Jurusan', 'href' => Route::has('admin.majors.index') ? route('admin.majors.index') : '#', 'active' => request()->routeIs('admin.majors.*')],
        ['label' => 'Galeri Kegiatan', 'href' => Route::has('admin.activities.index') ? route('admin.activities.index') : '#', 'active' => request()->routeIs('admin.activities.*')],
        ['label' => 'Prestasi', 'href' => Route::has('admin.achievements.index') ? route('admin.achievements.index') : '#', 'active' => request()->routeIs('admin.achievements.*')],
        ['label' => 'Berita & Pengumuman', 'href' => Route::has('admin.news.index') ? route('admin.news.index') : '#', 'active' => request()->routeIs('admin.news.*')],
        ['label' => 'Profil Guru', 'href' => Route::has('admin.teachers.index') ? route('admin.teachers.index') : '#', 'active' => request()->routeIs('admin.teachers.*')],
        ['label' => 'Ubah Kata Sandi', 'href' => Route::has('admin.password.edit') ? route('admin.password.edit') : '#', 'active' => request()->routeIs('admin.password.*')],
    ];
@endphp
<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin CMS') — {{ $schoolSetting->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen glass-v22-bg text-slate-100 font-sans antialiased">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen flex">
        <!-- Sidebar Desktop & Mobile -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="glass-v22-panel fixed inset-y-0 left-0 z-40 w-68 flex flex-col justify-between p-5 transition-transform duration-200 lg:static"
        >
            <div>
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                    <div>
                        <span class="block text-sm font-extrabold tracking-wide text-white">{{ $schoolSetting->name }}</span>
                        <span class="block font-mono text-[11px] uppercase tracking-widest text-cyan-300">CMS Glassmorphism V22</span>
                    </div>
                    <button
                        type="button"
                        @click="sidebarOpen = false"
                        class="rounded-lg border border-white/10 p-1.5 text-slate-300 lg:hidden"
                        aria-label="Tutup sidebar"
                    >
                        &times;
                    </button>
                </div>

                <nav class="mt-6 space-y-1.5" aria-label="Menu Admin">
                    @foreach ($menuItems as $item)
                        <a
                            href="{{ $item['href'] }}"
                            class="flex items-center rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ $item['active'] ? 'bg-cyan-500/20 text-cyan-200 border border-cyan-400/40 shadow-lg shadow-cyan-500/10' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="border-t border-white/10 pt-4 space-y-2">
                <a
                    href="{{ route('home') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="block rounded-xl border border-white/10 bg-white/5 px-3.5 py-2 text-center text-xs font-semibold text-slate-200 hover:border-cyan-400/40 hover:text-cyan-200 transition"
                >
                    Lihat Website Publik &nearr;
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full rounded-xl border border-rose-400/30 bg-rose-500/10 px-3.5 py-2 text-xs font-semibold text-rose-200 hover:bg-rose-500/20 transition"
                    >
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="glass-v22-panel sticky top-0 z-30 flex items-center justify-between border-x-0 border-t-0 px-4 py-3.5 sm:px-8">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="rounded-lg border border-white/15 bg-white/5 px-2.5 py-1.5 text-sm text-slate-200 lg:hidden"
                        aria-label="Buka menu"
                    >
                        &#9776;
                    </button>
                    <h1 class="text-base font-bold text-white sm:text-lg">@yield('page_title', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-3 text-xs text-slate-300">
                    <span class="hidden sm:inline font-mono text-cyan-300">{{ auth()->user()?->email }}</span>
                    <span class="rounded-full border border-emerald-400/30 bg-emerald-500/15 px-2.5 py-1 font-semibold text-emerald-300">
                        Admin
                    </span>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-8 space-y-6">
                @if (session('success'))
                    <div class="glass-v22-card rounded-2xl border-emerald-400/40 bg-emerald-500/15 px-4 py-3 text-sm text-emerald-200">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="glass-v22-card rounded-2xl border-rose-400/40 bg-rose-500/15 px-4 py-3 text-sm text-rose-200">
                        <p class="font-semibold">Terdapat kesalahan pada input:</p>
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
