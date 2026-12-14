@extends('layouts.app')

@section('title', 'Kontak & Kotak Saran — ' . $schoolSetting->name)
@section('meta_description', 'Hubungi ' . $schoolSetting->name . ' melalui Kotak Pesan & Saran atau lihat informasi alamat, telepon, email, jam layanan, dan lokasi Google Maps sekolah.')

@section('content')
    @php
        $schoolAddress = trim((string) $schoolSetting->address);
        $mapsUrl = 'https://maps.app.goo.gl/1DPRjrr88UPCS9GV9';
        $serviceHours = $schoolSetting->effectiveSpmbServiceHours();
        $waContacts = $schoolSetting->effectiveSpmbWaContacts();
    @endphp

    <!-- Hero Header -->
    <section class="relative overflow-hidden border-b border-emerald-900/10 bg-gradient-to-b from-white via-emerald-50/45 to-[#f7faf8]">
        <div class="pointer-events-none absolute inset-0 bg-cyber-grid opacity-75" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -top-24 -right-24 h-80 w-80 rounded-full bg-amber-100/60 blur-[90px]" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-emerald-200/40 blur-[90px]" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="max-w-3xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-emerald-800">
                        <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                        Layanan Informasi &amp; Aspirasi Publik
                    </span>
                    <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        Kotak Pesan &amp; Saran
                        <span class="block text-gradient-tech">{{ $schoolSetting->name }}</span>
                    </h1>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                        Punya pertanyaan seputar pendaftaran, program keahlian, kerja sama industri, atau masukan untuk kemajuan sekolah? Kirimkan pesan Anda langsung kepada tim kami.
                    </p>
                </div>

                <a
                    href="{{ route('spmb.create') }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-emerald-200 bg-white px-4 py-2.5 text-sm font-semibold text-emerald-900 shadow-xs transition hover:border-emerald-500 hover:bg-emerald-50/50"
                >
                    <span>Daftar SPMB Online</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>
    </section>

    <!-- 2-Column Content -->
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            <!-- Left Column: Kotak Pesan & Saran Form -->
            <div class="min-w-0 lg:col-span-7">
                <div class="school-card rounded-3xl p-6 sm:p-8">
                    <div class="border-b border-emerald-100 pb-5">
                        <h2 class="text-xl font-extrabold text-slate-900">Kirim Pesan atau Saran</h2>
                        <p class="mt-1 text-xs text-slate-500">
                            Kolom bertanda <span class="font-bold text-rose-600">*</span> wajib diisi. Pesan Anda akan langsung masuk ke kotak masuk admin sekolah.
                        </p>
                    </div>

                    @if (session('status'))
                        <div
                            role="status"
                            class="mt-5 flex items-start gap-3 rounded-2xl border border-emerald-300 bg-emerald-50 px-4 py-3.5 text-sm font-semibold text-emerald-900"
                        >
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div
                            role="alert"
                            class="mt-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm text-rose-800"
                        >
                            <p class="font-bold">Mohon periksa kembali isian formulir:</p>
                            <ul class="mt-1.5 list-disc list-inside space-y-0.5 text-xs">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" class="mt-6 space-y-5">
                        @csrf

                        <div>
                            <label for="name" class="block text-xs font-bold text-slate-700">
                                Nama Lengkap <span class="text-rose-600">*</span>
                            </label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                required
                                maxlength="150"
                                value="{{ old('name') }}"
                                placeholder="Nama lengkap Anda"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 transition focus:border-emerald-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                            >
                            @error('name')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="phone" class="block text-xs font-bold text-slate-700">
                                    No. HP / WhatsApp <span class="font-normal text-slate-400">(Opsional)</span>
                                </label>
                                <input
                                    id="phone"
                                    name="phone"
                                    type="text"
                                    maxlength="30"
                                    value="{{ old('phone') }}"
                                    placeholder="Contoh: 081234567890"
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm font-mono text-slate-900 transition focus:border-emerald-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                >
                                @error('phone')
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-xs font-bold text-slate-700">
                                    Email <span class="font-normal text-slate-400">(Opsional)</span>
                                </label>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    maxlength="150"
                                    value="{{ old('email') }}"
                                    placeholder="nama@email.com"
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 transition focus:border-emerald-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                >
                                @error('email')
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="block text-xs font-bold text-slate-700">
                                Subjek / Perihal <span class="text-rose-600">*</span>
                            </label>
                            <input
                                id="subject"
                                name="subject"
                                type="text"
                                required
                                maxlength="150"
                                value="{{ old('subject') }}"
                                placeholder="Contoh: Informasi SPMB, Kerja Sama PKL, atau Saran Layanan"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 transition focus:border-emerald-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                            >
                            @error('subject')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="message" class="block text-xs font-bold text-slate-700">
                                Isi Pesan / Saran <span class="text-rose-600">*</span>
                            </label>
                            <textarea
                                id="message"
                                name="message"
                                rows="5"
                                required
                                maxlength="2000"
                                placeholder="Tuliskan pertanyaan, pesan, atau saran Anda secara jelas di sini..."
                                class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 transition focus:border-emerald-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-emerald-100 pt-5">
                            <p class="text-xs text-slate-500">
                                Cantumkan nomor WhatsApp aktif agar kami dapat membalas lebih cepat.
                            </p>
                            <button
                                type="submit"
                                class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-900/20 transition hover:brightness-110"
                            >
                                <span>Kirim Pesan</span>
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Right Column: School Contact Info Card -->
            <div class="min-w-0 space-y-5 lg:col-span-5">
                <div class="glass-card rounded-3xl p-6 sm:p-7">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-amber-800">
                        Informasi Kontak Resmi
                    </span>
                    <h2 class="mt-3 text-lg font-extrabold text-slate-900">
                        {{ $schoolSetting->name }}
                    </h2>
                    <p class="mt-1 text-xs leading-relaxed text-slate-600">
                        {{ $schoolSetting->tagline }}
                    </p>

                    <div class="mt-5 space-y-4">
                        <div class="flex items-start gap-3.5 rounded-2xl border border-emerald-100 bg-white/80 p-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Alamat Sekolah</p>
                                <p class="mt-1 text-sm leading-relaxed text-slate-700">
                                    {{ $schoolAddress !== '' ? $schoolAddress : 'Kompleks Pondok Pesantren Al-Hikamussalafiyyah, Sumedang, Jawa Barat' }}
                                </p>
                                <a
                                    href="{{ $mapsUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="mt-2 inline-flex items-center gap-1.5 text-xs font-bold text-amber-700 transition hover:text-amber-800 hover:underline"
                                >
                                    <span>Buka Lokasi di Google Maps</span>
                                    <span aria-hidden="true">&nearr;</span>
                                </a>
                            </div>
                        </div>

                        @if ($schoolSetting->phone)
                            <div class="flex items-start gap-3.5 rounded-2xl border border-emerald-100 bg-white/80 p-4">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Telepon</p>
                                    <p class="mt-1 font-mono text-sm font-semibold text-slate-900">{{ $schoolSetting->phone }}</p>
                                </div>
                            </div>
                        @endif

                        @if ($schoolSetting->email)
                            <div class="flex items-start gap-3.5 rounded-2xl border border-emerald-100 bg-white/80 p-4">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Email Resmi</p>
                                    <a
                                        href="mailto:{{ $schoolSetting->email }}"
                                        class="mt-1 block break-all text-sm font-semibold text-emerald-800 hover:underline"
                                    >
                                        {{ $schoolSetting->email }}
                                    </a>
                                </div>
                            </div>
                        @endif

                        <div class="flex items-start gap-3.5 rounded-2xl border border-emerald-100 bg-white/80 p-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Jam Layanan</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{ $serviceHours }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">Pelayanan tatap muka di sekretariat sekolah maupun konsultasi daring.</p>
                            </div>
                        </div>
                    </div>
                </div>

                @if (count($waContacts) > 0)
                    <div class="rounded-3xl bg-gradient-to-br from-emerald-900 to-teal-900 p-6 text-white shadow-lg">
                        <h3 class="text-sm font-extrabold">Butuh Respon Cepat via WhatsApp?</h3>
                        <p class="mt-1 text-xs leading-relaxed text-emerald-100/85">
                            Hubungi langsung narahubung resmi {{ $schoolSetting->name }}:
                        </p>
                        <div class="mt-4 space-y-2.5">
                            @foreach ($waContacts as $contact)
                                <a
                                    href="{{ $contact['url'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex items-center justify-between gap-3 rounded-xl border border-white/25 bg-white/10 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-white/20"
                                >
                                    <span>{{ $contact['name'] }} ({{ $contact['number'] }})</span>
                                    <span aria-hidden="true">&nearr;</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
