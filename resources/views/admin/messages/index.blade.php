@extends('layouts.admin')

@section('title', 'Kotak Pesan')
@section('page_title', 'Kotak Pesan & Saran')

@section('content')
    @php
        $schoolSetting = $schoolSetting ?? \App\Models\SchoolSetting::current();
    @endphp

    <div class="space-y-5">
        <!-- Hero Strip (White Glassmorphism Theme) -->
        <div class="v22-dark-card rounded-3xl p-6 text-slate-900">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="font-mono text-[11px] font-bold uppercase tracking-widest text-sky-700">Aspirasi &amp; Layanan Publik</p>
                    <h2 class="mt-1 text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">
                        Kotak Masuk Pesan &amp; Saran
                    </h2>
                    <p class="mt-1 text-xs text-slate-600">
                        Tinjau pesan, pertanyaan, dan saran dari orang tua, calon siswa, maupun masyarakat umum, lalu balas cepat via WhatsApp atau tandai sudah dibaca.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    @if ($unreadCount > 0)
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-200/90 bg-rose-50/90 px-3.5 py-2 text-xs font-extrabold text-rose-700">
                            <span class="h-2 w-2 rounded-full bg-rose-500"></span>
                            {{ $unreadCount }} Belum Dibaca
                        </span>
                    @endif
                    <a
                        href="{{ route('contact.create') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/90 bg-white/80 px-4 py-2 text-xs font-bold text-slate-800 shadow-2xs transition hover:border-sky-300 hover:bg-white hover:text-sky-800"
                    >
                        Lihat Halaman Kontak &nearr;
                    </a>
                </div>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="flex flex-wrap items-center gap-2.5">
            <a
                href="{{ route('admin.messages.index') }}"
                class="v22-bento-card inline-flex items-center gap-2 rounded-2xl px-4 py-2.5 text-xs font-bold transition hover:-translate-y-0.5 {{ $filter === '' ? 'ring-2 ring-sky-500/70 text-sky-900' : 'text-slate-700 hover:text-slate-900' }}"
            >
                <span>Semua</span>
                <span class="rounded-full bg-slate-100 px-2 py-0.5 font-mono text-[11px] font-extrabold text-slate-700">
                    {{ $totalCount }}
                </span>
            </a>

            <a
                href="{{ route('admin.messages.index', ['filter' => 'unread']) }}"
                class="v22-bento-card inline-flex items-center gap-2 rounded-2xl px-4 py-2.5 text-xs font-bold transition hover:-translate-y-0.5 {{ $filter === 'unread' ? 'ring-2 ring-amber-400 text-amber-900' : 'text-slate-700 hover:text-slate-900' }}"
            >
                <span>Belum Dibaca</span>
                <span class="rounded-full px-2 py-0.5 font-mono text-[11px] font-extrabold {{ $unreadCount > 0 ? 'bg-rose-500 text-white' : 'bg-slate-100 text-slate-600' }}">
                    {{ $unreadCount }}
                </span>
            </a>

            <a
                href="{{ route('admin.messages.index', ['filter' => 'read']) }}"
                class="v22-bento-card inline-flex items-center gap-2 rounded-2xl px-4 py-2.5 text-xs font-bold transition hover:-translate-y-0.5 {{ $filter === 'read' ? 'ring-2 ring-emerald-400 text-emerald-900' : 'text-slate-700 hover:text-slate-900' }}"
            >
                <span>Sudah Dibaca</span>
                <span class="rounded-full bg-emerald-100/90 px-2 py-0.5 font-mono text-[11px] font-extrabold text-emerald-800">
                    {{ $readCount }}
                </span>
            </a>
        </div>

        <!-- Message List Panel -->
        <div class="glass-v22-panel overflow-hidden rounded-3xl">
            <div class="divide-y divide-slate-200/70">
                @forelse ($messages as $contactMessage)
                    @php
                        $waReplyUrl = $contactMessage->whatsappReplyUrl($schoolSetting->name);
                    @endphp
                    <article class="p-5 sm:p-6 transition {{ ! $contactMessage->is_read ? 'bg-sky-50/45' : 'hover:bg-white/50' }}">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                            <div class="min-w-0 flex-1 space-y-2.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if (! $contactMessage->is_read)
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-100/90 px-2.5 py-0.5 text-[11px] font-bold text-amber-800">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            Belum Dibaca
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-100/80 px-2.5 py-0.5 text-[11px] font-bold text-emerald-800">
                                            Sudah Dibaca
                                        </span>
                                    @endif

                                    <span class="font-mono text-[11px] text-slate-500">
                                        {{ optional($contactMessage->created_at)->format('d M Y, H:i') }}
                                    </span>

                                    @if ($contactMessage->is_read && $contactMessage->read_at)
                                        <span class="text-[11px] text-slate-400">
                                            &bull; Dibaca {{ $contactMessage->read_at->format('d M Y, H:i') }}
                                        </span>
                                    @endif
                                </div>

                                <div>
                                    <h3 class="text-base font-extrabold text-slate-900">
                                        {{ $contactMessage->subject }}
                                    </h3>
                                    <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-600">
                                        <span class="font-bold text-slate-800">{{ $contactMessage->name }}</span>
                                        @if ($contactMessage->phone)
                                            <span class="font-mono text-slate-600">&bull; {{ $contactMessage->phone }}</span>
                                        @endif
                                        @if ($contactMessage->email)
                                            <span>
                                                &bull;
                                                <a href="mailto:{{ $contactMessage->email }}" class="text-sky-700 hover:underline">
                                                    {{ $contactMessage->email }}
                                                </a>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="rounded-2xl border border-slate-200/75 bg-white/75 px-4 py-3 text-sm leading-relaxed text-slate-700 whitespace-pre-line">
                                    {{ $contactMessage->message }}
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex flex-wrap items-center gap-2 lg:flex-col lg:items-stretch lg:shrink-0 lg:w-48">
                                @if ($waReplyUrl)
                                    <a
                                        href="{{ $waReplyUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-emerald-200 bg-emerald-50/90 px-3.5 py-2 text-xs font-bold text-emerald-800 transition hover:bg-emerald-100"
                                    >
                                        <span>Balas WhatsApp</span>
                                        <span aria-hidden="true">&nearr;</span>
                                    </a>
                                @endif

                                <form method="POST" action="{{ route('admin.messages.toggle-read', $contactMessage) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="w-full rounded-xl border px-3.5 py-2 text-xs font-bold transition {{ ! $contactMessage->is_read ? 'border-sky-200/90 bg-sky-500/15 text-sky-900 hover:bg-sky-500/25' : 'border-slate-200/90 bg-white/80 text-slate-700 hover:border-amber-300 hover:bg-amber-50 hover:text-amber-800' }}"
                                    >
                                        {{ ! $contactMessage->is_read ? 'Tandai Sudah Dibaca' : 'Tandai Belum Dibaca' }}
                                    </button>
                                </form>

                                <form
                                    method="POST"
                                    action="{{ route('admin.messages.destroy', $contactMessage) }}"
                                    onsubmit="return confirm('Hapus pesan dari {{ addslashes($contactMessage->name) }}?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="w-full rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2 text-xs font-bold text-rose-700 transition hover:bg-rose-100"
                                    >
                                        Hapus Pesan
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="px-6 py-12 text-center">
                        <p class="text-sm font-semibold text-slate-600">
                            @if ($filter === 'unread')
                                Tidak ada pesan yang belum dibaca.
                            @elseif ($filter === 'read')
                                Belum ada pesan yang ditandai sudah dibaca.
                            @else
                                Belum ada pesan atau saran yang masuk.
                            @endif
                        </p>
                    </div>
                @endforelse
            </div>

            @if ($messages->hasPages())
                <div class="border-t border-slate-200/70 bg-white/50 px-5 py-3.5">
                    {{ $messages->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
