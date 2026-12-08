@extends('layouts.admin')

@section('title', 'Ubah Kata Sandi')
@section('page_title', 'Keamanan Akun Admin')

@section('content')
    <div class="max-w-xl">
        <form method="POST" action="{{ route('admin.password.update') }}" class="glass-v22-panel rounded-3xl p-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <h2 class="text-base font-bold text-white">Ubah Kata Sandi Login</h2>
                <p class="mt-1 text-xs text-slate-400">
                    Segera ganti kata sandi bawaan setelah deploy agar panel CMS tetap aman.
                </p>
            </div>

            <div>
                <label for="current_password" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Kata Sandi Saat Ini</label>
                <input id="current_password" type="password" name="current_password" required autocomplete="current-password" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Kata Sandi Baru (Min. 8 Karakter)</label>
                <input id="password" type="password" name="password" required autocomplete="new-password" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Konfirmasi Kata Sandi Baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm">
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="rounded-xl bg-gradient-to-r from-cyan-500 to-indigo-500 px-6 py-2.5 text-sm font-bold text-slate-950 shadow-lg shadow-cyan-500/20 hover:brightness-110 transition">
                    Simpan Kata Sandi
                </button>
            </div>
        </form>
    </div>
@endsection
