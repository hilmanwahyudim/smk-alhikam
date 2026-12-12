@extends('layouts.admin')

@section('title', 'Pendaftar SPMB')
@section('page_title', 'Pendaftar SPMB Online')

@section('content')
    @php
        $badgeClasses = [
            'pending' => 'bg-amber-100 text-amber-800 border border-amber-200',
            'verified' => 'bg-sky-100 text-sky-800 border border-sky-200',
            'accepted' => 'bg-emerald-100 text-emerald-800 border border-emerald-200',
            'rejected' => 'bg-rose-100 text-rose-800 border border-rose-200',
        ];
    @endphp

    <div class="space-y-5">
        <!-- Hero Strip (White Glassmorphism Theme) -->
        <div class="v22-dark-card rounded-3xl p-6 text-slate-900">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="font-mono text-[11px] font-bold uppercase tracking-widest text-sky-700">SPMB 2027-2028</p>
                    <h2 class="mt-1 text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">
                        Manajemen Pendaftar Online
                    </h2>
                    <p class="mt-1 text-xs text-slate-600">
                        Verifikasi berkas calon murid baru, perbarui status kelulusan, atau unduh data pendaftar dalam format CSV siap buka di Excel.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <a
                        href="{{ route('spmb.create') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/90 bg-white/80 px-4 py-2 text-xs font-bold text-slate-800 shadow-2xs transition hover:border-sky-300 hover:bg-white hover:text-sky-800"
                    >
                        Lihat Formulir Publik &nearr;
                    </a>
                    <a
                        href="{{ route('admin.spmb.export', array_filter(['status' => $selectedStatus, 'search' => $search])) }}"
                        class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-sky-600 to-teal-600 px-4 py-2 text-xs font-extrabold text-white shadow-md shadow-sky-600/20 transition hover:brightness-105"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        <span>Export CSV (Excel)</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Ringkasan Status -->
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-5">
            <a
                href="{{ route('admin.spmb.index') }}"
                class="v22-bento-card rounded-2xl p-4 transition hover:-translate-y-0.5 {{ $selectedStatus === '' ? 'ring-2 ring-sky-500/70' : '' }}"
            >
                <p class="text-[11px] font-semibold text-slate-600">Total Pendaftar</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $counts['total'] }}</p>
            </a>
            <a
                href="{{ route('admin.spmb.index', ['status' => 'pending']) }}"
                class="v22-bento-card rounded-2xl p-4 transition hover:-translate-y-0.5 {{ $selectedStatus === 'pending' ? 'ring-2 ring-amber-400' : '' }}"
            >
                <p class="text-[11px] font-semibold text-amber-700">Menunggu</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $counts['pending'] }}</p>
            </a>
            <a
                href="{{ route('admin.spmb.index', ['status' => 'verified']) }}"
                class="v22-bento-card rounded-2xl p-4 transition hover:-translate-y-0.5 {{ $selectedStatus === 'verified' ? 'ring-2 ring-sky-400' : '' }}"
            >
                <p class="text-[11px] font-semibold text-sky-700">Terverifikasi</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $counts['verified'] }}</p>
            </a>
            <a
                href="{{ route('admin.spmb.index', ['status' => 'accepted']) }}"
                class="v22-bento-card rounded-2xl p-4 transition hover:-translate-y-0.5 {{ $selectedStatus === 'accepted' ? 'ring-2 ring-emerald-400' : '' }}"
            >
                <p class="text-[11px] font-semibold text-emerald-700">Diterima</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $counts['accepted'] }}</p>
            </a>
            <a
                href="{{ route('admin.spmb.index', ['status' => 'rejected']) }}"
                class="v22-bento-card rounded-2xl p-4 transition hover:-translate-y-0.5 {{ $selectedStatus === 'rejected' ? 'ring-2 ring-rose-400' : '' }}"
            >
                <p class="text-[11px] font-semibold text-rose-700">Ditolak</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $counts['rejected'] }}</p>
            </a>
        </div>

        <!-- Filter & Pencarian -->
        <div class="v22-bento-card rounded-3xl p-4 sm:p-5">
            <form method="GET" action="{{ route('admin.spmb.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-12 items-end">
                <div class="sm:col-span-6">
                    <label for="search" class="block text-xs font-bold text-slate-700">Cari Pendaftar</label>
                    <input
                        id="search"
                        name="search"
                        type="text"
                        value="{{ $search }}"
                        placeholder="Kode pendaftaran, nama, NISN, asal sekolah, atau no. HP..."
                        class="glass-v22-input mt-1 w-full rounded-xl px-3.5 py-2 text-xs"
                    >
                </div>

                <div class="sm:col-span-3">
                    <label for="status" class="block text-xs font-bold text-slate-700">Filter Status</label>
                    <select
                        id="status"
                        name="status"
                        class="glass-v22-input mt-1 w-full rounded-xl px-3.5 py-2 text-xs"
                    >
                        <option value="">Semua Status</option>
                        @foreach ($statusLabels as $key => $label)
                            <option value="{{ $key }}" @selected($selectedStatus === $key)>
                                {{ $label }} ({{ $key }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-3 flex items-center gap-2">
                    <button
                        type="submit"
                        class="flex-1 rounded-xl bg-slate-900 px-4 py-2 text-xs font-bold text-white shadow-2xs transition hover:bg-slate-800"
                    >
                        Terapkan
                    </button>
                    @if ($search !== '' || $selectedStatus !== '')
                        <a
                            href="{{ route('admin.spmb.index') }}"
                            class="rounded-xl border border-slate-200/90 bg-white/80 px-3.5 py-2 text-xs font-bold text-slate-700 transition hover:bg-white"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Pendaftar -->
        <div class="v22-bento-card overflow-hidden rounded-3xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-slate-200/70 bg-white/60 text-[11px] uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-4 py-3.5">Kode &amp; Tanggal</th>
                            <th class="px-4 py-3.5">Calon Murid</th>
                            <th class="px-4 py-3.5">Jurusan &amp; Gelombang</th>
                            <th class="px-4 py-3.5">Kontak &amp; Wali</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-4 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/60">
                        @forelse ($registrations as $registration)
                            <tr class="hover:bg-sky-50/50 transition">
                                <td class="px-4 py-3.5 align-top whitespace-nowrap">
                                    <span class="inline-block rounded-lg border border-sky-200/70 bg-sky-500/12 px-2.5 py-1 font-mono font-bold text-sky-900">
                                        {{ $registration->registration_code }}
                                    </span>
                                    <p class="mt-1 font-mono text-[11px] text-slate-500">
                                        {{ optional($registration->created_at)->format('d M Y, H:i') }}
                                    </p>
                                </td>

                                <td class="px-4 py-3.5 align-top">
                                    <p class="font-bold text-slate-900">{{ $registration->full_name }}</p>
                                    <p class="mt-0.5 text-slate-600">{{ $registration->origin_school }}</p>
                                    @if ($registration->nisn)
                                        <p class="mt-0.5 font-mono text-[11px] text-slate-500">NISN: {{ $registration->nisn }}</p>
                                    @endif
                                    <p class="mt-1 max-w-xs text-[11px] text-slate-500">{{ $registration->address }}</p>
                                    @if ($registration->notes)
                                        <p class="mt-1 max-w-xs rounded-lg bg-amber-50 px-2 py-1 text-[11px] text-amber-900">
                                            Catatan: {{ $registration->notes }}
                                        </p>
                                    @endif
                                </td>

                                <td class="px-4 py-3.5 align-top whitespace-nowrap">
                                    <p class="font-bold text-slate-900">
                                        {{ $registration->major ? $registration->major->code . ' — ' . $registration->major->name : 'Belum dipilih' }}
                                    </p>
                                    <span class="mt-1 inline-block rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700">
                                        {{ $registration->wave }}
                                    </span>
                                </td>

                                <td class="px-4 py-3.5 align-top whitespace-nowrap">
                                    <p class="font-mono font-semibold text-slate-800">{{ $registration->phone }}</p>
                                    <p class="mt-1 text-slate-600">Wali: <span class="font-semibold text-slate-800">{{ $registration->parent_name }}</span></p>
                                    <p class="font-mono text-[11px] text-slate-500">{{ $registration->parent_phone }}</p>
                                </td>

                                <td class="px-4 py-3.5 align-top whitespace-nowrap">
                                    <span class="inline-block rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $badgeClasses[$registration->status] ?? 'bg-slate-100 text-slate-700' }}">
                                        {{ $registration->statusLabel() }}
                                    </span>

                                    <form method="POST" action="{{ route('admin.spmb.update', $registration) }}" class="mt-2 flex items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <select
                                            name="status"
                                            aria-label="Ubah status {{ $registration->full_name }}"
                                            class="glass-v22-input rounded-lg px-2 py-1 text-[11px]"
                                        >
                                            @foreach ($statusLabels as $key => $label)
                                                <option value="{{ $key }}" @selected($registration->status === $key)>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button
                                            type="submit"
                                            class="rounded-lg border border-sky-200/80 bg-sky-500/15 px-2.5 py-1 text-[11px] font-bold text-sky-900 transition hover:bg-sky-500/25"
                                        >
                                            Simpan
                                        </button>
                                    </form>
                                </td>

                                <td class="px-4 py-3.5 align-top text-right whitespace-nowrap">
                                    <form
                                        method="POST"
                                        action="{{ route('admin.spmb.destroy', $registration) }}"
                                        class="inline"
                                        onsubmit="return confirm('Hapus data pendaftar {{ $registration->registration_code }}?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-[11px] font-bold text-rose-700 transition hover:bg-rose-100"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-500">
                                    Belum ada data pendaftar SPMB{{ $search !== '' || $selectedStatus !== '' ? ' yang sesuai filter.' : '.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($registrations->hasPages())
                <div class="border-t border-slate-200/70 bg-white/50 px-5 py-3.5">
                    {{ $registrations->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
