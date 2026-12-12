@extends('layouts.app')

@section('title', 'Cek Status & Bukti Pendaftaran SPMB 2027-2028 — ' . $schoolSetting->name)
@section('meta_description', 'Cek status pendaftaran online dan cetak Kartu Bukti Pendaftaran SPMB 2027-2028 ' . $schoolSetting->name)

@push('styles')
    <style>
        @media print {
            @page {
                size: A4 portrait;
                margin: 12mm;
            }

            html,
            body {
                background: #ffffff !important;
                color: #0f172a !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            main {
                animation: none !important;
                transform: none !important;
                opacity: 1 !important;
            }

            #spmb-proof-card {
                box-shadow: none !important;
                border: 1.5px solid #cbd5e1 !important;
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $spmbWaContacts = $schoolSetting->effectiveSpmbWaContacts();
        $primaryWaDigits = $spmbWaContacts[0]['digits'] ?? '6282117872516';
        $primaryWaName = $spmbWaContacts[0]['name'] ?? 'Panitia SPMB';
        $spmbServiceHours = $schoolSetting->effectiveSpmbServiceHours();
    @endphp

    <!-- Hero Header -->
    <section class="relative overflow-hidden border-b border-emerald-900/10 bg-gradient-to-b from-white via-emerald-50/45 to-[#f7faf8] print:hidden">
        <div class="pointer-events-none absolute inset-0 bg-cyber-grid opacity-75" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -top-24 -right-24 h-80 w-80 rounded-full bg-amber-100/60 blur-[90px]" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-emerald-200/40 blur-[90px]" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-5xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-emerald-800">
                        <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                        SPMB Tahun Ajaran 2027-2028 &bull; Verifikasi &amp; Bukti Pendaftaran
                    </span>
                    <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        Cek Status Pendaftaran
                        <span class="block text-gradient-tech">{{ $schoolSetting->name }}</span>
                    </h1>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                        Masukkan Kode Registrasi beserta No. HP / WhatsApp calon murid atau orang tua/wali untuk melihat perkembangan verifikasi dan mencetak Kartu Bukti Pendaftaran.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <a
                        href="{{ route('spmb.create') }}"
                        class="inline-flex items-center gap-2 rounded-xl border border-emerald-200 bg-white px-4 py-2.5 text-sm font-semibold text-emerald-900 shadow-xs transition hover:border-emerald-500 hover:bg-emerald-50/50"
                    >
                        Formulir Pendaftaran &rarr;
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8 print:max-w-none print:px-0 print:py-0">
        <!-- Search Form Card -->
        <div class="school-card rounded-3xl p-6 sm:p-8 print:hidden">
            <div class="border-b border-emerald-100 pb-4">
                <h2 class="text-lg font-extrabold text-slate-900 sm:text-xl">Cari Data Pendaftaran SPMB</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Demi menjaga privasi data calon santri, verifikasi memerlukan kecocokan Kode Registrasi dan No. HP / WhatsApp terdaftar (siswa atau orang tua).
                </p>
            </div>

            @if ($errors->any())
                <div class="mt-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm text-rose-800">
                    <p class="font-bold">Mohon lengkapi data pencarian dengan benar:</p>
                    <ul class="mt-1.5 list-disc list-inside space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('spmb.status.check') }}" class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-12 sm:items-end">
                @csrf

                <div class="sm:col-span-5">
                    <label for="registration_code" class="block text-xs font-bold text-slate-700">
                        Kode Registrasi <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="registration_code"
                        name="registration_code"
                        type="text"
                        required
                        autocomplete="off"
                        value="{{ old('registration_code', $inputCode) }}"
                        placeholder="SPMB-2027-XXXX"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 font-mono text-sm uppercase tracking-wider text-slate-900 transition focus:border-emerald-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >
                    @error('registration_code')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-4">
                    <label for="phone" class="block text-xs font-bold text-slate-700">
                        No. HP / WhatsApp <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="phone"
                        name="phone"
                        type="text"
                        required
                        value="{{ old('phone', $inputPhone) }}"
                        placeholder="Contoh: 081234567890"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 font-mono text-sm text-slate-900 transition focus:border-emerald-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >
                    @error('phone')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-3">
                    <button
                        type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-700 px-5 py-2.5 text-sm font-bold text-white shadow-md shadow-emerald-900/20 transition hover:brightness-110"
                    >
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                        </svg>
                        <span>Cek Status</span>
                    </button>
                </div>
            </form>
        </div>

        @if ($searched && ! $registration)
            <!-- Not Found Notice (Zero Data Leakage) -->
            <div class="mt-8 rounded-3xl border border-amber-200 bg-amber-50/80 p-6 sm:p-8 print:hidden">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-start">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-amber-200 bg-white text-amber-700 shadow-xs">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86l-7.1 12.29A2 2 0 004.92 19h14.16a2 2 0 001.73-2.85l-7.1-12.29a2 2 0 00-3.42 0z" />
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <h2 class="text-lg font-extrabold text-slate-900">Data Pendaftaran Tidak Ditemukan</h2>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-700">
                            Kombinasi Kode Registrasi dan No. HP / WhatsApp yang Anda masukkan tidak cocok dengan data kami. Pastikan penulisan kode registrasi sudah benar dan nomor HP sesuai dengan nomor calon murid atau orang tua/wali saat mendaftar.
                        </p>
                        <div class="mt-5 flex flex-wrap items-center gap-3">
                            <a
                                href="{{ route('spmb.create') }}"
                                class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-700 px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:brightness-110"
                            >
                                <span>Belum Mendaftar? Daftar Online Sekarang</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                            <a
                                href="https://wa.me/{{ $primaryWaDigits }}?text={{ rawurlencode('Assalamualaikum, saya membutuhkan bantuan pengecekan status pendaftaran SPMB ' . $schoolSetting->name . '.') }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-amber-300 bg-white px-4 py-2.5 text-xs font-semibold text-amber-900 transition hover:bg-amber-100/60"
                            >
                                Hubungi Panitia via WhatsApp &nearr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($registration)
            @php
                $statusStyles = match ($registration->status) {
                    \App\Models\SpmbRegistration::STATUS_VERIFIED => [
                        'badge' => 'border-sky-300 bg-sky-100 text-sky-900',
                        'dot' => 'bg-sky-600',
                        'box' => 'border-sky-200 bg-sky-50/75 text-sky-950',
                        'title' => 'Berkas Pendaftaran Terverifikasi',
                        'steps' => [
                            'Cetak atau simpan Kartu Bukti Pendaftaran ini sebagai tanda peserta seleksi.',
                            'Hadir tepat waktu sesuai jadwal tes seleksi pada ' . $registration->wave . ' dengan membawa kartu bukti ini.',
                            'Pantau pengumuman kelulusan secara berkala melalui halaman Cek Status ini atau informasi resmi panitia.',
                        ],
                    ],
                    \App\Models\SpmbRegistration::STATUS_ACCEPTED => [
                        'badge' => 'border-emerald-300 bg-emerald-100 text-emerald-900',
                        'dot' => 'bg-emerald-600',
                        'box' => 'border-emerald-200 bg-emerald-50/80 text-emerald-950',
                        'title' => 'Selamat! Calon Murid Dinyatakan Diterima',
                        'steps' => [
                            'Cetak Kartu Bukti Pendaftaran ini dan bawa saat proses daftar ulang di kampus ' . $schoolSetting->name . '.',
                            'Lengkapi berkas fisik daftar ulang (Fc. Akta Kelahiran, KK, KTP Orang Tua, Ijazah/SKL, NISN, dan Rapor) masing-masing 2 lembar.',
                            'Hubungi panitia SPMB melalui WhatsApp untuk konfirmasi jadwal daftar ulang dan persiapan masuk asrama pesantren.',
                        ],
                    ],
                    \App\Models\SpmbRegistration::STATUS_REJECTED => [
                        'badge' => 'border-rose-300 bg-rose-100 text-rose-900',
                        'dot' => 'bg-rose-600',
                        'box' => 'border-rose-200 bg-rose-50/75 text-rose-950',
                        'title' => 'Pendaftaran Belum Dapat Diproses / Tidak Lulus',
                        'steps' => [
                            'Mohon maaf, pendaftaran Anda saat ini berstatus Ditolak.',
                            'Silakan hubungi panitia SPMB melalui WhatsApp resmi untuk memperoleh penjelasan detail atau informasi kesempatan gelombang berikutnya.',
                        ],
                    ],
                    default => [
                        'badge' => 'border-amber-300 bg-amber-100 text-amber-900',
                        'dot' => 'bg-amber-600',
                        'box' => 'border-amber-200 bg-amber-50/75 text-amber-950',
                        'title' => 'Menunggu Verifikasi Panitia SPMB',
                        'steps' => [
                            'Simpan atau cetak Kartu Bukti Pendaftaran ini sebagai arsip resmi pendaftaran online Anda.',
                            'Lakukan konfirmasi ke panitia SPMB via WhatsApp dengan menyebutkan Kode Registrasi ' . $registration->registration_code . '.',
                            'Siapkan berkas persyaratan (Fc. Akta Kelahiran, KK, KTP Orang Tua, Ijazah/SKL, NISN, dan Rapor) untuk verifikasi di sekolah pada jam pelayanan (' . $spmbServiceHours . ').',
                        ],
                    ],
                };

                $waConfirmMessage = rawurlencode(
                    'Assalamualaikum, saya ingin mengonfirmasi status pendaftaran SPMB online '
                    . $schoolSetting->name
                    . ' dengan Kode Registrasi ' . $registration->registration_code
                    . ' atas nama ' . $registration->full_name . '.'
                );

                $registeredAt = $registration->created_at
                    ? $registration->created_at->timezone(config('app.timezone', 'Asia/Jakarta'))->translatedFormat('d M Y, H:i') . ' WIB'
                    : '-';
            @endphp

            <!-- Action Bar (Hidden on Print) -->
            <div class="mt-8 flex flex-wrap items-center justify-between gap-3 print:hidden">
                <div class="flex items-center gap-2 text-xs font-semibold text-emerald-800">
                    <span class="inline-flex h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                    <span>Data ditemukan &mdash; siap dicetak atau disimpan sebagai PDF.</span>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <button
                        type="button"
                        onclick="window.print()"
                        class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-700 px-5 py-2.5 text-sm font-bold text-white shadow-md shadow-emerald-900/20 transition hover:brightness-110"
                    >
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        <span>Cetak / Simpan PDF Bukti</span>
                    </button>
                    <a
                        href="https://wa.me/{{ $primaryWaDigits }}?text={{ $waConfirmMessage }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-xl border border-emerald-300 bg-white px-4 py-2.5 text-sm font-semibold text-emerald-900 shadow-xs transition hover:border-emerald-500 hover:bg-emerald-50"
                    >
                        <span>Hubungi Panitia ({{ $primaryWaName }}) &nearr;</span>
                    </a>
                </div>
            </div>

            <!-- Printable Proof Card -->
            <article
                id="spmb-proof-card"
                class="school-card mt-4 overflow-hidden rounded-3xl bg-white print:mt-0 print:rounded-xl"
            >
                <!-- Official School Kop Header -->
                <div class="border-b-2 border-emerald-800 bg-gradient-to-r from-emerald-900 via-emerald-800 to-teal-900 px-6 py-6 text-white sm:px-8">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-4">
                            @if ($schoolSetting->logo_path)
                                <img
                                    src="{{ $schoolSetting->logo_path }}"
                                    alt="Logo {{ $schoolSetting->name }}"
                                    class="h-14 w-14 shrink-0 rounded-xl bg-white/95 p-1.5 object-contain shadow-xs"
                                >
                            @endif
                            <div class="min-w-0">
                                <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-amber-300">
                                    Kartu Bukti Pendaftaran SPMB 2027-2028
                                </p>
                                <h2 class="mt-0.5 text-xl font-extrabold tracking-tight text-white sm:text-2xl">
                                    {{ $schoolSetting->name }}
                                </h2>
                                @if ($schoolSetting->address)
                                    <p class="mt-1 text-xs leading-relaxed text-emerald-100/90">
                                        {{ $schoolSetting->address }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="shrink-0 rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-left sm:text-right">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-amber-200">Kode Registrasi</p>
                            <p class="mt-0.5 font-mono text-lg font-extrabold tracking-wider text-white sm:text-xl">
                                {{ $registration->registration_code }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="p-6 sm:p-8">
                    <!-- Status Strip -->
                    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-emerald-100 bg-emerald-50/45 px-5 py-4">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Status Pendaftaran Saat Ini</p>
                            <p class="mt-0.5 text-sm font-bold text-slate-900">{{ $statusStyles['title'] }}</p>
                        </div>
                        <span class="inline-flex items-center gap-2 rounded-full border px-4 py-1.5 text-xs font-extrabold uppercase tracking-wider {{ $statusStyles['badge'] }}">
                            <span class="h-2 w-2 rounded-full {{ $statusStyles['dot'] }}" aria-hidden="true"></span>
                            {{ $registration->statusLabel() }}
                        </span>
                    </div>

                    <!-- Registrant Details Grid -->
                    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-slate-200/80 bg-slate-50/60 p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Nama Lengkap Calon Murid</p>
                            <p class="mt-1 text-base font-extrabold text-slate-900">{{ $registration->full_name }}</p>
                        </div>

                        <div class="rounded-2xl border border-slate-200/80 bg-slate-50/60 p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">NISN</p>
                            <p class="mt-1 font-mono text-base font-bold text-slate-900">{{ $registration->nisn ?: '-' }}</p>
                        </div>

                        <div class="rounded-2xl border border-slate-200/80 bg-slate-50/60 p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Asal Sekolah (SMP / MTs)</p>
                            <p class="mt-1 text-sm font-bold text-slate-900">{{ $registration->origin_school }}</p>
                        </div>

                        <div class="rounded-2xl border border-slate-200/80 bg-slate-50/60 p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Konsentrasi Keahlian / Jurusan</p>
                            <p class="mt-1 text-sm font-bold text-emerald-900">
                                @if ($registration->major)
                                    {{ $registration->major->code ? $registration->major->code . ' — ' : '' }}{{ $registration->major->name }}
                                @else
                                    Belum dipilih
                                @endif
                            </p>
                        </div>

                        <div class="rounded-2xl border border-slate-200/80 bg-slate-50/60 p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Gelombang Pendaftaran</p>
                            <p class="mt-1 text-sm font-bold text-slate-900">{{ $registration->wave }}</p>
                        </div>

                        <div class="rounded-2xl border border-slate-200/80 bg-slate-50/60 p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">No. HP / WhatsApp Calon Murid</p>
                            <p class="mt-1 font-mono text-sm font-bold text-slate-900">{{ $registration->phone }}</p>
                        </div>

                        <div class="rounded-2xl border border-slate-200/80 bg-slate-50/60 p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Nama Orang Tua / Wali</p>
                            <p class="mt-1 text-sm font-bold text-slate-900">{{ $registration->parent_name }}</p>
                        </div>

                        <div class="rounded-2xl border border-slate-200/80 bg-slate-50/60 p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Waktu Pendaftaran</p>
                            <p class="mt-1 font-mono text-sm font-bold text-slate-900">{{ $registeredAt }}</p>
                        </div>
                    </div>

                    <!-- Next Step Instructions -->
                    <div class="mt-6 rounded-2xl border p-5 {{ $statusStyles['box'] }}">
                        <h3 class="text-xs font-extrabold uppercase tracking-wider">Langkah Selanjutnya</h3>
                        <ol class="mt-2.5 list-decimal list-inside space-y-1.5 text-xs leading-relaxed sm:text-sm">
                            @foreach ($statusStyles['steps'] as $step)
                                <li>{{ $step }}</li>
                            @endforeach
                        </ol>
                    </div>

                    <!-- Proof Card Footer -->
                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-dashed border-slate-300 pt-4 text-[11px] text-slate-500">
                        <p>
                            Dicetak secara elektronik melalui sistem resmi SPMB {{ $schoolSetting->name }}. Simpan bukti ini untuk keperluan verifikasi berkas.
                        </p>
                        <p class="font-mono font-semibold text-slate-600">
                            {{ $registration->registration_code }}
                        </p>
                    </div>
                </div>
            </article>
        @endif
    </section>
@endsection
