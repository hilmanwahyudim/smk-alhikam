@extends('layouts.admin')

@section('title', 'Kelola Jurusan')
@section('page_title', 'Program Keahlian / Jurusan')

@section('content')
    <div class="flex justify-end">
        <a href="{{ route('admin.majors.create') }}" class="rounded-xl bg-gradient-to-r from-cyan-500 to-indigo-500 px-4 py-2 text-sm font-bold text-slate-950 hover:brightness-110 transition">
            + Tambah Jurusan
        </a>
    </div>

    <div class="glass-v22-panel overflow-hidden rounded-3xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-white/10 bg-white/5 text-xs uppercase tracking-wider text-slate-300">
                    <tr>
                        <th class="px-5 py-3.5">Kode</th>
                        <th class="px-5 py-3.5">Nama Jurusan</th>
                        <th class="px-5 py-3.5">Unggulan</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse ($majors as $major)
                        <tr>
                            <td class="px-5 py-3.5 font-mono text-cyan-300">{{ $major->code }}</td>
                            <td class="px-5 py-3.5 font-semibold text-white">{{ $major->name }}</td>
                            <td class="px-5 py-3.5">
                                <span class="rounded-full px-2.5 py-0.5 text-xs {{ $major->is_featured ? 'bg-emerald-500/20 text-emerald-300' : 'bg-slate-700/60 text-slate-300' }}">
                                    {{ $major->is_featured ? 'Ya' : 'Tidak' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <a href="{{ route('admin.majors.edit', $major) }}" class="text-cyan-300 hover:text-cyan-200 font-semibold">Edit</a>
                                <form method="POST" action="{{ route('admin.majors.destroy', $major) }}" class="inline" onsubmit="return confirm('Hapus jurusan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-300 hover:text-rose-200 font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-slate-400">Belum ada data jurusan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
