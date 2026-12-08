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
                class="rounded-xl border border-[#6abcd2]/50 bg-white px-4 py-2 text-xs font-bold text-[#0a2229] hover:bg-[#6abcd2]/15 transition"
            >
                Lihat Halaman Publik &nearr;
            </a>
            <a
                href="{{ route('admin.works.create') }}"
                class="rounded-xl bg-[#6abcd2] px-4 py-2 text-sm font-bold text-[#0a2229] shadow-sm hover:bg-[#56abc4] transition"
            >
                + Tambah Karya
            </a>
        </div>
    </div>

    <div class="glass-v22-panel overflow-hidden rounded-3xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-white/10 bg-white/5 text-xs uppercase tracking-wider text-slate-300">
                    <tr>
                        <th class="px-5 py-3.5">Karya</th>
                        <th class="px-5 py-3.5">Jurusan</th>
                        <th class="px-5 py-3.5">Siswa &amp; Kelas</th>
                        <th class="px-5 py-3.5">Unggulan</th>
                        <th class="px-5 py-3.5">Urutan</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse ($works as $work)
                        <tr>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    @if ($work->image_path)
                                        <img
                                            src="{{ $work->image_path }}"
                                            alt="{{ $work->title }}"
                                            class="h-11 w-14 shrink-0 rounded-xl border border-slate-200 object-cover bg-slate-100"
                                        >
                                    @else
                                        <div class="flex h-11 w-14 shrink-0 items-center justify-center rounded-xl bg-[#6abcd2]/20 font-mono text-[10px] font-bold text-[#0a2229]">
                                            {{ $work->major?->code ?? 'KRY' }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-semibold text-white">{{ $work->title }}</p>
                                        <p class="mt-0.5 line-clamp-1 text-xs text-slate-400">{{ $work->summary }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                @if ($work->major)
                                    <span class="rounded-full bg-[#6abcd2]/25 px-2.5 py-0.5 font-mono text-xs font-bold text-[#0a2229]">
                                        {{ $work->major->code }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400">&mdash;</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="text-xs font-semibold text-white">{{ $work->student_name }}</p>
                                <p class="font-mono text-[11px] text-slate-400">{{ $work->class_year }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $work->is_featured ? 'bg-emerald-500/20 text-emerald-300' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $work->is_featured ? 'Ya' : 'Tidak' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs text-slate-400">{{ $work->sort_order }}</td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.works.edit', $work) }}" class="text-cyan-300 hover:text-cyan-200 font-semibold">Edit</a>
                                <form method="POST" action="{{ route('admin.works.destroy', $work) }}" class="inline" onsubmit="return confirm('Hapus karya siswa ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-300 hover:text-rose-200 font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-slate-400">Belum ada data karya siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
