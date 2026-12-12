<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Nama Lengkap</label>
        <input id="name" type="text" name="name" value="{{ old('name', $testimonial->name) }}" required maxlength="150" placeholder="Contoh: Muhammad Fajar Sidik" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>

    <div>
        <label for="role" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Peran / Keterangan</label>
        <input id="role" type="text" name="role" value="{{ old('role', $testimonial->role) }}" required maxlength="150" placeholder="Contoh: Alumni PPLG 2024 atau Wali Santri" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>

    <div class="md:col-span-2">
        <label for="quote" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Kutipan Testimoni</label>
        <textarea id="quote" name="quote" rows="4" required placeholder="Tuliskan pengalaman belajar, praktik industri, atau kesan wali santri..." class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">{{ old('quote', $testimonial->quote) }}</textarea>
    </div>

    <div>
        <label for="sort_order" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Urutan Tampil</label>
        <input id="sort_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>

    <div>
        <label for="photo" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Foto Profil (Opsional)</label>
        <input id="photo" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2 text-sm">
        <p class="mt-1 text-[11px] text-slate-500">Format JPG, JPEG, PNG, atau WEBP (maks. 8 MB). Kosongkan untuk memakai avatar inisial otomatis.</p>
        @if ($testimonial->photo_path)
            <div class="mt-2.5 flex items-center gap-3">
                <img src="{{ $testimonial->photo_path }}" alt="{{ $testimonial->name }}" class="h-12 w-12 rounded-xl border border-slate-200/80 bg-white object-cover">
                <span class="text-xs text-slate-600">Foto saat ini akan diganti jika Anda mengunggah file baru.</span>
            </div>
        @endif
    </div>

    <div class="md:col-span-2">
        <input type="hidden" name="is_active" value="0">
        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $testimonial->is_active ?? true)) class="rounded border-slate-300 bg-white text-emerald-600 focus:ring-emerald-500">
            <span>Aktifkan (tampilkan testimoni ini di halaman beranda)</span>
        </label>
    </div>
</div>
