@extends('layouts.admin')

@section('title', 'Kelola Prestasi')
@section('page_title', 'Prestasi Siswa')

@section('content')
    <div class="flex justify-end">
        <a href="{{ route('admin.achievements.create') }}" class="rounded-xl bg-gradient-to-r from-cyan-500 to-indigo-500 px-4 py-2 text-sm font-bold text-slate-950 hover:brightness-110 transition">
            + Tambah Prestasi
        </a>
    </div>

    <div class="glass-v22-panel overflow-hidden rounded-3xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-white/10 bg-white/5 text-xs uppercase tracking-wider text-slate-300">
                    <tr>
                        <th class="px-5 py-3.5">Judul</th>
                        <th class="px-5 py-3.5">Peringkat</th>
                        <th class="px-5 py-3.5">Tingkat</th>
                        <th class="px-5 py-3.5">Tahun</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse ($achievements as $achievement)
                        <tr>
                            <td class="px-5 py-3.5 font-semibold text-white">{{ $achievement->title }}</td>
                            <td class="px-5 py-3.5 text-cyan-300">{{ $achievement->rank }}</td>
                            <td class="px-5 py-3.5 text-slate-300">{{ $achievement->level }}</td>
                            <td class="px-5 py-3.5 font-mono text-slate-300">{{ $achievement->year }}</td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <a href="{{ route('admin.achievements.edit', $achievement) }}" class="text-cyan-300 hover:text-cyan-200 font-semibold">Edit</a>
                                <form method="POST" action="{{ route('admin.achievements.destroy', $achievement) }}" class="inline" onsubmit="return confirm('Hapus prestasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-300 hover:text-rose-200 font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-slate-400">Belum ada data prestasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
