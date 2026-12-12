<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Nama Jurusan</label>
        <input id="name" type="text" name="name" value="{{ old('name', $major->name) }}" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>
    <div>
        <label for="code" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Kode Singkat</label>
        <input id="code" type="text" name="code" value="{{ old('code', $major->code) }}" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>
    <div class="md:col-span-2">
        <label for="summary" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Ringkasan Singkat</label>
        <input id="summary" type="text" name="summary" value="{{ old('summary', $major->summary) }}" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>
    <div class="md:col-span-2">
        <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Deskripsi</label>
        <textarea id="description" name="description" rows="4" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">{{ old('description', $major->description) }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label for="career_prospects" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Prospek Karier</label>
        <textarea id="career_prospects" name="career_prospects" rows="3" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">{{ old('career_prospects', $major->career_prospects) }}</textarea>
    </div>
    <div>
        <label for="sort_order" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Urutan Tampil</label>
        <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $major->sort_order ?? 0) }}" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>
    <div>
        <label for="image" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Gambar Jurusan (Opsional)</label>
        <input id="image" type="file" name="image" accept="image/*" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2 text-sm">
    </div>
    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $major->is_featured)) class="rounded border-slate-300 bg-white text-sky-600 focus:ring-sky-500">
            <span>Tampilkan sebagai Jurusan Unggulan di Beranda</span>
        </label>
    </div>
</div>
