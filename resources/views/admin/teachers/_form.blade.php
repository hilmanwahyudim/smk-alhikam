<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Nama Lengkap</label>
        <input id="name" type="text" name="name" value="{{ old('name', $teacher->name) }}" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>
    <div>
        <label for="position" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Jabatan</label>
        <input id="position" type="text" name="position" value="{{ old('position', $teacher->position) }}" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>
    <div>
        <label for="subject" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Mata Pelajaran / Bidang</label>
        <input id="subject" type="text" name="subject" value="{{ old('subject', $teacher->subject) }}" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>
    <div>
        <label for="sort_order" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Urutan Tampil</label>
        <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $teacher->sort_order ?? 0) }}" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>
    <div class="md:col-span-2">
        <label for="photo" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Foto Guru (Opsional)</label>
        <input id="photo" type="file" name="photo" accept="image/*" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2 text-sm">
    </div>
    <div class="md:col-span-2">
        <label for="bio" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Bio Singkat</label>
        <textarea id="bio" name="bio" rows="3" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">{{ old('bio', $teacher->bio) }}</textarea>
    </div>
</div>
