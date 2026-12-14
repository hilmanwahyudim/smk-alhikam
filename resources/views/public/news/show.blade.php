@extends('layouts.app')

@section('title', $post->title . ' — ' . $schoolSetting->name)
@section('meta_description', $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 150))
@section('og_type', 'article')
@if ($post->thumbnail_path)
    @section('og_image', url($post->thumbnail_path))
@endif

@section('content')
    <article class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
        <a href="{{ route('news.index') }}" class="inline-flex items-center text-sm font-semibold text-emerald-700 hover:text-emerald-900">
            &larr; Kembali ke Berita &amp; Pengumuman
        </a>

        <header class="mt-6">
            <div class="flex flex-wrap items-center gap-3 text-xs">
                <span class="rounded-full px-3 py-1 font-semibold {{ $post->type === 'announcement' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                    {{ $post->type === 'announcement' ? 'Pengumuman' : 'Berita' }}
                </span>
                @if ($post->published_at)
                    <span class="font-mono text-slate-500">
                        Diterbitkan {{ $post->published_at->translatedFormat('d F Y') }}
                    </span>
                @endif
            </div>

            <h1 class="mt-4 text-3xl font-extrabold leading-tight text-slate-900 sm:text-4xl">
                {{ $post->title }}
            </h1>

            @if ($post->excerpt)
                <p class="mt-4 text-lg text-slate-600">{{ $post->excerpt }}</p>
            @endif
        </header>

        @if ($post->thumbnail_path)
            <div class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white">
                <img src="{{ $post->thumbnail_path }}" alt="{{ $post->title }}" class="max-h-[460px] w-full object-cover">
            </div>
        @endif

        <div class="school-card mt-8 rounded-2xl p-6 sm:p-8 text-base leading-relaxed text-slate-700 space-y-4">
            {!! nl2br(e($post->content)) !!}
        </div>

        <!-- Bagikan Artikel -->
        <div class="school-card mt-6 flex flex-col gap-4 rounded-2xl p-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <p class="font-mono text-[11px] font-bold uppercase tracking-widest text-emerald-700">Bagikan Artikel</p>
                <p class="mt-0.5 text-sm text-slate-600">Sebarkan informasi resmi ini melalui WhatsApp atau salin tautannya.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a
                    href="https://wa.me/?text={{ rawurlencode($post->title . ' — ' . url()->current()) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-emerald-900/15 transition hover:bg-emerald-700"
                >
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.46 0 .09 5.37.09 11.97c0 2.11.55 4.17 1.6 5.98L0 24l6.23-1.63a11.94 11.94 0 005.83 1.49h.01c6.6 0 11.97-5.37 11.97-11.97 0-3.2-1.25-6.2-3.52-8.41zm-8.46 18.36h-.01a9.92 9.92 0 01-5.06-1.39l-.36-.22-3.7.97.99-3.61-.24-.37a9.91 9.91 0 01-1.52-5.25c0-5.48 4.46-9.94 9.95-9.94 2.66 0 5.15 1.04 7.03 2.92a9.88 9.88 0 012.91 7.03c0 5.49-4.46 9.95-9.95 9.95zm5.45-7.44c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.08-.8.37-.27.3-1.05 1.02-1.05 2.49 0 1.47 1.07 2.89 1.22 3.09.15.2 2.11 3.22 5.11 4.52.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.57-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35z" />
                    </svg>
                    <span>Bagikan ke WhatsApp</span>
                </a>
                <button
                    type="button"
                    data-copy-url="{{ url()->current() }}"
                    x-data="{
                        copied: false,
                        timer: null,
                        async copy() {
                            const url = this.$el.dataset.copyUrl;
                            try {
                                if (navigator.clipboard?.writeText) {
                                    await navigator.clipboard.writeText(url);
                                } else {
                                    const input = document.createElement('input');
                                    input.value = url;
                                    document.body.appendChild(input);
                                    input.select();
                                    document.execCommand('copy');
                                    document.body.removeChild(input);
                                }
                                this.copied = true;
                                clearTimeout(this.timer);
                                this.timer = setTimeout(() => { this.copied = false; }, 2500);
                            } catch (e) {}
                        }
                    }"
                    @click="copy()"
                    :class="copied ? 'border-emerald-300 bg-emerald-50 text-emerald-800' : 'border-slate-300 bg-white text-slate-700 hover:border-emerald-500 hover:text-emerald-800'"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-semibold transition"
                >
                    <svg x-show="!copied" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                    <svg x-show="copied" x-cloak class="h-4 w-4 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span x-show="!copied">Salin Link</span>
                    <span x-show="copied" x-cloak>Link Tersalin!</span>
                </button>
            </div>
        </div>
    </article>

    @if ($relatedPosts->isNotEmpty())
        <section class="border-t border-emerald-900/10 bg-white py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 class="text-xl font-extrabold text-slate-900">Kabar Lainnya</h2>
                <div class="mt-6 grid gap-6 md:grid-cols-3">
                    @foreach ($relatedPosts as $related)
                        <a href="{{ route('news.show', $related->slug) }}" class="school-card school-card-hover rounded-2xl p-5 block">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">
                                {{ $related->type === 'announcement' ? 'Pengumuman' : 'Berita' }}
                            </span>
                            <h3 class="mt-2 font-bold text-slate-900">{{ $related->title }}</h3>
                            @if ($related->published_at)
                                <p class="mt-2 font-mono text-xs text-slate-500">{{ $related->published_at->translatedFormat('d M Y') }}</p>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
