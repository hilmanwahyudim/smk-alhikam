@extends('layouts.admin')

@section('title', 'Kelola Prestasi')
@section('page_title', 'Prestasi Siswa')

@section('content')
    <div class="flex justify-end">
        <a href="{{ route('admin.achievements.create') }}" class="rounded-xl bg-gradient-to-r from-sky-600 to-teal-600 px-4 py-2 text-sm font-bold text-white shadow-md shadow-sky-600/20 hover:brightness-105 transition">
            + Tambah Prestasi
        </a>
    </div>

    <div class="glass-v22-panel overflow-hidden rounded-3xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200/70 bg-white/60 text-xs uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-5 py-3.5">Judul</th>
                        <th class="px-5 py-3.5">Peringkat</th>
                        <th class="px-5 py-3.5">Tingkat</th>
                        <th class="px-5 py-3.5">Tahun</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/60">
                    @forelse ($achievements as $achievement)
                        <tr class="hover:bg-sky-50/40 transition">
                            <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $achievement->title }}</td>
                            <td class="px-5 py-3.5 font-medium text-sky-700">{{ $achievement->rank }}</td>
                            <td class="px-5 py-3.5 text-slate-700">{{ $achievement->level }}</td>
                            <td class="px-5 py-3.5 font-mono text-slate-600">{{ $achievement->year }}</td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <a href="{{ route('admin.achievements.edit', $achievement) }}" class="text-sky-700 hover:text-sky-900 font-semibold">Edit</a>
                                <form method="POST" action="{{ route('admin.achievements.destroy', $achievement) }}" class="inline" onsubmit="return confirm('Hapus prestasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-800 font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada data prestasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
