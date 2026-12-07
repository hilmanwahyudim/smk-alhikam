@php
    $schoolSetting = $schoolSetting ?? \App\Models\SchoolSetting::current();
    $navLinks = [
        ['label' => 'Beranda', 'href' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Profil & PPLG', 'href' => route('profile'), 'active' => request()->routeIs('profile')],
        ['label' => 'Prestasi & Galeri', 'href' => route('showcase.index'), 'active' => request()->routeIs('showcase.index')],
        ['label' => 'Berita & Info PPDB', 'href' => route('news.index'), 'active' => request()->routeIs('news.*')],
        ['label' => 'Guru', 'href' => route('teachers.index'), 'active' => request()->routeIs('teachers.index')],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $schoolSetting->name) — {{ $schoolSetting->tagline }}</title>
    <meta name="description" content="@yield('meta_description', $schoolSetting->tagline)">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 font-sans antialiased selection:bg-sky-500/20 selection:text-sky-900 flex flex-col">
    <!-- Top Portal Bar (Siswa & Guru Aktif) -->
    <div class="relative z-50 border-b border-slate-800 bg-slate-900 text-slate-200">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-2 text-xs sm:px-6 lg:px-8">
            <div class="flex items-center gap-3 text-slate-300">
                <span class="inline-flex items-center gap-1.5 font-mono text-sky-300">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    PORTAL DIGITAL SISWA
                </span>
                @if ($schoolSetting->founded_year)
                    <span class="hidden sm:inline text-slate-600">|</span>
                    <span class="hidden sm:inline text-slate-400">Sekolah Menengah Kejuruan &bull; Est. {{ $schoolSetting->founded_year }}</span>
                @endif
            </div>
            <div class="flex items-center gap-2 sm:gap-3">
                <a
                    href="{{ $schoolSetting->cbt_url }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1.5 rounded-full border border-sky-400/30 bg-sky-500/15 px-3 py-1 font-semibold text-sky-200 transition hover:bg-sky-500/25 hover:text-white"
                >
                    <span>Portal Ujian CBT</span>
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                </a>
                <a
                    href="{{ $schoolSetting->elearning_url }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1.5 rounded-full border border-indigo-400/30 bg-indigo-500/15 px-3 py-1 font-semibold text-indigo-200 transition hover:bg-indigo-500/25 hover:text-white"
                >
                    <span>Portal E-Learning</span>
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Navbar -->
    <header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-slate-200/90 bg-white/90 backdrop-blur-lg">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                @if ($schoolSetting->logo_path)
                    <img
                        src="{{ $schoolSetting->logo_path }}"
                        alt="Logo {{ $schoolSetting->name }}"
                        class="h-10 w-10 rounded-xl border border-sky-200 bg-slate-900 p-1 object-contain transition group-hover:border-sky-400"
                    >
                @endif
                <div>
                    <span class="block text-base font-extrabold tracking-tight text-slate-900 group-hover:text-sky-700 transition">
                        {{ $schoolSetting->name }}
                    </span>
                    <span class="block text-[11px] font-semibold uppercase tracking-wider text-sky-600">
                        Sekolah Vokasi PPLG
                    </span>
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-1" aria-label="Navigasi Utama">
                @foreach ($navLinks as $link)
                    <a
                        href="{{ $link['href'] }}"
                        class="rounded-lg px-3.5 py-2 text-sm font-semibold transition {{ $link['active'] ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                    >
                        {{ $link['label'] }}
                    </a>
                @endforeach
                <a
                    href="{{ route('home') }}#ppdb"
                    class="ml-2 inline-flex items-center gap-1.5 rounded-lg bg-gradient-to-r from-sky-600 to-indigo-600 px-4 py-2 text-sm font-bold text-white shadow-sm shadow-sky-600/20 transition hover:brightness-110"
                >
                    Info PPDB
                </a>
            </nav>

            <button
                type="button"
                @click="open = !open"
                :aria-expanded="open.toString()"
                aria-label="Toggle navigasi"
                class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white p-2 text-slate-700 hover:border-sky-400 hover:text-slate-900 lg:hidden"
            >
                <svg x-show="!open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="open" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div x-show="open" x-transition x-cloak class="border-t border-slate-200 bg-white px-4 py-4 lg:hidden">
            <nav class="flex flex-col gap-1.5" aria-label="Navigasi Mobile">
                @foreach ($navLinks as $link)
                    <a
                        href="{{ $link['href'] }}"
                        class="rounded-lg px-3 py-2.5 text-sm font-semibold {{ $link['active'] ? 'bg-sky-50 text-sky-700' : 'text-slate-700 hover:bg-slate-100' }}"
                    >
                        {{ $link['label'] }}
                    </a>
                @endforeach
                <a
                    href="{{ route('home') }}#ppdb"
                    class="mt-1 rounded-lg bg-gradient-to-r from-sky-600 to-indigo-600 px-3 py-2.5 text-center text-sm font-bold text-white"
                >
                    Info PPDB &amp; Pendaftaran
                </a>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-20 border-t border-slate-200 bg-slate-900 text-slate-300">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-3 lg:px-8">
            <div>
                <div class="flex items-center gap-3">
                    @if ($schoolSetting->logo_path)
                        <img src="{{ $schoolSetting->logo_path }}" alt="Logo {{ $schoolSetting->name }}" class="h-9 w-9 rounded-lg border border-sky-400/30 bg-slate-800 p-1">
                    @endif
                    <div>
                        <p class="font-bold text-white">{{ $schoolSetting->name }}</p>
                        <p class="text-xs text-sky-300">Berdiri sejak {{ $schoolSetting->founded_year }}</p>
                    </div>
                </div>
                <p class="mt-4 text-sm leading-relaxed text-slate-400">
                    {{ $schoolSetting->tagline }}
                </p>
            </div>

            <div>
                <h3 class="text-xs font-mono uppercase tracking-widest text-sky-300">Navigasi &amp; Portal</h3>
                <ul class="mt-4 space-y-2 text-sm text-slate-400">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
                    <li><a href="{{ route('profile') }}" class="hover:text-white transition">Profil &amp; Jurusan PPLG</a></li>
                    <li><a href="{{ route('showcase.index') }}" class="hover:text-white transition">Prestasi &amp; Galeri</a></li>
                    <li><a href="{{ route('news.index') }}" class="hover:text-white transition">Berita &amp; Pengumuman</a></li>
                    <li><a href="{{ $schoolSetting->cbt_url }}" target="_blank" rel="noopener noreferrer" class="text-sky-300 hover:underline">Portal Ujian CBT</a></li>
                    <li><a href="{{ $schoolSetting->elearning_url }}" target="_blank" rel="noopener noreferrer" class="text-indigo-300 hover:underline">Portal E-Learning</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-xs font-mono uppercase tracking-widest text-sky-300">Kontak Sekolah</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-400">
                    @if ($schoolSetting->address)
                        <li>{{ $schoolSetting->address }}</li>
                    @endif
                    @if ($schoolSetting->phone)
                        <li>Telp: <span class="text-slate-200">{{ $schoolSetting->phone }}</span></li>
                    @endif
                    @if ($schoolSetting->email)
                        <li>Email: <a href="mailto:{{ $schoolSetting->email }}" class="text-sky-300 hover:underline">{{ $schoolSetting->email }}</a></li>
                    @endif
                    <li class="pt-1">
                        <a href="{{ url('/admin/login') }}" class="text-xs text-slate-500 hover:text-slate-300 transition">Login Admin CMS &rarr;</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="border-t border-slate-800 px-4 py-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} {{ $schoolSetting->name }}. All rights reserved.
        </div>
    </footer>
</body>
</html>
