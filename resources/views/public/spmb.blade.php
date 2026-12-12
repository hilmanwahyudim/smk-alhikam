@extends('layouts.app')

@section('title', 'Pendaftaran Online SPMB 2027-2028 — ' . $schoolSetting->name)
@section('meta_description', 'Formulir Pendaftaran Online Sistem Penerimaan Murid Baru (SPMB) 2027-2028 ' . $schoolSetting->name)

@section('content')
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
                        SPMB Tahun Ajaran 2027-2028 &bull; Pendaftaran Online Resmi
                    </span>
                    <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        Formulir Pendaftaran Online
                        <span class="block text-gradient-tech">{{ $schoolSetting->name }}</span>
                    </h1>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                        Lengkapi data calon murid baru secara daring. Setelah formulir dikirim, Anda akan langsung memperoleh kode pendaftaran untuk proses verifikasi berkas dan tes seleksi.
                    </p>
                </div>
                <a
                    href="{{ route('home') }}#spmb"
                    class="inline-flex items-center gap-2 rounded-xl border border-emerald-200 bg-white px-4 py-2.5 text-sm font-semibold text-emerald-900 shadow-xs transition hover:border-emerald-500 hover:bg-emerald-50/50"
                >
                    &larr; Kembali ke Info SPMB
                </a>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        @if (session('registration_code'))
            <div class="mb-8 overflow-hidden rounded-3xl border-2 border-emerald-500/40 bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-900 p-6 text-white shadow-xl sm:p-8">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div class="space-y-2">
                        <div class="inline-flex items-center gap-2 rounded-full border border-amber-300/40 bg-amber-400/20 px-3 py-1 text-xs font-bold uppercase tracking-wider text-amber-200">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            Pendaftaran Berhasil Tercatat
                        </div>
                        <h2 class="text-xl font-extrabold sm:text-2xl">
                            Terima Kasih{{ session('registered_name') ? ', ' . session('registered_name') : '' }}!
                        </h2>
                        <p class="max-w-2xl text-sm leading-relaxed text-emerald-100/90">
                            {{ session('status') ?? 'Pendaftaran SPMB Anda berhasil disimpan. Simpan kode pendaftaran di samping untuk verifikasi berkas bersama panitia.' }}
                        </p>
                    </div>

                    <div class="shrink-0 rounded-2xl border border-white/20 bg-white/10 px-6 py-4 text-center backdrop-blur-xs">
                        <p class="text-[11px] font-bold uppercase tracking-widest text-amber-200">Kode Pendaftaran</p>
                        <p class="mt-1 font-mono text-2xl font-extrabold tracking-wider text-white sm:text-3xl">
                            {{ session('registration_code') }}
                        </p>
                        <div class="mt-3 flex flex-col gap-2 sm:flex-row sm:justify-center">
                            <a
                                href="{{ route('spmb.status', ['code' => session('registration_code')]) }}"
                                class="inline-flex items-center justify-center rounded-xl border border-white/30 bg-white/15 px-4 py-2 text-xs font-bold text-white transition hover:bg-white/25"
                            >
                                Cek Status &amp; Cetak Bukti
                            </a>
                            <a
                                href="https://wa.me/6282117872516?text={{ rawurlencode('Assalamualaikum, saya telah mendaftar SPMB online dengan kode pendaftaran ' . session('registration_code') . (session('registered_name') ? ' atas nama ' . session('registered_name') : '') . '.') }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center justify-center rounded-xl bg-amber-400 px-4 py-2 text-xs font-bold text-emerald-950 transition hover:bg-amber-300"
                            >
                                Konfirmasi via WhatsApp &nearr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @elseif (session('status'))
            <div class="mb-6 rounded-2xl border border-emerald-300 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-900">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            <!-- Form Pendaftaran -->
            <div class="min-w-0 lg:col-span-8">
                <div class="school-card rounded-3xl p-6 sm:p-8">
                    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-emerald-100 pb-5">
                        <div>
                            <h2 class="text-xl font-extrabold text-slate-900">Data Calon Murid &amp; Orang Tua / Wali</h2>
                            <p class="mt-1 text-xs text-slate-500">Kolom bertanda <span class="font-bold text-rose-600">*</span> wajib diisi dengan benar.</p>
                        </div>
                        <a
                            href="{{ route('spmb.status') }}"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-200 bg-emerald-50/70 px-3.5 py-2 text-xs font-bold text-emerald-800 transition hover:border-emerald-400 hover:bg-emerald-100/70"
                        >
                            Sudah mendaftar? Cek Status Pendaftaran &rarr;
                        </a>
                    </div>

                    @if ($errors->any())
                        <div class="mt-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm text-rose-800">
                            <p class="font-bold">Mohon periksa kembali isian formulir:</p>
                            <ul class="mt-1.5 list-disc list-inside space-y-0.5 text-xs">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('spmb.store') }}" class="mt-6 space-y-6">
                        @csrf

                        <!-- Identitas Calon Murid -->
                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-widest text-emerald-700">1. Identitas Calon Murid</h3>
                            <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div class="sm:col-span-2">
                                    <label for="full_name" class="block text-xs font-bold text-slate-700">
                                        Nama Lengkap Calon Murid <span class="text-rose-600">*</span>
                                    </label>
                                    <input
                                        id="full_name"
                                        name="full_name"
                                        type="text"
                                        required
                                        value="{{ old('full_name') }}"
                                        placeholder="Sesuai Ijazah / Akta Kelahiran"
                                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 transition focus:border-emerald-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                    >
                                    @error('full_name')
                                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="nisn" class="block text-xs font-bold text-slate-700">
                                        NISN <span class="font-normal text-slate-400">(Opsional)</span>
                                    </label>
                                    <input
                                        id="nisn"
                                        name="nisn"
                                        type="text"
                                        value="{{ old('nisn') }}"
                                        placeholder="10 digit NISN"
                                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm font-mono text-slate-900 transition focus:border-emerald-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                    >
                                    @error('nisn')
                                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="origin_school" class="block text-xs font-bold text-slate-700">
                                        Asal Sekolah (SMP / MTs) <span class="text-rose-600">*</span>
                                    </label>
                                    <input
                                        id="origin_school"
                                        name="origin_school"
                                        type="text"
                                        required
                                        value="{{ old('origin_school') }}"
                                        placeholder="Contoh: MTs Negeri 1 ..."
                                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 transition focus:border-emerald-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                    >
                                    @error('origin_school')
                                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Pilihan Jurusan & Gelombang -->
                        <div class="border-t border-emerald-100 pt-6">
                            <h3 class="text-xs font-bold uppercase tracking-widest text-emerald-700">2. Pilihan Program &amp; Gelombang</h3>
                            <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="major_id" class="block text-xs font-bold text-slate-700">
                                        Konsentrasi Keahlian / Jurusan
                                    </label>
                                    <select
                                        id="major_id"
                                        name="major_id"
                                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 transition focus:border-emerald-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                    >
                                        <option value="">-- Pilih Jurusan (Opsional) --</option>
                                        @foreach ($majors as $major)
                                            <option value="{{ $major->id }}" @selected((string) old('major_id') === (string) $major->id)>
                                                {{ $major->code }} &mdash; {{ $major->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('major_id')
                                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="wave" class="block text-xs font-bold text-slate-700">
                                        Gelombang Pendaftaran <span class="text-rose-600">*</span>
                                    </label>
                                    <select
                                        id="wave"
                                        name="wave"
                                        required
                                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 transition focus:border-emerald-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                    >
                                        @foreach ($waves as $waveOption)
                                            <option value="{{ $waveOption }}" @selected(old('wave', 'Gelombang 1') === $waveOption)>
                                                {{ $waveOption }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('wave')
                                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Kontak & Orang Tua -->
                        <div class="border-t border-emerald-100 pt-6">
                            <h3 class="text-xs font-bold uppercase tracking-widest text-emerald-700">3. Kontak &amp; Orang Tua / Wali</h3>
                            <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="phone" class="block text-xs font-bold text-slate-700">
                                        No. HP / WhatsApp Calon Murid <span class="text-rose-600">*</span>
                                    </label>
                                    <input
                                        id="phone"
                                        name="phone"
                                        type="text"
                                        required
                                        value="{{ old('phone') }}"
                                        placeholder="Contoh: 081234567890"
                                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm font-mono text-slate-900 transition focus:border-emerald-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                    >
                                    @error('phone')
                                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="parent_name" class="block text-xs font-bold text-slate-700">
                                        Nama Orang Tua / Wali <span class="text-rose-600">*</span>
                                    </label>
                                    <input
                                        id="parent_name"
                                        name="parent_name"
                                        type="text"
                                        required
                                        value="{{ old('parent_name') }}"
                                        placeholder="Nama ayah / ibu / wali"
                                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 transition focus:border-emerald-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                    >
                                    @error('parent_name')
                                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="parent_phone" class="block text-xs font-bold text-slate-700">
                                        No. HP / WhatsApp Orang Tua / Wali <span class="text-rose-600">*</span>
                                    </label>
                                    <input
                                        id="parent_phone"
                                        name="parent_phone"
                                        type="text"
                                        required
                                        value="{{ old('parent_phone') }}"
                                        placeholder="Contoh: 081298765432"
                                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm font-mono text-slate-900 transition focus:border-emerald-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                    >
                                    @error('parent_phone')
                                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="address" class="block text-xs font-bold text-slate-700">
                                        Alamat Lengkap <span class="text-rose-600">*</span>
                                    </label>
                                    <textarea
                                        id="address"
                                        name="address"
                                        rows="3"
                                        required
                                        placeholder="Jalan, RT/RW, Desa/Kelurahan, Kecamatan, Kabupaten/Kota"
                                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 transition focus:border-emerald-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                    >{{ old('address') }}</textarea>
                                    @error('address')
                                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="notes" class="block text-xs font-bold text-slate-700">
                                        Catatan Tambahan / Informasi Beasiswa <span class="font-normal text-slate-400">(Opsional)</span>
                                    </label>
                                    <textarea
                                        id="notes"
                                        name="notes"
                                        rows="2"
                                        placeholder="Contoh: Ingin mengajukan Beasiswa Tahfidz (hafalan 3 juz), prestasi lomba, atau pertanyaan lain"
                                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 transition focus:border-emerald-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                    >{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-emerald-100 pt-6">
                            <p class="text-xs text-slate-500">
                                Dengan mengirim formulir ini, data Anda akan diproses oleh panitia SPMB {{ $schoolSetting->name }}.
                            </p>
                            <button
                                type="submit"
                                class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-900/20 transition hover:brightness-110"
                            >
                                <span>Kirim Pendaftaran Online</span>
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Sidebar Informasi SPMB -->
            <div class="min-w-0 space-y-5 lg:col-span-4">
                <div class="glass-card rounded-3xl p-6">
                    <span class="inline-block rounded-full bg-amber-100 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-amber-800">
                        Jadwal Seleksi 2027-2028
                    </span>
                    <div class="mt-4 space-y-3 text-xs">
                        <div class="rounded-2xl border border-emerald-100 bg-emerald-50/70 p-3.5">
                            <p class="font-bold text-emerald-900">Gelombang 1</p>
                            <p class="mt-0.5 font-semibold text-slate-800">01 Nov 2026 &ndash; 31 Jan 2027</p>
                            <p class="mt-0.5 text-slate-600">Tes Seleksi: 01 Feb 2027 (08.00 WIB)</p>
                        </div>
                        <div class="rounded-2xl border border-emerald-100 bg-emerald-50/70 p-3.5">
                            <p class="font-bold text-emerald-900">Gelombang 2</p>
                            <p class="mt-0.5 font-semibold text-slate-800">02 Feb &ndash; 28 Apr 2027</p>
                            <p class="mt-0.5 text-slate-600">Tes Seleksi: 28 Apr 2027 (08.00 WIB)</p>
                        </div>
                        <div class="rounded-2xl border border-emerald-100 bg-emerald-50/70 p-3.5">
                            <p class="font-bold text-emerald-900">Gelombang 3</p>
                            <p class="mt-0.5 font-semibold text-slate-800">29 Apr &ndash; 01 Jun 2027</p>
                            <p class="mt-0.5 text-slate-600">Tes Seleksi: 01 Jun 2027 (08.00 WIB)</p>
                        </div>
                    </div>
                </div>

                <div class="school-card rounded-3xl p-6">
                    <h3 class="text-sm font-extrabold text-slate-900">Syarat Berkas Daftar Ulang</h3>
                    <p class="mt-1 text-xs text-slate-500">Fotocopy masing-masing 2 lembar saat verifikasi di sekolah:</p>
                    <ul class="mt-3 space-y-1.5 text-xs text-slate-700 list-disc list-inside">
                        <li>Formulir / Kode Pendaftaran Online</li>
                        <li>Fc. Akta Kelahiran &amp; Kartu Keluarga</li>
                        <li>Fc. KTP Orang Tua / Wali</li>
                        <li>Fc. Ijazah / SKL dilegalisir</li>
                        <li>Fc. NISN &amp; Rapor Semester Akhir</li>
                    </ul>
                </div>

                <div class="rounded-3xl bg-gradient-to-br from-emerald-900 to-teal-900 p-6 text-white shadow-lg">
                    <h3 class="text-sm font-extrabold">Butuh Bantuan Panitia?</h3>
                    <p class="mt-1 text-xs leading-relaxed text-emerald-100/85">
                        Pelayanan setiap hari pukul 08.00 &ndash; 16.00 WIB. Hubungi narahubung resmi kami:
                    </p>
                    <div class="mt-4 space-y-2.5">
                        <a
                            href="https://wa.me/6282117872516?text={{ rawurlencode('Assalamualaikum, saya ingin bertanya informasi SPMB 2027-2028 SMK Plus Al-Hikam.') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="block rounded-xl border border-white/25 bg-white/10 px-4 py-2.5 text-center text-xs font-semibold text-white transition hover:bg-white/20"
                        >
                            WA M Taufik H, S.Pd (0821-1787-2516)
                        </a>
                        <a
                            href="https://wa.me/6281318627177?text={{ rawurlencode('Assalamualaikum, saya ingin bertanya informasi SPMB 2027-2028 SMK Plus Al-Hikam.') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="block rounded-xl border border-white/25 bg-white/10 px-4 py-2.5 text-center text-xs font-semibold text-white transition hover:bg-white/20"
                        >
                            WA Amelisa (0813-1862-7177)
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
