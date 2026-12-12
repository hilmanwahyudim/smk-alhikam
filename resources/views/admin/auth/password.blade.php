@extends('layouts.admin')

@section('title', 'Ubah Kata Sandi')
@section('page_title', 'Keamanan Akun Admin')

@section('content')
    <div class="max-w-xl">
        <form method="POST" action="{{ route('admin.password.update') }}" class="glass-v22-panel rounded-3xl p-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <h2 class="text-base font-extrabold text-slate-900">Ubah Kata Sandi Login</h2>
                <p class="mt-1 text-xs text-slate-600">
                    Segera ganti kata sandi bawaan setelah deploy agar panel CMS tetap aman.
                </p>
            </div>

            <div>
                <label for="current_password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Kata Sandi Saat Ini</label>
                <input id="current_password" type="password" name="current_password" required autocomplete="current-password" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Kata Sandi Baru (Min. 8 Karakter)</label>
                <input id="password" type="password" name="password" required autocomplete="new-password" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Konfirmasi Kata Sandi Baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="rounded-xl bg-gradient-to-r from-sky-600 to-teal-600 px-6 py-2.5 text-sm font-bold text-white shadow-md shadow-sky-600/20 hover:brightness-105 transition">
                    Simpan Kata Sandi
                </button>
            </div>
        </form>
    </div>
@endsection
