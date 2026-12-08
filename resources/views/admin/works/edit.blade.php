@extends('layouts.admin')

@section('title', 'Edit Karya Siswa')
@section('page_title', 'Edit Karya Siswa')

@section('content')
    <form method="POST" action="{{ route('admin.works.update', $work) }}" enctype="multipart/form-data" class="glass-v22-panel rounded-3xl p-6 space-y-6">
        @csrf
        @method('PUT')
        @include('admin.works._form')
        <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
            <a href="{{ route('admin.works.index') }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">Batal</a>
            <button type="submit" class="rounded-xl bg-[#6abcd2] px-6 py-2.5 text-sm font-bold text-[#0a2229] hover:bg-[#56abc4] transition">Perbarui</button>
        </div>
    </form>
@endsection
