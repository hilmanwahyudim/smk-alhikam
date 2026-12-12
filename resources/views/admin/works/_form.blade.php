<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Judul Karya</label>
        <input id="title" type="text" name="title" value="{{ old('title', $work->title) }}" required placeholder="Contoh: Aplikasi Manajemen Hafalan & Absensi Santri" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>

    <div>
        <label for="major_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Konsentrasi Keahlian / Jurusan</label>
        <select id="major_id" name="major_id" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            <option value="">-- Pilih Jurusan (Opsional) --</option>
            @foreach ($majors as $major)
                <option value="{{ $major->id }}" @selected((string) old('major_id', $work->major_id) === (string) $major->id)>
                    {{ $major->code }} &mdash; {{ $major->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="class_year" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Kelas / Tahun</label>
        <input id="class_year" type="text" name="class_year" value="{{ old('class_year', $work->class_year) }}" required placeholder="Contoh: XII PPLG / 2026" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>

    <div>
        <label for="student_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Nama Siswa / Tim</label>
        <input id="student_name" type="text" name="student_name" value="{{ old('student_name', $work->student_name) }}" required placeholder="Contoh: Ahmad Fauzan & Tim XII PPLG" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>

    <div>
        <label for="project_url" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Tautan Proyek / Demo (Opsional)</label>
        <input id="project_url" type="url" name="project_url" value="{{ old('project_url', $work->project_url) }}" placeholder="https://..." class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>

    <div class="md:col-span-2">
        <label for="summary" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Ringkasan Singkat</label>
        <input id="summary" type="text" name="summary" value="{{ old('summary', $work->summary) }}" required maxlength="255" placeholder="Deskripsi singkat 1-2 kalimat untuk kartu etalase" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>

    <div class="md:col-span-2">
        <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Deskripsi Lengkap (Opsional)</label>
        <textarea id="description" name="description" rows="4" placeholder="Ceritakan latar belakang, fitur utama, atau manfaat proyek..." class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">{{ old('description', $work->description) }}</textarea>
    </div>

    <div>
        <label for="sort_order" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Urutan Tampil</label>
        <input id="sort_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', $work->sort_order ?? 0) }}" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
    </div>

    <div>
        <label for="image" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Foto / Preview Karya (Opsional)</label>
        <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2 text-sm">
        <p class="mt-1 text-[11px] text-slate-500">Format JPG, JPEG, PNG, atau WEBP (maks. 8 MB).</p>
        @if ($work->image_path)
            <div class="mt-2.5 flex items-center gap-3">
                <img src="{{ $work->image_path }}" alt="{{ $work->title }}" class="h-14 w-20 rounded-xl border border-slate-200/80 object-cover bg-white">
                <span class="text-xs text-slate-600">Gambar saat ini akan diganti jika Anda mengunggah file baru.</span>
            </div>
        @endif
    </div>

    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $work->is_featured)) class="rounded border-slate-300 bg-white text-sky-600 focus:ring-sky-500">
            <span>Tampilkan sebagai Karya Unggulan (prioritas di etalase)</span>
        </label>
    </div>
</div>
