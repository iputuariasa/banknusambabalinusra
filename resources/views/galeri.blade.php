<x-layouts.public title="Galeri">
    <x-public.page-hero title="Galeri"
        desc="Dokumentasi kegiatan dan momen kebersamaan PT BPR Bank Nusamba Balinusra."
        :crumbs="[['label' => 'Galeri']]" />

    <section class="py-12 lg:py-16"
        x-data="{
            tahun: 'semua', album: null, idx: 0, tx: 0,
            buka(a, i = 0) { this.album = a; this.idx = i },
            tutup() { this.album = null },
            next() { this.idx = (this.idx + 1) % this.album.fotos.length },
            prev() { this.idx = (this.idx - 1 + this.album.fotos.length) % this.album.fotos.length },
            geser(dx) { if (!this.album || this.album.fotos.length < 2 || Math.abs(dx) < 50) return; dx < 0 ? this.next() : this.prev() },
        }"
        x-effect="document.body.classList.toggle('overflow-hidden', !!album)"
        @keydown.escape.window="tutup()"
        @keydown.arrow-right.window="album && next()"
        @keydown.arrow-left.window="album && prev()">

        <div class="mx-auto max-w-6xl px-4 sm:px-8 lg:px-10">

            @if ($galeris->isEmpty())
                <div class="rounded-2xl border-2 border-dashed border-slate-300 p-14 text-center text-slate-500">
                    Dokumentasi kegiatan segera hadir.
                </div>
            @else
                @if ($tahuns->count() > 1)
                    <div class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-2 sm:mx-0 sm:px-0">
                        <button type="button" @click="tahun = 'semua'"
                                :class="tahun === 'semua' ? 'bg-brand-900 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:text-brand-700 hover:ring-brand-600'"
                                class="shrink-0 rounded-full px-5 py-2.5 text-sm font-bold transition">
                            Semua ({{ $galeris->count() }})
                        </button>
                        @foreach ($tahuns as $t)
                            <button type="button" @click="tahun = {{ $t }}"
                                    :class="tahun === {{ $t }} ? 'bg-brand-900 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:text-brand-700 hover:ring-brand-600'"
                                    class="shrink-0 rounded-full px-5 py-2.5 text-sm font-bold transition">
                                {{ $t }}
                            </button>
                        @endforeach
                    </div>
                @endif

                <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($galeris as $g)
                        @php
                            $cover = $g->fotos->first()?->url;
                            $jumlah = $g->fotos->count();
                            $payload = [
                                'judul' => $g->judul,
                                'tanggal' => $g->tanggal->translatedFormat('d F Y'),
                                'lokasi' => $g->lokasi,
                                'fotos' => $g->fotos->map(fn ($f) => $f->url)->values(),
                            ];
                        @endphp

                        <article x-show="tahun === 'semua' || tahun === {{ $g->tanggal->year }}" x-transition.opacity
                                 class="group flex flex-col overflow-hidden rounded-2xl bg-white ring-1 ring-slate-200 transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                            <div class="relative aspect-[4/3] overflow-hidden bg-slate-50">
                                @if ($cover)
                                    <button type="button" class="absolute inset-0"
                                            @click="buka(@js($payload), 0)"
                                            aria-label="Lihat foto album {{ $g->judul }}">
                                        <img src="{{ $cover }}" alt="{{ $g->judul }}" loading="lazy"
                                             class="size-full object-cover transition duration-500 group-hover:scale-105">
                                        <span class="absolute inset-0 bg-gradient-to-t from-brand-900/60 via-transparent to-transparent opacity-0 transition duration-300 group-hover:opacity-100"></span>
                                        <span class="absolute bottom-3 right-3 flex size-9 items-center justify-center rounded-full bg-white text-brand-600 opacity-0 shadow ring-1 ring-slate-200 transition group-hover:opacity-100">
                                            <flux:icon.magnifying-glass-plus class="size-5" />
                                        </span>
                                    </button>

                                    <span class="pointer-events-none absolute bottom-3 left-3 flex items-center gap-1.5 rounded-full bg-brand-900/80 px-3 py-1 text-xs font-bold text-white backdrop-blur">
                                        <flux:icon.photo class="size-3.5" /> {{ $jumlah }} foto
                                    </span>
                                @else
                                    <div class="flex size-full items-center justify-center text-slate-300">
                                        <flux:icon.photo class="size-16" />
                                    </div>
                                @endif

                                <span class="absolute left-4 top-4 rounded-full bg-accent-500 px-3 py-1 text-xs font-extrabold text-white shadow">
                                    {{ $g->tanggal->year }}
                                </span>
                            </div>

                            <div class="flex flex-1 flex-col p-6">
                                <p class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-accent-600">
                                    <flux:icon.calendar-days class="size-4 shrink-0" />
                                    {{ $g->tanggal->translatedFormat('d F Y') }}
                                </p>

                                <h3 class="mt-2 text-lg font-bold leading-snug text-brand-900">{{ $g->judul }}</h3>

                                @if ($g->lokasi)
                                    <p class="mt-2 flex items-center gap-2 text-sm font-semibold text-brand-600">
                                        <flux:icon.map-pin class="size-4 shrink-0" /> {{ $g->lokasi }}
                                    </p>
                                @endif

                                @if ($g->deskripsi)
                                    <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-slate-600">{{ $g->deskripsi }}</p>
                                @endif

                                @if ($cover)
                                    <button type="button" @click="buka(@js($payload), 0)"
                                            class="mt-auto inline-flex items-center gap-2 pt-5 text-sm font-bold text-brand-600 transition hover:text-brand-700">
                                        Lihat {{ $jumlah > 1 ? $jumlah.' foto' : 'foto' }}
                                        <span class="transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                                    </button>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Lightbox / slide --}}
        <div x-show="album" x-cloak x-transition.opacity
             role="dialog" aria-modal="true" aria-label="Foto galeri"
             class="fixed inset-0 z-[100] bg-slate-900/95"
             @click.self="tutup()"
             @touchstart.passive="tx = $event.changedTouches[0].clientX"
             @touchend.passive="geser($event.changedTouches[0].clientX - tx)">

            <template x-if="album">
                <div class="flex h-full flex-col" @click.self="tutup()">

                    {{-- Judul --}}
                    <div class="flex items-start justify-between gap-4 p-4 text-white sm:px-8 sm:py-5" @click.self="tutup()">
                        <div class="min-w-0">
                            <p class="truncate text-base font-bold sm:text-lg" x-text="album.judul"></p>
                            <p class="mt-0.5 text-xs text-white/70 sm:text-sm">
                                <span x-text="album.tanggal"></span>
                                <template x-if="album.lokasi"><span x-text="' · ' + album.lokasi"></span></template>
                            </p>
                        </div>

                        <div class="flex shrink-0 items-center gap-3">
                            <span x-show="album.fotos.length > 1" class="rounded-full bg-white/10 px-3 py-1 text-xs font-bold"
                                  x-text="(idx + 1) + ' / ' + album.fotos.length"></span>
                            <button type="button" @click="tutup()"
                                    class="flex size-10 items-center justify-center rounded-full bg-white/10 transition hover:bg-white/20"
                                    aria-label="Tutup">
                                <flux:icon.x-mark class="size-6" />
                            </button>
                        </div>
                    </div>

                    {{-- Foto --}}
                    <div class="relative flex min-h-0 flex-1 items-center justify-center px-4 sm:px-20" @click.self="tutup()">
                        <button type="button" x-show="album.fotos.length > 1" @click="prev()"
                                class="absolute left-2 top-1/2 z-10 flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white transition hover:scale-110 hover:bg-white/25 sm:left-6"
                                aria-label="Foto sebelumnya">
                            <flux:icon.chevron-left class="size-6" />
                        </button>

                        <img :src="album.fotos[idx]" :alt="album.judul"
                             class="max-h-full max-w-full rounded-xl object-contain shadow-2xl">

                        <button type="button" x-show="album.fotos.length > 1" @click="next()"
                                class="absolute right-2 top-1/2 z-10 flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white transition hover:scale-110 hover:bg-white/25 sm:right-6"
                                aria-label="Foto berikutnya">
                            <flux:icon.chevron-right class="size-6" />
                        </button>
                    </div>

                    {{-- Thumbnail --}}
                    <div x-show="album.fotos.length > 1" x-ref="strip"
                         x-effect="idx; $nextTick(() => $refs.strip?.children[idx + 1]?.scrollIntoView({ inline: 'center', block: 'nearest', behavior: 'smooth' }))"
                         class="mx-auto flex max-w-full gap-2 overflow-x-auto px-4 py-4 sm:py-5">
                        <template x-for="(src, i) in album.fotos" :key="i">
                            <button type="button" @click="idx = i"
                                    :class="i === idx ? 'opacity-100 ring-2 ring-accent-500' : 'opacity-50 hover:opacity-100'"
                                    class="size-14 shrink-0 overflow-hidden rounded-lg transition sm:size-[4.5rem]"
                                    :aria-label="'Foto ' + (i + 1)">
                                <img :src="src" alt="" loading="lazy" class="size-full object-cover">
                            </button>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </section>
</x-layouts.public>