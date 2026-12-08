@extends('layouts.admin')

@section('title', 'Pengaturan Sekolah')
@section('page_title', 'Pengaturan Sekolah & Portal')

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="glass-v22-panel rounded-3xl p-6 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Nama Sekolah</label>
                <input id="name" type="text" name="name" value="{{ old('name', $schoolSetting->name) }}" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="founded_year" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Tahun Berdiri</label>
                <input id="founded_year" type="number" name="founded_year" value="{{ old('founded_year', $schoolSetting->founded_year) }}" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            </div>
            <div class="md:col-span-2">
                <label for="tagline" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Tagline</label>
                <input id="tagline" type="text" name="tagline" value="{{ old('tagline', $schoolSetting->tagline) }}" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="cbt_url" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">URL Portal Ujian CBT</label>
                <input id="cbt_url" type="url" name="cbt_url" value="{{ old('cbt_url', $schoolSetting->cbt_url) }}" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="elearning_url" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">URL Portal E-Learning</label>
                <input id="elearning_url" type="url" name="elearning_url" value="{{ old('elearning_url', $schoolSetting->elearning_url) }}" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Telepon / WhatsApp PPDB</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone', $schoolSetting->phone) }}" placeholder="Contoh: 081234567890" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $schoolSetting->email) }}" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            </div>
            <div class="md:col-span-2">
                <label for="address" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Alamat</label>
                <input id="address" type="text" name="address" value="{{ old('address', $schoolSetting->address) }}" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            </div>
            <div class="md:col-span-2">
                <label for="history" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Sejarah Sekolah</label>
                <textarea id="history" name="history" rows="4" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">{{ old('history', $schoolSetting->history) }}</textarea>
            </div>
            <div>
                <label for="vision" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Visi</label>
                <textarea id="vision" name="vision" rows="4" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">{{ old('vision', $schoolSetting->vision) }}</textarea>
            </div>
            <div>
                <label for="mission" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Misi</label>
                <textarea id="mission" name="mission" rows="4" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">{{ old('mission', $schoolSetting->mission) }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label for="logo" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Logo Sekolah (Opsional — JPG, PNG, WebP, maks 2MB)</label>
                <input id="logo" type="file" name="logo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2 text-sm">
                @if ($schoolSetting->logo_path)
                    <img src="{{ $schoolSetting->logo_path }}" alt="Logo saat ini" class="mt-3 h-14 rounded-xl border border-white/15 bg-slate-900 p-1.5 object-contain">
                @endif
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="rounded-xl bg-gradient-to-r from-cyan-500 to-indigo-500 px-6 py-2.5 text-sm font-bold text-slate-950 shadow-lg shadow-cyan-500/20 hover:brightness-110 transition">
                Simpan Pengaturan
            </button>
        </div>
    </form>
@endsection
