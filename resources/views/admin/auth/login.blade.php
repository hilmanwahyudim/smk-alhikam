@php
    $schoolSetting = $schoolSetting ?? \App\Models\SchoolSetting::current();
@endphp
<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin CMS — {{ $schoolSetting->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen glass-v22-bg text-slate-100 font-sans antialiased flex items-center justify-center p-4">
    <div class="glass-v22-panel w-full max-w-md rounded-3xl p-8">
        <div class="text-center">
            <span class="inline-block rounded-full border border-cyan-400/30 bg-cyan-500/10 px-3 py-1 font-mono text-[11px] uppercase tracking-widest text-cyan-300">
                Glassmorphism V22 CMS
            </span>
            <h1 class="mt-4 text-2xl font-extrabold text-white">{{ $schoolSetting->name }}</h1>
            <p class="mt-1 text-sm text-slate-400">Masuk untuk mengelola konten website sekolah.</p>
        </div>

        <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Email Admin</label>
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
                    <p class="mt-1 text-xs text-rose-300">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Kata Sandi</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    class="glass-v22-input mt-1.5 w-full rounded-xl px-4 py-2.5 text-sm"
                    placeholder="••••••••"
                >
            </div>

            <div class="flex items-center justify-between text-xs text-slate-300">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="remember" class="rounded border-slate-600 bg-slate-900 text-cyan-400">
                    <span>Ingat saya</span>
                </label>
                <a href="{{ route('home') }}" class="text-cyan-300 hover:text-cyan-200">&larr; Ke Beranda</a>
            </div>

            <button
                type="submit"
                class="w-full rounded-xl bg-gradient-to-r from-cyan-500 to-indigo-500 px-4 py-2.5 text-sm font-bold text-slate-950 shadow-lg shadow-cyan-500/20 transition hover:brightness-110"
            >
                Masuk ke CMS
            </button>
        </form>
    </div>
</body>
</html>
