@extends('layouts.admin')

@section('title', 'Kelola Profil Guru')
@section('page_title', 'Profil Guru & Tenaga Pendidik')

@section('content')
    <div class="flex justify-end">
        <a href="{{ route('admin.teachers.create') }}" class="rounded-xl bg-gradient-to-r from-cyan-500 to-indigo-500 px-4 py-2 text-sm font-bold text-slate-950 hover:brightness-110 transition">
            + Tambah Guru
        </a>
    </div>

    <div class="glass-v22-panel overflow-hidden rounded-3xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-white/10 bg-white/5 text-xs uppercase tracking-wider text-slate-300">
                    <tr>
                        <th class="px-5 py-3.5">Nama</th>
                        <th class="px-5 py-3.5">Jabatan</th>
                        <th class="px-5 py-3.5">Mata Pelajaran</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse ($teachers as $teacher)
                        <tr>
                            <td class="px-5 py-3.5 font-semibold text-white">{{ $teacher->name }}</td>
                            <td class="px-5 py-3.5 text-cyan-300">{{ $teacher->position }}</td>
                            <td class="px-5 py-3.5 text-slate-300">{{ $teacher->subject ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <a href="{{ route('admin.teachers.edit', $teacher) }}" class="text-cyan-300 hover:text-cyan-200 font-semibold">Edit</a>
                                <form method="POST" action="{{ route('admin.teachers.destroy', $teacher) }}" class="inline" onsubmit="return confirm('Hapus data guru ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-300 hover:text-rose-200 font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-slate-400">Belum ada data guru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
