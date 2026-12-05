@extends('layouts.admin')

@section('title', 'Kelola Berita & Pengumuman')
@section('page_title', 'Berita & Pengumuman')

@section('content')
    <div class="flex justify-end">
        <a href="{{ route('admin.news.create') }}" class="rounded-xl bg-gradient-to-r from-cyan-500 to-indigo-500 px-4 py-2 text-sm font-bold text-slate-950 hover:brightness-110 transition">
            + Tambah Artikel
        </a>
    </div>

    <div class="glass-v22-panel overflow-hidden rounded-3xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-white/10 bg-white/5 text-xs uppercase tracking-wider text-slate-300">
                    <tr>
                        <th class="px-5 py-3.5">Judul</th>
                        <th class="px-5 py-3.5">Tipe</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Terbit</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse ($posts as $post)
                        <tr>
                            <td class="px-5 py-3.5 font-semibold text-white">{{ $post->title }}</td>
                            <td class="px-5 py-3.5 text-cyan-300">{{ $post->type === 'announcement' ? 'Pengumuman' : 'Berita' }}</td>
                            <td class="px-5 py-3.5">
                                <span class="rounded-full px-2.5 py-0.5 text-xs {{ $post->status === 'published' ? 'bg-emerald-500/20 text-emerald-300' : 'bg-amber-500/20 text-amber-300' }}">
                                    {{ $post->status }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs text-slate-400">{{ optional($post->published_at)->translatedFormat('d M Y') ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <a href="{{ route('admin.news.edit', $post) }}" class="text-cyan-300 hover:text-cyan-200 font-semibold">Edit</a>
                                <form method="POST" action="{{ route('admin.news.destroy', $post) }}" class="inline" onsubmit="return confirm('Hapus artikel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-300 hover:text-rose-200 font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-slate-400">Belum ada berita atau pengumuman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
