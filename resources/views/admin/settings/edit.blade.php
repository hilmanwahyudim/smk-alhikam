@extends('layouts.admin')

@section('title', 'Pengaturan Sekolah')
@section('page_title', 'Pengaturan Sekolah & Portal')

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="glass-v22-panel rounded-3xl p-6 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Nama Sekolah</label>
                <input id="name" type="text" name="name" value="{{ old('name', $schoolSetting->name) }}" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="founded_year" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Tahun Berdiri</label>
                <input id="founded_year" type="number" name="founded_year" value="{{ old('founded_year', $schoolSetting->founded_year) }}" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            </div>
            <div class="md:col-span-2">
                <label for="tagline" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Tagline</label>
                <input id="tagline" type="text" name="tagline" value="{{ old('tagline', $schoolSetting->tagline) }}" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="cbt_url" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">URL Portal Ujian CBT</label>
                <input id="cbt_url" type="url" name="cbt_url" value="{{ old('cbt_url', $schoolSetting->cbt_url) }}" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="elearning_url" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">URL Portal E-Learning</label>
                <input id="elearning_url" type="url" name="elearning_url" value="{{ old('elearning_url', $schoolSetting->elearning_url) }}" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Telepon / WhatsApp PPDB</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone', $schoolSetting->phone) }}" placeholder="Contoh: 081234567890" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $schoolSetting->email) }}" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            </div>
            <div class="md:col-span-2">
                <label for="address" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Alamat</label>
                <input id="address" type="text" name="address" value="{{ old('address', $schoolSetting->address) }}" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            </div>
            <div class="md:col-span-2">
                <label for="history" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Sejarah Sekolah</label>
                <textarea id="history" name="history" rows="4" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">{{ old('history', $schoolSetting->history) }}</textarea>
            </div>
            <div>
                <label for="vision" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Visi</label>
                <textarea id="vision" name="vision" rows="4" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">{{ old('vision', $schoolSetting->vision) }}</textarea>
            </div>
            <div>
                <label for="mission" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Misi</label>
                <textarea id="mission" name="mission" rows="4" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">{{ old('mission', $schoolSetting->mission) }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label for="logo" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Logo Sekolah (Opsional — JPG, PNG, WebP, maks 8MB)</label>
                <input id="logo" type="file" name="logo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2 text-sm">
                @if ($schoolSetting->logo_path)
                    <img src="{{ $schoolSetting->logo_path }}" alt="Logo saat ini" class="mt-3 h-14 rounded-xl border border-slate-200/80 bg-white p-1.5 object-contain shadow-2xs">
                @endif
            </div>
            <div class="md:col-span-2">
                <label for="hero_image" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Foto Hero Beranda (Opsional — JPG, PNG, WebP, maks 8MB)</label>
                <input id="hero_image" type="file" name="hero_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2 text-sm">
                @if ($schoolSetting->hero_image_path)
                    <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-end">
                        <img
                            src="{{ asset(ltrim($schoolSetting->hero_image_path, '/')) }}"
                            alt="Foto hero beranda saat ini"
                            class="h-36 w-full max-w-sm rounded-2xl border border-slate-200/80 bg-white object-cover shadow-2xs"
                        >
                        <label class="inline-flex items-center gap-2 rounded-xl border border-rose-200/80 bg-rose-50/75 px-3.5 py-2 text-xs font-semibold text-rose-800 cursor-pointer hover:bg-rose-100/75 transition">
                            <input
                                type="checkbox"
                                name="remove_hero_image"
                                value="1"
                                @checked(old('remove_hero_image'))
                                class="h-4 w-4 rounded border-rose-300 text-rose-600 focus:ring-rose-500"
                            >
                            <span>Hapus foto hero saat ini</span>
                        </label>
                    </div>
                @endif
            </div>
        </div>

        <!-- Pengaturan SPMB (White Glassmorphism Accent Section) -->
        <div class="rounded-2xl border border-sky-200/80 bg-sky-50/55 p-5 sm:p-6 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-sky-200/70 pb-3.5">
                <div>
                    <span class="inline-flex items-center rounded-full border border-sky-200/80 bg-sky-500/15 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-sky-900">
                        SPMB Dinamis
                    </span>
                    <h2 class="mt-1.5 text-base font-extrabold text-slate-900">Informasi SPMB (Penerimaan Murid Baru)</h2>
                    <p class="mt-0.5 text-xs text-slate-600">
                        Tampil pada bagian SPMB di halaman beranda. Kosongkan kolom untuk menggunakan teks bawaan brosur; nomor WA otomatis dinormalisasi ke tautan <code class="font-mono text-[11px]">wa.me/62...</code>.
                    </p>
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="spmb_title" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Judul / Label SPMB</label>
                    <input
                        id="spmb_title"
                        type="text"
                        name="spmb_title"
                        value="{{ old('spmb_title', $schoolSetting->spmbValue('spmb_title')) }}"
                        placeholder="SPMB Tahun Ajaran 2027-2028 • Sistem Penerimaan Murid Baru"
                        class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm"
                    >
                </div>

                <div>
                    <label for="spmb_form_url" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">URL Formulir Pendaftaran Online</label>
                    <input
                        id="spmb_form_url"
                        type="url"
                        name="spmb_form_url"
                        value="{{ old('spmb_form_url', $schoolSetting->spmbValue('spmb_form_url')) }}"
                        placeholder="https://bit.ly/pendaftaran-smkalhikam"
                        class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm"
                    >
                </div>

                <div>
                    <label for="spmb_service_hours" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Jam Pelayanan SPMB</label>
                    <input
                        id="spmb_service_hours"
                        type="text"
                        name="spmb_service_hours"
                        value="{{ old('spmb_service_hours', $schoolSetting->spmbValue('spmb_service_hours')) }}"
                        placeholder="Setiap Hari 08.00 – 16.00 WIB"
                        class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm"
                    >
                </div>

                <div class="md:col-span-2 grid gap-4 md:grid-cols-3">
                    <div>
                        <label for="spmb_wave_1" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Jadwal Gelombang 1</label>
                        <textarea
                            id="spmb_wave_1"
                            name="spmb_wave_1"
                            rows="3"
                            placeholder="Baris 1: Periode pendaftaran&#10;Baris 2: Jadwal tes seleksi"
                            class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm"
                        >{{ old('spmb_wave_1', $schoolSetting->spmbValue('spmb_wave_1')) }}</textarea>
                    </div>
                    <div>
                        <label for="spmb_wave_2" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Jadwal Gelombang 2</label>
                        <textarea
                            id="spmb_wave_2"
                            name="spmb_wave_2"
                            rows="3"
                            placeholder="Baris 1: Periode pendaftaran&#10;Baris 2: Jadwal tes seleksi"
                            class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm"
                        >{{ old('spmb_wave_2', $schoolSetting->spmbValue('spmb_wave_2')) }}</textarea>
                    </div>
                    <div>
                        <label for="spmb_wave_3" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Jadwal Gelombang 3</label>
                        <textarea
                            id="spmb_wave_3"
                            name="spmb_wave_3"
                            rows="3"
                            placeholder="Baris 1: Periode pendaftaran&#10;Baris 2: Jadwal tes seleksi"
                            class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm"
                        >{{ old('spmb_wave_3', $schoolSetting->spmbValue('spmb_wave_3')) }}</textarea>
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label for="spmb_requirements" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Syarat Pendaftaran</label>
                    <textarea
                        id="spmb_requirements"
                        name="spmb_requirements"
                        rows="3"
                        class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm"
                    >{{ old('spmb_requirements', $schoolSetting->spmbValue('spmb_requirements')) }}</textarea>
                </div>

                <div>
                    <label for="spmb_wa_1_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Nama Narahubung WA 1</label>
                    <input
                        id="spmb_wa_1_name"
                        type="text"
                        name="spmb_wa_1_name"
                        value="{{ old('spmb_wa_1_name', $schoolSetting->spmbValue('spmb_wa_1_name')) }}"
                        placeholder="M Taufik H, S.Pd"
                        class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm"
                    >
                </div>

                <div>
                    <label for="spmb_wa_1_number" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Nomor WhatsApp 1</label>
                    <input
                        id="spmb_wa_1_number"
                        type="text"
                        name="spmb_wa_1_number"
                        value="{{ old('spmb_wa_1_number', $schoolSetting->spmbValue('spmb_wa_1_number')) }}"
                        placeholder="0821-1787-2516"
                        class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm"
                    >
                </div>

                <div>
                    <label for="spmb_wa_2_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Nama Narahubung WA 2</label>
                    <input
                        id="spmb_wa_2_name"
                        type="text"
                        name="spmb_wa_2_name"
                        value="{{ old('spmb_wa_2_name', $schoolSetting->spmbValue('spmb_wa_2_name')) }}"
                        placeholder="Amelisa"
                        class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm"
                    >
                </div>

                <div>
                    <label for="spmb_wa_2_number" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Nomor WhatsApp 2</label>
                    <input
                        id="spmb_wa_2_number"
                        type="text"
                        name="spmb_wa_2_number"
                        value="{{ old('spmb_wa_2_number', $schoolSetting->spmbValue('spmb_wa_2_number')) }}"
                        placeholder="0813-1862-7177"
                        class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm"
                    >
                </div>

                <div class="md:col-span-2 border-t border-sky-200/70 pt-4">
                    <label for="spmb_brochure" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Brosur SPMB (PDF) (Opsional — format PDF, maks 10MB)</label>
                    <input
                        id="spmb_brochure"
                        type="file"
                        name="spmb_brochure"
                        accept="application/pdf"
                        class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2 text-sm"
                    >
                    @if ($schoolSetting->spmb_brochure_path)
                        <div class="mt-3 flex flex-wrap items-center gap-3">
                            <a
                                href="{{ asset(ltrim($schoolSetting->spmb_brochure_path, '/')) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-xl border border-sky-200 bg-white px-3.5 py-2 text-xs font-bold text-sky-900 shadow-2xs transition hover:border-sky-400 hover:bg-sky-50"
                            >
                                <svg class="h-4 w-4 shrink-0 text-sky-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span>Lihat / Unduh Brosur PDF Saat Ini</span>
                            </a>
                            <label class="inline-flex items-center gap-2 rounded-xl border border-rose-200/80 bg-rose-50/75 px-3.5 py-2 text-xs font-semibold text-rose-800 cursor-pointer hover:bg-rose-100/75 transition">
                                <input
                                    type="checkbox"
                                    name="remove_spmb_brochure"
                                    value="1"
                                    @checked(old('remove_spmb_brochure'))
                                    class="h-4 w-4 rounded border-rose-300 text-rose-600 focus:ring-rose-500"
                                >
                                <span>Hapus brosur saat ini</span>
                            </label>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="rounded-xl bg-gradient-to-r from-sky-600 to-teal-600 px-6 py-2.5 text-sm font-bold text-white shadow-md shadow-sky-600/20 hover:brightness-105 transition">
                Simpan Pengaturan
            </button>
        </div>
    </form>
@endsection
