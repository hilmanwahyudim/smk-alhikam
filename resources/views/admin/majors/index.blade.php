@extends('layouts.admin')

@section('title', 'Kelola Jurusan')
@section('page_title', 'Program Keahlian / Jurusan')

@section('content')
    <div class="flex justify-end">
        <a href="{{ route('admin.majors.create') }}" class="rounded-xl bg-gradient-to-r from-sky-600 to-teal-600 px-4 py-2 text-sm font-bold text-white shadow-md shadow-sky-600/20 hover:brightness-105 transition">
            + Tambah Jurusan
        </a>
    </div>

    <div class="glass-v22-panel overflow-hidden rounded-3xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200/70 bg-white/60 text-xs uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-5 py-3.5">Kode</th>
                        <th class="px-5 py-3.5">Nama Jurusan</th>
                        <th class="px-5 py-3.5">Unggulan</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/60">
                    @forelse ($majors as $major)
                        <tr class="hover:bg-sky-50/40 transition">
                            <td class="px-5 py-3.5 font-mono font-bold text-sky-700">{{ $major->code }}</td>
                            <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $major->name }}</td>
                            <td class="px-5 py-3.5">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $major->is_featured ? 'border border-emerald-200/80 bg-emerald-100/80 text-emerald-800' : 'border border-slate-200/80 bg-slate-100/80 text-slate-600' }}">
                                    {{ $major->is_featured ? 'Ya' : 'Tidak' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <a href="{{ route('admin.majors.edit', $major) }}" class="text-sky-700 hover:text-sky-900 font-semibold">Edit</a>
                                <form method="POST" action="{{ route('admin.majors.destroy', $major) }}" class="inline" onsubmit="return confirm('Hapus jurusan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-800 font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-slate-500">Belum ada data jurusan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
