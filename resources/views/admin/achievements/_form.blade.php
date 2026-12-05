<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Judul Prestasi</label>
        <input id="title" type="text" name="title" value="{{ old('title', $achievement->title) }}" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>
    <div>
        <label for="rank" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Peringkat / Juara</label>
        <input id="rank" type="text" name="rank" value="{{ old('rank', $achievement->rank) }}" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>
    <div>
        <label for="level" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Tingkat</label>
        <input id="level" type="text" name="level" value="{{ old('level', $achievement->level) }}" required placeholder="Kabupaten / Provinsi / Nasional" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>
    <div>
        <label for="year" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Tahun</label>
        <input id="year" type="number" name="year" value="{{ old('year', $achievement->year) }}" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>
    <div>
        <label for="recipient" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Peraih (Siswa / Tim)</label>
        <input id="recipient" type="text" name="recipient" value="{{ old('recipient', $achievement->recipient) }}" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>
    <div>
        <label for="image" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Foto Dokumentasi (Opsional)</label>
        <input id="image" type="file" name="image" accept="image/*" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2 text-sm">
    </div>
    <div class="md:col-span-2">
        <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Deskripsi</label>
        <textarea id="description" name="description" rows="3" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">{{ old('description', $achievement->description) }}</textarea>
    </div>
</div>
