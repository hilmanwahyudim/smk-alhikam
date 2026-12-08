@extends('layouts.app')

@section('title', 'Etalase Karya Siswa — ' . $schoolSetting->name)
@section('meta_description', 'Portofolio dan etalase karya nyata siswa PPLG, MPLB, dan Agribisnis Ternak ' . $schoolSetting->name)

@section('content')
    <section class="relative overflow-hidden border-b border-emerald-900/10 bg-gradient-to-b from-white via-emerald-50/35 to-[#f7faf8] py-14">
        <div class="pointer-events-none absolute inset-0 bg-cyber-grid opacity-65"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-emerald-800">
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                        Etalase Karya &amp; Portofolio
                    </span>
                    <h1 class="mt-3 text-3xl font-extrabold text-slate-900 sm:text-4xl">Etalase Karya Siswa</h1>
                    <p class="mt-3 max-w-2xl text-slate-600">
                        Karya nyata dan proyek unggulan santri {{ $schoolSetting->name }} dari konsentrasi keahlian PPLG, MPLB, dan Agribisnis Ternak &mdash; wujud nyata semangat <em>Panji Tekno Karya</em>.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a
                        href="{{ route('works.index') }}"
                        class="rounded-full px-4 py-2 text-xs font-semibold transition {{ $activeMajor === '' ? 'bg-emerald-700 text-white shadow-sm' : 'border border-slate-300 bg-white text-slate-700 hover:border-emerald-500 hover:text-emerald-900' }}"
                    >
                        Semua Jurusan
                    </a>
                    @foreach ($majors as $major)
                        <a
                            href="{{ route('works.index', ['major' => $major->slug]) }}"
                            class="rounded-full px-4 py-2 text-xs font-semibold transition {{ $activeMajor === $major->slug ? 'bg-emerald-700 text-white shadow-sm' : 'border border-slate-300 bg-white text-slate-700 hover:border-emerald-500 hover:text-emerald-900' }}"
                        >
                            {{ $major->code }} &mdash; {{ $major->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section
        x-data="{
            modalOpen: false,
            activeWork: { title: '', major: '', student: '', classYear: '', summary: '', description: '', image: '', url: '', featured: false },
            openDetail(work) {
                this.activeWork = work;
                this.modalOpen = true;
            }
        }"
        @keydown.escape.window="modalOpen = false"
        class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8"
    >
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($works as $work)
                <article class="school-card school-card-hover overflow-hidden rounded-2xl flex flex-col {{ $work->is_featured ? 'ring-1 ring-emerald-300' : '' }}">
                    <div class="relative h-48 overflow-hidden border-b border-emerald-100 bg-gradient-to-br from-emerald-50 via-white to-amber-50">
                        @if ($work->image_path)
                            <img
                                src="{{ $work->image_path }}"
                                alt="{{ $work->title }}"
                                class="h-full w-full object-cover transition duration-300 hover:scale-105"
                            >
                        @else
                            <div class="flex h-full w-full items-center justify-center">
                                <span class="font-mono text-sm font-extrabold uppercase tracking-widest text-emerald-700">
                                    {{ $work->major?->code ?? 'KARYA' }}
                                </span>
                            </div>
                        @endif

                        <div class="absolute left-3 top-3 flex flex-wrap items-center gap-1.5">
                            @if ($work->major)
                                <span class="rounded-full bg-white/95 px-2.5 py-0.5 font-mono text-[11px] font-bold text-emerald-900 shadow-xs">
                                    {{ $work->major->code }}
                                </span>
                            @endif
                            @if ($work->is_featured)
                                <span class="rounded-full bg-amber-400/95 px-2.5 py-0.5 text-[11px] font-bold text-emerald-950 shadow-xs">
                                    Unggulan
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-1 flex-col justify-between p-5">
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                <span class="font-semibold text-emerald-700">
                                    {{ $work->major?->name ?? 'Karya Lintas Jurusan' }}
                                </span>
                                <span class="font-mono text-slate-500">{{ $work->class_year }}</span>
                            </div>

                            <h2 class="mt-2.5 text-lg font-extrabold leading-snug text-slate-900">
                                {{ $work->title }}
                            </h2>

                            <p class="mt-1 text-xs font-semibold text-amber-700">
                                Oleh: {{ $work->student_name }}
                            </p>

                            <p class="mt-3 text-sm leading-relaxed text-slate-600">
                                {{ $work->summary }}
                            </p>
                        </div>

                        <div class="mt-5 flex flex-wrap items-center justify-between gap-2 border-t border-emerald-100 pt-4">
                            <button
                                type="button"
                                @click="openDetail({
                                    title: @js($work->title),
                                    major: @js($work->major ? ($work->major->code . ' — ' . $work->major->name) : 'Karya Siswa'),
                                    student: @js($work->student_name),
                                    classYear: @js($work->class_year),
                                    summary: @js($work->summary),
                                    description: @js($work->description ?? ''),
                                    image: @js($work->image_path ?? ''),
                                    url: @js($work->project_url ?? ''),
                                    featured: @js((bool) $work->is_featured)
                                })"
                                class="inline-flex items-center gap-1 text-xs font-bold text-emerald-700 hover:text-emerald-900 transition"
                            >
                                Lihat Detail &rarr;
                            </button>

                            @if ($work->project_url)
                                <a
                                    href="{{ $work->project_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-800 hover:bg-emerald-700 hover:text-white transition"
                                >
                                    <span>Tautan Proyek</span>
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </a>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="school-card col-span-full rounded-2xl p-10 text-center">
                    <p class="text-sm font-semibold text-slate-700">Belum ada karya siswa untuk filter jurusan ini.</p>
                    <a
                        href="{{ route('works.index') }}"
                        class="mt-3 inline-flex items-center rounded-xl bg-emerald-700 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-800 transition"
                    >
                        Tampilkan Semua Karya
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Modal Detail Karya -->
        <div
            x-show="modalOpen"
            x-transition.opacity
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm"
            @click.self="modalOpen = false"
        >
            <div class="relative w-full max-w-2xl overflow-hidden rounded-2xl bg-white shadow-2xl">
                <button
                    type="button"
                    @click="modalOpen = false"
                    aria-label="Tutup detail karya"
                    class="absolute right-3 top-3 z-10 rounded-full border border-slate-200 bg-white/95 p-2 text-slate-700 hover:bg-slate-100"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <template x-if="activeWork.image">
                    <img :src="activeWork.image" :alt="activeWork.title" class="max-h-72 w-full border-b border-emerald-100 bg-emerald-950/90 object-cover">
                </template>

                <div class="p-6">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span x-text="activeWork.major" class="rounded-full bg-emerald-100 px-2.5 py-0.5 font-semibold text-emerald-800"></span>
                        <span x-text="activeWork.classYear" class="font-mono text-slate-500"></span>
                        <span x-show="activeWork.featured" class="rounded-full bg-amber-100 px-2.5 py-0.5 font-semibold text-amber-800">Unggulan</span>
                    </div>

                    <h3 x-text="activeWork.title" class="mt-3 text-xl font-extrabold text-slate-900"></h3>
                    <p class="mt-1 text-xs font-semibold text-amber-700">
                        Oleh: <span x-text="activeWork.student"></span>
                    </p>

                    <p x-text="activeWork.summary" class="mt-3 text-sm font-medium leading-relaxed text-slate-700"></p>
                    <p x-show="activeWork.description" x-text="activeWork.description" class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-600"></p>

                    <div class="mt-6 flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-4">
                        <a
                            x-show="activeWork.url"
                            :href="activeWork.url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-gradient-to-r from-emerald-700 to-teal-700 px-4 py-2 text-xs font-bold text-white hover:brightness-110 transition"
                        >
                            <span>Kunjungi Tautan Proyek</span>
                            <span>&nearr;</span>
                        </a>
                        <button
                            type="button"
                            @click="modalOpen = false"
                            class="rounded-xl border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
