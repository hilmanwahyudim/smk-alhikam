@extends('layouts.admin')

@section('title', 'Edit Foto Kegiatan')
@section('page_title', 'Edit Foto Kegiatan')

@section('content')
    <form method="POST" action="{{ route('admin.activities.update', $activity) }}" enctype="multipart/form-data" class="glass-v22-panel rounded-3xl p-6 space-y-6">
        @csrf
        @method('PUT')
        @include('admin.activities._form')
        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.activities.index') }}" class="rounded-xl border border-white/15 px-4 py-2.5 text-sm text-slate-300 hover:text-white">Batal</a>
            <button type="submit" class="rounded-xl bg-gradient-to-r from-cyan-500 to-indigo-500 px-6 py-2.5 text-sm font-bold text-slate-950">Perbarui</button>
        </div>
    </form>
@endsection
