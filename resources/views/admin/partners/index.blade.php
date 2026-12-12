@extends('layouts.admin')

@section('title', 'Kelola Mitra Industri')
@section('page_title', 'Mitra Industri & Tempat PKL')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-xs font-medium text-slate-600">
            Kelola daftar mitra dunia usaha, dunia industri (DUDI), dan instansi tempat PKL siswa.
        </p>
        <div class="flex items-center gap-2.5">
            <a
                href="{{ route('home') }}#mitra"
                target="_blank"
                rel="noopener noreferrer"
                class="rounded-xl border border-slate-200/90 bg-white/80 px-4 py-2 text-xs font-bold text-slate-800 shadow-2xs hover:border-sky-300 hover:bg-white hover:text-sky-800 transition"
            >
                Lihat di Beranda &nearr;
            </a>
            <a
                href="{{ route('admin.partners.create') }}"
                class="rounded-xl bg-gradient-to-r from-sky-600 to-teal-600 px-4 py-2 text-sm font-bold text-white shadow-md shadow-sky-600/20 hover:brightness-105 transition"
            >
                + Tambah Mitra
            </a>
        </div>
    </div>

    <div class="glass-v22-panel overflow-hidden rounded-3xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200/70 bg-white/60 text-xs uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-5 py-3.5">Mitra Industri</th>
                        <th class="px-5 py-3.5">Fokus Jurusan</th>
                        <th class="px-5 py-3.5">Kota</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Urutan</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/60">
                    @forelse ($partners as $partner)
                        @php
                            $initials = collect(preg_split('/\s+/', trim($partner->name)) ?: [])
                                ->map(fn ($word) => trim($word, ".,()"))
                                ->filter(fn ($word) => $word !== '' && ! in_array(mb_strtoupper($word), ['PT', 'CV', 'UD', 'PD', 'KOPERASI', 'KANTOR'], true))
                                ->take(2)
                                ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
                                ->implode('');
                        @endphp
                        <tr class="hover:bg-sky-50/40 transition">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    @if ($partner->logo_path)
                                        <img
                                            src="{{ $partner->logo_path }}"
                                            alt="Logo {{ $partner->name }}"
                                            class="h-11 w-11 shrink-0 rounded-xl border border-slate-200/80 bg-white object-contain p-1"
                                        >
                                    @else
                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-emerald-200/80 bg-emerald-500/10 font-mono text-xs font-extrabold text-emerald-900">
                                            {{ $initials ?: 'MI' }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-semibold text-slate-900">{{ $partner->name }}</p>
                                        <p class="mt-0.5 line-clamp-1 text-xs text-slate-500">{{ $partner->sector ?? '—' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                @if ($partner->major_focus)
                                    <span class="rounded-full border border-sky-200/70 bg-sky-500/12 px-2.5 py-0.5 font-mono text-xs font-bold text-sky-900">
                                        {{ $partner->major_focus }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-500">&mdash;</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-xs font-medium text-slate-700">{{ $partner->city ?? '—' }}</td>
                            <td class="px-5 py-3.5">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $partner->is_active ? 'border border-emerald-200/80 bg-emerald-100/80 text-emerald-800' : 'border border-slate-200/80 bg-slate-100/80 text-slate-600' }}">
                                    {{ $partner->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs text-slate-500">{{ $partner->sort_order }}</td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.partners.edit', $partner) }}" class="text-sky-700 hover:text-sky-900 font-semibold">Edit</a>
                                <form method="POST" action="{{ route('admin.partners.destroy', $partner) }}" class="inline" onsubmit="return confirm('Hapus mitra industri ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-800 font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-slate-500">Belum ada data mitra industri.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
