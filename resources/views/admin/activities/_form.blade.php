<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Judul Kegiatan</label>
        <input id="title" type="text" name="title" value="{{ old('title', $activity->title) }}" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>
    <div>
        <label for="category" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Kategori</label>
        <input id="category" type="text" name="category" value="{{ old('category', $activity->category) }}" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>
    <div>
        <label for="activity_date" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Tanggal Kegiatan</label>
        <input id="activity_date" type="date" name="activity_date" value="{{ old('activity_date', optional($activity->activity_date)->format('Y-m-d')) }}" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>
    <div>
        <label for="image" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Foto {{ $activity->exists ? '(Opsional jika tidak diganti)' : '(Wajib)' }}</label>
        <input id="image" type="file" name="image" accept="image/*" {{ $activity->exists ? '' : 'required' }} class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2 text-sm">
    </div>
    <div class="md:col-span-2">
        <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Deskripsi</label>
        <textarea id="description" name="description" rows="3" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">{{ old('description', $activity->description) }}</textarea>
    </div>
</div>
