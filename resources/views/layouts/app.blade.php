@php
    $schoolSetting = $schoolSetting ?? \App\Models\SchoolSetting::current();
    $floatingWaContacts = ($schoolSetting ?? \App\Models\SchoolSetting::current())->effectiveSpmbWaContacts();
    $schoolAddress = trim((string) $schoolSetting->address);
    $schoolMapsUrl = $schoolAddress !== ''
        ? 'https://maps.app.goo.gl/1DPRjrr88UPCS9GV9'
        : null;
    $navLinks = [
        ['label' => 'Beranda', 'href' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'href' => route('profile'), 'active' => request()->routeIs('profile')],
        ['label' => 'Akademik', 'href' => route('academic'), 'active' => request()->routeIs('academic')],
        ['label' => 'Prestasi & Galeri', 'href' => route('showcase.index'), 'active' => request()->routeIs('showcase.index')],
        ['label' => 'Karya Siswa', 'href' => route('works.index'), 'active' => request()->routeIs('works.*')],
        ['label' => 'Berita & Info SPMB', 'href' => route('news.index'), 'active' => request()->routeIs('news.*')],
        ['label' => 'Guru', 'href' => route('teachers.index'), 'active' => request()->routeIs('teachers.index')],
        ['label' => 'Kontak', 'href' => route('contact.create'), 'active' => request()->routeIs('contact.*')],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $schoolSetting->name) — {{ $schoolSetting->tagline }}</title>
    <meta name="description" content="@yield('meta_description', $schoolSetting->tagline)">
    @php
        $faviconUrl = $schoolSetting->logo_path ?: asset('images/dummy/logo-smk-alhikam.svg');
        $defaultOgImage = $schoolSetting->logo_path
            ? url($schoolSetting->logo_path)
            : asset('images/dummy/logo-smk-alhikam.svg');
        $ogTitle = trim($__env->yieldContent('og_title'))
            ?: trim($__env->yieldContent('title', $schoolSetting->name));
        $ogDescription = trim($__env->yieldContent('og_description'))
            ?: trim($__env->yieldContent('meta_description', $schoolSetting->tagline));
    @endphp
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="@yield('og_site_name', $schoolSetting->name)">
    <meta property="og:title" content="{!! $ogTitle !!}">
    <meta property="og:description" content="{!! $ogDescription !!}">
    <meta property="og:url" content="@yield('og_url', url()->current())">
    <meta property="og:image" content="@yield('og_image', $defaultOgImage)">
    <meta name="twitter:card" content="@yield('twitter_card', 'summary_large_image')">
    <meta name="twitter:title" content="{!! $ogTitle !!}">
    <meta name="twitter:description" content="{!! $ogDescription !!}">
    <meta name="twitter:image" content="@yield('og_image', $defaultOgImage)">
    <link rel="icon" href="{{ $faviconUrl }}">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen public-motion overflow-x-clip bg-[#f7faf8] text-slate-800 font-sans antialiased selection:bg-emerald-500/20 selection:text-emerald-950 flex flex-col print:bg-white">
    <div id="route-progress" class="v22-route-progress print:hidden" aria-hidden="true"></div>
    <!-- Top Portal Bar (Siswa & Guru Aktif) -->
    <div class="relative z-50 border-b border-emerald-900/70 bg-emerald-950 text-emerald-100 print:hidden">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-1.5 text-xs sm:px-6 lg:px-8">
            <div class="flex items-center gap-3 text-emerald-200/90">
                <span class="inline-flex items-center gap-1.5 font-mono text-amber-300">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    PORTAL DIGITAL SISWA
                </span>
                @if ($schoolSetting->founded_year)
                    <span class="hidden sm:inline text-emerald-700">|</span>
                    <span class="hidden sm:inline text-emerald-200/75">Terakreditasi &ldquo;B&rdquo; &bull; NPSN 69955220</span>
                @endif
            </div>
            <div class="flex items-center gap-2 sm:gap-3">
                <a
                    href="{{ $schoolSetting->cbt_url }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/30 bg-emerald-500/15 px-3 py-0.5 font-semibold text-emerald-100 transition hover:bg-emerald-500/30 hover:text-white"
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
                    class="inline-flex items-center gap-1.5 rounded-full border border-amber-400/35 bg-amber-500/15 px-3 py-0.5 font-semibold text-amber-100 transition hover:bg-amber-500/30 hover:text-white"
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
    <header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-emerald-900/10 bg-white/95 backdrop-blur-lg print:hidden">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                @if ($schoolSetting->logo_path)
                    <img
                        src="{{ $schoolSetting->logo_path }}"
                        alt="Logo {{ $schoolSetting->name }}"
                        class="h-10 w-10 object-contain transition group-hover:scale-105"
                    >
                @endif
                <div>
                    <span class="block text-base font-extrabold tracking-tight text-slate-900 group-hover:text-emerald-800 transition">
                        {{ $schoolSetting->name }}
                    </span>
                    <span class="block text-[11px] font-semibold uppercase tracking-wider text-emerald-700">
                        Panji Tekno Karya &bull; Terakreditasi &ldquo;B&rdquo;
                    </span>
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-1" aria-label="Navigasi Utama">
                @foreach ($navLinks as $link)
                    <a
                        href="{{ $link['href'] }}"
                        class="rounded-lg px-3.5 py-2 text-sm font-semibold transition {{ $link['active'] ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'text-slate-600 hover:bg-emerald-50/60 hover:text-emerald-900' }}"
                    >
                        {{ $link['label'] }}
                    </a>
                @endforeach
                <a
                    href="{{ route('home') }}#spmb"
                    class="ml-2 inline-flex items-center gap-1.5 rounded-lg bg-gradient-to-r from-emerald-700 to-teal-700 px-4 py-2 text-sm font-bold text-white shadow-sm shadow-emerald-900/15 transition hover:brightness-110"
                >
                    Info SPMB
                </a>
            </nav>

            <button
                type="button"
                @click="open = !open"
                :aria-expanded="open.toString()"
                aria-label="Toggle navigasi"
                class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white p-2 text-slate-700 hover:border-emerald-500 hover:text-emerald-900 lg:hidden"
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
        <div x-show="open" x-transition x-cloak class="border-t border-emerald-100 bg-white px-4 py-4 lg:hidden">
            <nav class="flex flex-col gap-1.5" aria-label="Navigasi Mobile">
                @foreach ($navLinks as $link)
                    <a
                        href="{{ $link['href'] }}"
                        class="rounded-lg px-3 py-2.5 text-sm font-semibold {{ $link['active'] ? 'bg-emerald-50 text-emerald-800' : 'text-slate-700 hover:bg-emerald-50/60' }}"
                    >
                        {{ $link['label'] }}
                    </a>
                @endforeach
                <a
                    href="{{ route('home') }}#spmb"
                    class="mt-1 rounded-lg bg-gradient-to-r from-emerald-700 to-teal-700 px-3 py-2.5 text-center text-sm font-bold text-white"
                >
                    Info SPMB &amp; Pendaftaran
                </a>
            </nav>
        </div>
    </header>

    <main data-motion-main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-20 border-t border-emerald-900/20 bg-emerald-950 text-emerald-100/80 print:hidden">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-4 py-12 sm:px-6 md:grid-cols-3 lg:px-8">
            <div>
                <div class="flex items-center gap-3">
                    @if ($schoolSetting->logo_path)
                        <img src="{{ $schoolSetting->logo_path }}" alt="Logo {{ $schoolSetting->name }}" class="h-9 w-9 object-contain">
                    @endif
                    <div>
                        <p class="font-bold text-white">{{ $schoolSetting->name }}</p>
                        <p class="text-xs text-amber-300">Berdiri sejak {{ $schoolSetting->founded_year }}</p>
                    </div>
                </div>
                <p class="mt-4 text-sm leading-relaxed text-emerald-100/70">
                    {{ $schoolSetting->tagline }}
                </p>
            </div>

            <div>
                <h3 class="text-xs font-mono uppercase tracking-widest text-amber-300">Navigasi &amp; Portal</h3>
                <ul class="mt-4 space-y-2 text-sm text-emerald-100/75">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
                    <li><a href="{{ route('profile') }}" class="hover:text-white transition">Profil &amp; Konsentrasi Keahlian</a></li>
                    <li><a href="{{ route('showcase.index') }}" class="hover:text-white transition">Prestasi &amp; Galeri</a></li>
                    <li><a href="{{ route('works.index') }}" class="hover:text-white transition">Etalase Karya Siswa</a></li>
                    <li><a href="{{ route('news.index') }}" class="hover:text-white transition">Berita &amp; Pengumuman</a></li>
                    <li><a href="{{ route('contact.create') }}" class="hover:text-white transition">Kontak &amp; Kotak Saran</a></li>
                    <li><a href="{{ $schoolSetting->cbt_url }}" target="_blank" rel="noopener noreferrer" class="text-emerald-300 hover:underline">Portal Ujian CBT</a></li>
                    <li><a href="{{ $schoolSetting->elearning_url }}" target="_blank" rel="noopener noreferrer" class="text-amber-300 hover:underline">Portal E-Learning</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-xs font-mono uppercase tracking-widest text-amber-300">Kontak Sekolah</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-emerald-100/75">
                    @if ($schoolMapsUrl)
                        <li class="space-y-1.5">
                            <p>{{ $schoolAddress }}</p>
                            <a
                                href="{{ $schoolMapsUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-amber-300 transition hover:text-amber-200 hover:underline"
                            >
                                <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>Lihat Peta di Google Maps</span>
                            </a>
                        </li>
                    @endif
                    @if ($schoolSetting->phone)
                        <li>Telp: <span class="text-white">{{ $schoolSetting->phone }}</span></li>
                    @endif
                    @if ($schoolSetting->email)
                        <li>Email: <a href="mailto:{{ $schoolSetting->email }}" class="text-emerald-300 hover:underline">{{ $schoolSetting->email }}</a></li>
                    @endif
                    <li class="pt-1">
                        <a href="{{ url('/admin/login') }}" class="text-xs text-emerald-300/60 hover:text-emerald-200 transition">Login Admin CMS &rarr;</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="border-t border-emerald-900 px-4 py-4 text-center text-xs text-emerald-200/50">
            &copy; {{ date('Y') }} {{ $schoolSetting->name }}. All rights reserved.
        </div>
    </footer>

    @if (count($floatingWaContacts) > 0)
        <!-- Floating WhatsApp Widget -->
        <div
            data-floating-whatsapp
            class="fixed bottom-5 right-5 z-40 print:hidden"
        >
            @if (count($floatingWaContacts) === 1)
                <a
                    href="{{ $floatingWaContacts[0]['url'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="Chat WhatsApp Panitia SPMB"
                    class="inline-flex items-center gap-2 rounded-full bg-emerald-600 p-3.5 text-sm font-semibold text-white shadow-lg shadow-emerald-950/20 ring-1 ring-emerald-500/30 transition hover:bg-emerald-700 hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 sm:px-4 sm:py-3"
                >
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.46 0 .09 5.37.09 11.97c0 2.11.55 4.17 1.6 5.98L0 24l6.23-1.63a11.94 11.94 0 005.83 1.49h.01c6.6 0 11.97-5.37 11.97-11.97 0-3.2-1.25-6.2-3.52-8.41zm-8.46 18.36h-.01a9.92 9.92 0 01-5.06-1.39l-.36-.22-3.7.97.99-3.61-.24-.37a9.91 9.91 0 01-1.52-5.25c0-5.48 4.46-9.94 9.95-9.94 2.66 0 5.15 1.04 7.03 2.92a9.88 9.88 0 012.91 7.03c0 5.49-4.46 9.95-9.95 9.95zm5.45-7.44c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.08-.8.37-.27.3-1.05 1.02-1.05 2.49 0 1.47 1.07 2.89 1.22 3.09.15.2 2.11 3.22 5.11 4.52.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.57-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35z" />
                    </svg>
                    <span class="hidden sm:inline">Chat Panitia</span>
                </a>
            @else
                <div
                    x-data="{ waOpen: false }"
                    @click.outside="waOpen = false"
                    @keydown.escape.window="waOpen = false"
                    class="relative flex flex-col items-end"
                >
                    <div
                        x-show="waOpen"
                        x-cloak
                        x-transition
                        class="mb-3 w-72 overflow-hidden rounded-2xl border border-emerald-900/10 bg-white shadow-xl shadow-slate-900/15"
                        role="region"
                        aria-label="Daftar Kontak WhatsApp Panitia SPMB"
                    >
                        <div class="bg-emerald-700 px-4 py-3 text-white">
                            <p class="text-sm font-bold leading-tight">Chat Panitia SPMB</p>
                            <p class="mt-0.5 text-xs text-emerald-100">Pilih kontak WhatsApp untuk konsultasi</p>
                        </div>
                        <div class="divide-y divide-slate-100 p-2">
                            @foreach ($floatingWaContacts as $contact)
                                <a
                                    href="{{ $contact['url'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex items-center justify-between gap-3 rounded-xl px-3 py-2.5 text-left transition hover:bg-emerald-50"
                                >
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900">{{ $contact['name'] }}</p>
                                        <p class="text-xs font-medium text-emerald-700">{{ $contact['number'] }}</p>
                                    </div>
                                    <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.46 0 .09 5.37.09 11.97c0 2.11.55 4.17 1.6 5.98L0 24l6.23-1.63a11.94 11.94 0 005.83 1.49h.01c6.6 0 11.97-5.37 11.97-11.97 0-3.2-1.25-6.2-3.52-8.41zm-8.46 18.36h-.01a9.92 9.92 0 01-5.06-1.39l-.36-.22-3.7.97.99-3.61-.24-.37a9.91 9.91 0 01-1.52-5.25c0-5.48 4.46-9.94 9.95-9.94 2.66 0 5.15 1.04 7.03 2.92a9.88 9.88 0 012.91 7.03c0 5.49-4.46 9.95-9.95 9.95zm5.45-7.44c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.08-.8.37-.27.3-1.05 1.02-1.05 2.49 0 1.47 1.07 2.89 1.22 3.09.15.2 2.11 3.22 5.11 4.52.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.57-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35z" />
                                        </svg>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="waOpen = !waOpen"
                        :aria-expanded="waOpen.toString()"
                        aria-label="Chat WhatsApp Panitia SPMB"
                        class="inline-flex items-center gap-2 rounded-full bg-emerald-600 p-3.5 text-sm font-semibold text-white shadow-lg shadow-emerald-950/20 ring-1 ring-emerald-500/30 transition hover:bg-emerald-700 hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 sm:px-4 sm:py-3"
                    >
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.46 0 .09 5.37.09 11.97c0 2.11.55 4.17 1.6 5.98L0 24l6.23-1.63a11.94 11.94 0 005.83 1.49h.01c6.6 0 11.97-5.37 11.97-11.97 0-3.2-1.25-6.2-3.52-8.41zm-8.46 18.36h-.01a9.92 9.92 0 01-5.06-1.39l-.36-.22-3.7.97.99-3.61-.24-.37a9.91 9.91 0 01-1.52-5.25c0-5.48 4.46-9.94 9.95-9.94 2.66 0 5.15 1.04 7.03 2.92a9.88 9.88 0 012.91 7.03c0 5.49-4.46 9.95-9.95 9.95zm5.45-7.44c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.08-.8.37-.27.3-1.05 1.02-1.05 2.49 0 1.47 1.07 2.89 1.22 3.09.15.2 2.11 3.22 5.11 4.52.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.57-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35z" />
                        </svg>
                        <span class="hidden sm:inline">Chat Panitia</span>
                    </button>
                </div>
            @endif
        </div>
    @endif

    @stack('modals')
</body>
</html>
