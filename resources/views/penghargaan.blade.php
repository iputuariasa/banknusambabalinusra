<x-layouts.public title="Penghargaan">
    <x-public.page-hero title="Penghargaan"
        desc="Pencapaian dan apresiasi yang telah diraih perusahaan."
        :crumbs="[['label' => 'Profil'], ['label' => 'Penghargaan']]" />

    <section class="py-12 lg:py-16" x-data="{ tahun: 'semua', foto: null }" @keydown.escape.window="foto = null">
        <div class="mx-auto max-w-6xl px-4 sm:px-8 lg:px-10">

            @if ($penghargaans->isEmpty())
                <div class="rounded-2xl border-2 border-dashed border-slate-300 p-14 text-center text-slate-500">
                    Informasi penghargaan segera hadir.
                </div>
            @else
                @if ($tahuns->count() > 1)
                    <div class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-2 sm:mx-0 sm:px-0">
                        <button type="button" @click="tahun = 'semua'"
                                :class="tahun === 'semua' ? 'bg-brand-900 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:text-brand-700 hover:ring-brand-600'"
                                class="shrink-0 rounded-full px-5 py-2.5 text-sm font-bold transition">
                            Semua ({{ $penghargaans->count() }})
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
                    @foreach ($penghargaans as $p)
                        <article x-show="tahun === 'semua' || tahun === {{ $p->tahun }}" x-transition.opacity
                                 class="group flex flex-col overflow-hidden rounded-2xl bg-white ring-1 ring-slate-200 transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                            <div class="relative aspect-[4/3] bg-slate-50">
                                @if ($p->gambar_url)
                                    <button type="button" class="absolute inset-0 flex items-center justify-center p-5"
                                            @click="foto = @js(['src' => $p->gambar_url, 'judul' => $p->judul])"
                                            aria-label="Perbesar gambar {{ $p->judul }}">
                                        <img src="{{ $p->gambar_url }}" alt="{{ $p->judul }}" loading="lazy"
                                             class="max-h-full max-w-full object-contain transition duration-500 group-hover:scale-105">
                                        <span class="absolute bottom-3 right-3 flex size-9 items-center justify-center rounded-full bg-white text-brand-600 opacity-0 shadow ring-1 ring-slate-200 transition group-hover:opacity-100">
                                            <flux:icon.magnifying-glass-plus class="size-5" />
                                        </span>
                                    </button>
                                @else
                                    <div class="flex size-full items-center justify-center text-slate-300">
                                        <flux:icon.star class="size-16" />
                                    </div>
                                @endif

                                <span class="absolute left-4 top-4 rounded-full bg-accent-500 px-3 py-1 text-xs font-extrabold text-white shadow">
                                    {{ $p->tahun }}
                                </span>
                            </div>

                            <div class="flex flex-1 flex-col p-6">
                                <h3 class="text-lg font-bold leading-snug text-brand-900">{{ $p->judul }}</h3>

                                @if ($p->pemberi)
                                    <p class="mt-2 flex items-center gap-2 text-sm font-semibold text-brand-600">
                                        <flux:icon.building-library class="size-4 shrink-0" /> {{ $p->pemberi }}
                                    </p>
                                @endif

                                @if ($p->deskripsi)
                                    <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-slate-600">{{ $p->deskripsi }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Lightbox --}}
        <div x-show="foto" x-cloak x-transition.opacity
             class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/90 p-4 sm:p-10"
             @click="foto = null">
            <button type="button" @click="foto = null"
                    class="absolute right-4 top-4 flex size-11 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20"
                    aria-label="Tutup">
                <flux:icon.x-mark class="size-6" />
            </button>

            <figure class="max-h-full max-w-5xl text-center" @click.stop>
                <img :src="foto?.src" :alt="foto?.judul" class="mx-auto max-h-[80vh] max-w-full rounded-xl bg-white object-contain">
                <figcaption class="mt-4 text-sm font-semibold text-white" x-text="foto?.judul"></figcaption>
            </figure>
        </div>
    </section>
</x-layouts.public>