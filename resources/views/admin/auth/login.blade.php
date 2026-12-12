@php
    $schoolSetting = $schoolSetting ?? \App\Models\SchoolSetting::current();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin CMS — {{ $schoolSetting->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen glass-v22-bg text-slate-900 font-sans antialiased flex items-center justify-center p-4">
    <div class="glass-v22-panel w-full max-w-md rounded-3xl p-8">
        <div class="text-center">
            <span class="inline-block rounded-full border border-sky-200/80 bg-sky-500/12 px-3 py-1 font-mono text-[11px] font-semibold uppercase tracking-widest text-sky-800">
                Glassmorphism V22 CMS
            </span>
            <h1 class="mt-4 text-2xl font-extrabold text-slate-900">{{ $schoolSetting->name }}</h1>
            <p class="mt-1 text-sm text-slate-600">Masuk untuk mengelola konten website sekolah.</p>
        </div>

        <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Email Admin</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm"
                    placeholder="admin@smk-alhikam.me"
                >
                @error('email')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Kata Sandi</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm"
                    placeholder="••••••••"
                >
            </div>

            <div class="flex items-center justify-between text-xs text-slate-600">
                <label class="inline-flex items-center gap-2 text-slate-700">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 bg-white text-sky-600 focus:ring-sky-500">
                    <span>Ingat saya</span>
                </label>
                <a href="{{ route('home') }}" class="font-semibold text-sky-700 hover:text-sky-900">&larr; Ke Beranda</a>
            </div>

            <button
                type="submit"
                class="w-full rounded-xl bg-gradient-to-r from-sky-600 to-teal-600 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-sky-600/20 transition hover:brightness-105"
            >
                Masuk ke CMS
            </button>
        </form>
    </div>
</body>
</html>
