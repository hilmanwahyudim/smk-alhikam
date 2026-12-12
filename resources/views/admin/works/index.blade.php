@extends('layouts.admin')

@section('title', 'Kelola Karya Siswa')
@section('page_title', 'Etalase Karya Siswa')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-xs font-medium text-slate-600">
            Kelola portofolio dan karya proyek siswa PPLG, MPLB, dan Agribisnis Ternak.
        </p>
        <div class="flex items-center gap-2.5">
            <a
                href="{{ route('works.index') }}"
                target="_blank"
                rel="noopener noreferrer"
                class="rounded-xl border border-slate-200/90 bg-white/80 px-4 py-2 text-xs font-bold text-slate-800 shadow-2xs hover:border-sky-300 hover:bg-white hover:text-sky-800 transition"
            >
                Lihat Halaman Publik &nearr;
            </a>
            <a
                href="{{ route('admin.works.create') }}"
                class="rounded-xl bg-gradient-to-r from-sky-600 to-teal-600 px-4 py-2 text-sm font-bold text-white shadow-md shadow-sky-600/20 hover:brightness-105 transition"
            >
                + Tambah Karya
            </a>
        </div>
    </div>

    <div class="glass-v22-panel overflow-hidden rounded-3xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200/70 bg-white/60 text-xs uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-5 py-3.5">Karya</th>
                        <th class="px-5 py-3.5">Jurusan</th>
                        <th class="px-5 py-3.5">Siswa &amp; Kelas</th>
                        <th class="px-5 py-3.5">Unggulan</th>
                        <th class="px-5 py-3.5">Urutan</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/60">
                    @forelse ($works as $work)
                        <tr class="hover:bg-sky-50/40 transition">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    @if ($work->image_path)
                                        <img
                                            src="{{ $work->image_path }}"
                                            alt="{{ $work->title }}"
                                            class="h-11 w-14 shrink-0 rounded-xl border border-slate-200/80 object-cover bg-white"
                                        >
                                    @else
                                        <div class="flex h-11 w-14 shrink-0 items-center justify-center rounded-xl border border-sky-200/70 bg-sky-500/12 font-mono text-[10px] font-bold text-sky-900">
                                            {{ $work->major?->code ?? 'KRY' }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-semibold text-slate-900">{{ $work->title }}</p>
                                        <p class="mt-0.5 line-clamp-1 text-xs text-slate-500">{{ $work->summary }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                @if ($work->major)
                                    <span class="rounded-full border border-sky-200/70 bg-sky-500/12 px-2.5 py-0.5 font-mono text-xs font-bold text-sky-900">
                                        {{ $work->major->code }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-500">&mdash;</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="text-xs font-semibold text-slate-900">{{ $work->student_name }}</p>
                                <p class="font-mono text-[11px] text-slate-500">{{ $work->class_year }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $work->is_featured ? 'border border-emerald-200/80 bg-emerald-100/80 text-emerald-800' : 'border border-slate-200/80 bg-slate-100/80 text-slate-600' }}">
                                    {{ $work->is_featured ? 'Ya' : 'Tidak' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs text-slate-500">{{ $work->sort_order }}</td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.works.edit', $work) }}" class="text-sky-700 hover:text-sky-900 font-semibold">Edit</a>
                                <form method="POST" action="{{ route('admin.works.destroy', $work) }}" class="inline" onsubmit="return confirm('Hapus karya siswa ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-800 font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-slate-500">Belum ada data karya siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
