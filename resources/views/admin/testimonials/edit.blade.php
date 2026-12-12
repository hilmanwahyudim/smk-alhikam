@extends('layouts.admin')

@section('title', 'Edit Testimoni')
@section('page_title', 'Edit Testimoni')

@section('content')
    <form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}" enctype="multipart/form-data" class="glass-v22-panel rounded-3xl p-6 space-y-6">
        @csrf
        @method('PUT')
        @include('admin.testimonials._form')
        <div class="flex justify-end gap-3 border-t border-slate-200/70 pt-4">
            <a href="{{ route('admin.testimonials.index') }}" class="rounded-xl border border-slate-200/90 bg-white/75 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-white hover:text-slate-900 transition">Batal</a>
            <button type="submit" class="rounded-xl bg-gradient-to-r from-sky-600 to-teal-600 px-6 py-2.5 text-sm font-bold text-white shadow-md shadow-sky-600/20 hover:brightness-105 transition">Perbarui</button>
        </div>
    </form>
@endsection
