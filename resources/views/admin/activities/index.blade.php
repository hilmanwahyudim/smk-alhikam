@extends('layouts.admin')

@section('title', 'Kelola Galeri Kegiatan')
@section('page_title', 'Galeri Foto Kegiatan')

@section('content')
    <div class="flex justify-end">
        <a href="{{ route('admin.activities.create') }}" class="rounded-xl bg-gradient-to-r from-sky-600 to-teal-600 px-4 py-2 text-sm font-bold text-white shadow-md shadow-sky-600/20 hover:brightness-105 transition">
            + Tambah Foto Kegiatan
        </a>
    </div>

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($activities as $activity)
            <div class="glass-v22-card overflow-hidden rounded-2xl flex flex-col">
                <img src="{{ $activity->image_path }}" alt="{{ $activity->title }}" class="h-44 w-full object-cover border-b border-slate-200/70">
                <div class="flex-1 p-4 space-y-2">
                    <span class="inline-block rounded-full border border-sky-200/80 bg-sky-500/12 px-2.5 py-0.5 text-[11px] font-semibold text-sky-800">
                        {{ $activity->category }}
                    </span>
                    <h3 class="font-bold text-slate-900">{{ $activity->title }}</h3>
                    @if ($activity->activity_date)
                        <p class="font-mono text-xs text-slate-500">{{ $activity->activity_date->translatedFormat('d M Y') }}</p>
                    @endif
                </div>
                <div class="flex items-center justify-end gap-3 border-t border-slate-200/70 bg-white/45 px-4 py-3 text-xs">
                    <a href="{{ route('admin.activities.edit', $activity) }}" class="text-sky-700 hover:text-sky-900 font-semibold">Edit</a>
                    <form method="POST" action="{{ route('admin.activities.destroy', $activity) }}" onsubmit="return confirm('Hapus foto ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-rose-600 hover:text-rose-800 font-semibold">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="glass-v22-panel col-span-full rounded-2xl p-8 text-center text-slate-500">
                Belum ada foto kegiatan.
            </div>
        @endforelse
    </div>
@endsection
