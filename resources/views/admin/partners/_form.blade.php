<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Nama Mitra / Instansi</label>
        <input id="name" type="text" name="name" value="{{ old('name', $partner->name) }}" required maxlength="150" placeholder="Contoh: PT. Telkom Indonesia (Witel Bandung)" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>

    <div>
        <label for="sector" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Bidang / Sektor Usaha (Opsional)</label>
        <input id="sector" type="text" name="sector" value="{{ old('sector', $partner->sector) }}" maxlength="120" placeholder="Contoh: Telekomunikasi & Infrastruktur Digital" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>

    <div>
        <label for="major_focus" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Fokus Jurusan / Konsentrasi (Opsional)</label>
        <input id="major_focus" type="text" name="major_focus" value="{{ old('major_focus', $partner->major_focus) }}" maxlength="100" list="major-focus-options" placeholder="Contoh: PPLG, MPLB, Agribisnis Ternak" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
        <datalist id="major-focus-options">
            <option value="PPLG"></option>
            <option value="MPLB"></option>
            <option value="Agribisnis Ternak"></option>
        </datalist>
    </div>

    <div>
        <label for="city" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Kota / Kabupaten (Opsional)</label>
        <input id="city" type="text" name="city" value="{{ old('city', $partner->city) }}" maxlength="100" placeholder="Contoh: Sumedang" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>

    <div>
        <label for="sort_order" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Urutan Tampil</label>
        <input id="sort_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', $partner->sort_order ?? 0) }}" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>

    <div>
        <label for="logo" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Logo Mitra (Opsional)</label>
        <input id="logo" type="file" name="logo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2 text-sm">
        <p class="mt-1 text-[11px] text-slate-500">Format JPG, JPEG, PNG, atau WEBP (maks. 8 MB). Kosongkan untuk memakai lencana monogram otomatis.</p>
        @if ($partner->logo_path)
            <div class="mt-2.5 flex items-center gap-3">
                <img src="{{ $partner->logo_path }}" alt="Logo {{ $partner->name }}" class="h-12 w-12 rounded-xl border border-slate-200/80 bg-white object-contain p-1">
                <span class="text-xs text-slate-600">Logo saat ini akan diganti jika Anda mengunggah file baru.</span>
            </div>
        @endif
    </div>

    <div class="md:col-span-2">
        <input type="hidden" name="is_active" value="0">
        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $partner->is_active ?? true)) class="rounded border-slate-300 bg-white text-emerald-600 focus:ring-emerald-500">
            <span>Aktifkan (tampilkan mitra industri ini di halaman beranda)</span>
        </label>
    </div>
</div>
