<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Judul</label>
        <input id="title" type="text" name="title" value="{{ old('title', $post->title) }}" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>
    <div>
        <label for="type" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Tipe</label>
        <select id="type" name="type" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            <option value="news" @selected(old('type', $post->type) === 'news')>Berita</option>
            <option value="announcement" @selected(old('type', $post->type) === 'announcement')>Pengumuman</option>
        </select>
    </div>
    <div>
        <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Status</label>
        <select id="status" name="status" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            <option value="published" @selected(old('status', $post->status) === 'published')>Published</option>
            <option value="draft" @selected(old('status', $post->status) === 'draft')>Draft</option>
        </select>
    </div>
    <div>
        <label for="published_at" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Tanggal Terbit (Opsional)</label>
        <input id="published_at" type="datetime-local" name="published_at" value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\TH:i')) }}" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>
    <div>
        <label for="thumbnail" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Thumbnail (Opsional)</label>
        <input id="thumbnail" type="file" name="thumbnail" accept="image/*" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2 text-sm">
    </div>
    <div class="md:col-span-2">
        <label for="excerpt" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Ringkasan</label>
        <textarea id="excerpt" name="excerpt" rows="2" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">{{ old('excerpt', $post->excerpt) }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label for="content" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Isi Konten</label>
        <textarea id="content" name="content" rows="8" required class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">{{ old('content', $post->content) }}</textarea>
    </div>
</div>
