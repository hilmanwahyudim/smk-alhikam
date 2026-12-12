@extends('layouts.admin')

@section('title', 'Kelola Berita & Pengumuman')
@section('page_title', 'Berita & Pengumuman')

@section('content')
    <div class="flex justify-end">
        <a href="{{ route('admin.news.create') }}" class="rounded-xl bg-gradient-to-r from-sky-600 to-teal-600 px-4 py-2 text-sm font-bold text-white shadow-md shadow-sky-600/20 hover:brightness-105 transition">
            + Tambah Artikel
        </a>
    </div>

    <div class="glass-v22-panel overflow-hidden rounded-3xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200/70 bg-white/60 text-xs uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-5 py-3.5">Judul</th>
                        <th class="px-5 py-3.5">Tipe</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Terbit</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/60">
                    @forelse ($posts as $post)
                        <tr class="hover:bg-sky-50/40 transition">
                            <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $post->title }}</td>
                            <td class="px-5 py-3.5 font-medium text-sky-700">{{ $post->type === 'announcement' ? 'Pengumuman' : 'Berita' }}</td>
                            <td class="px-5 py-3.5">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $post->status === 'published' ? 'border border-emerald-200/80 bg-emerald-100/80 text-emerald-800' : 'border border-amber-200/80 bg-amber-100/80 text-amber-800' }}">
                                    {{ $post->status }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs text-slate-500">{{ optional($post->published_at)->translatedFormat('d M Y') ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <a href="{{ route('admin.news.edit', $post) }}" class="text-sky-700 hover:text-sky-900 font-semibold">Edit</a>
                                <form method="POST" action="{{ route('admin.news.destroy', $post) }}" class="inline" onsubmit="return confirm('Hapus artikel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-800 font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada berita atau pengumuman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
