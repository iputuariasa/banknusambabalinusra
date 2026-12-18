<x-layouts.public :title="$produk->nama">
    <x-public.page-hero :title="$produk->nama"
        :crumbs="[
            ['label' => 'Produk'],
            ['label' => $kategori->nama, 'url' => $kategori->url],
            ['label' => $produk->nama],
        ]" />

    <section class="py-12 lg:py-16">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 sm:px-8 lg:grid-cols-3 lg:px-10">

            <article class="lg:col-span-2">
                @if ($produk->cover_url)
                    <img src="{{ $produk->cover_url }}" alt="{{ $produk->nama }}"
                        class="aspect-[16/8] w-full rounded-3xl object-cover ring-1 ring-slate-200">
                @endif
            </article>

            <aside class="space-y-5 lg:top-28 lg:self-start">
                {{-- <div class="rounded-2xl bg-white p-6 ring-1 ring-slate-200">
                    <div class="flex h-20 items-center">
                        @if ($produk->logo_url)
                            <img src="{{ $produk->logo_url }}" alt="{{ $produk->nama }}" class="max-h-20 w-auto max-w-[170px] object-contain">
                        @else
                            <span class="flex size-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">
                                <x-dynamic-component :component="'flux::icon.'.$kategori->ikon" class="size-8" />
                            </span>
                        @endif
                    </div>

                    <p class="mt-5 text-xs font-bold uppercase tracking-[0.2em] text-accent-600">{{ $kategori->nama }}</p>
                    <h2 class="mt-1 text-xl font-extrabold text-brand-900">{{ $produk->nama }}</h2>

                    <div class="mt-6 space-y-2">
                        @if ($kantor?->whatsapp)
                            <a href="https://wa.me/{{ preg_replace('/\D/', '', $kantor->whatsapp) }}?text={{ rawurlencode('Halo, saya ingin bertanya tentang '.$produk->nama) }}"
                               target="_blank" rel="noopener"
                               class="flex items-center justify-center gap-2 rounded-xl bg-accent-500 px-5 py-3 text-sm font-bold text-white transition hover:bg-accent-600">
                                <x-fab-whatsapp class="size-5" /> Tanya via WhatsApp
                            </a>
                        @endif
                        <a href="#kontak"
                           class="flex items-center justify-center gap-2 rounded-xl bg-brand-900 px-5 py-3 text-sm font-bold text-white transition hover:bg-brand-700">
                            <flux:icon.phone class="size-5" /> Hubungi Kami
                        </a>
                    </div>
                </div> --}}

                @if ($lainnya->isNotEmpty())
                    <div class="rounded-2xl bg-white p-6 ring-1 ring-slate-200">
                        <h3 class="text-sm font-bold uppercase tracking-[0.2em] text-slate-400">Produk {{ $kategori->nama }} lainnya</h3>
                        <ul class="mt-4 divide-y divide-slate-100">
                            @foreach ($lainnya as $p)
                                <li>
                                    <a href="{{ $p->url }}" class="group flex items-center justify-between gap-3 py-3 text-sm font-semibold text-brand-900 transition hover:text-brand-600">
                                        {{ $p->nama }}
                                        <flux:icon.arrow-right class="size-4 shrink-0 text-slate-300 transition group-hover:translate-x-1 group-hover:text-brand-600" />
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>

            <article class="lg:col-span-3">
                @if ($produk->deskripsi)
                    <div class="konten-rich break-words">
                        {!! $produk->deskripsi_html !!}
                    </div>
                @else
                    <p class="text-slate-500">Informasi produk segera hadir.</p>
                @endif
            </article>
        </div>
    </section>
</x-layouts.public>