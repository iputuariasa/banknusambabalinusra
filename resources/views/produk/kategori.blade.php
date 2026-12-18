<x-layouts.public :title="$kategori->nama">
    <x-public.page-hero :title="$kategori->nama" :desc="$kategori->deskripsi"
        :crumbs="[['label' => 'Produk'], ['label' => $kategori->nama]]" />

    <section class="py-12 lg:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-8 lg:px-10">

            {{-- Tab kategori --}}
            <div class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-2 sm:mx-0 sm:px-0">
                @foreach ($kategoriProduk as $k)
                    <a href="{{ $k->url }}" @class([
                        'shrink-0 rounded-full px-5 py-2.5 text-sm font-bold transition',
                        'bg-brand-900 text-white' => $k->id === $kategori->id,
                        'bg-white text-slate-600 ring-1 ring-slate-200 hover:text-brand-700 hover:ring-brand-600' => $k->id !== $kategori->id,
                    ])>
                        {{ $k->nama }}
                    </a>
                @endforeach
            </div>

            @if ($produks->isEmpty())
                <div class="mt-8 rounded-2xl border-2 border-dashed border-slate-300 p-14 text-center text-slate-500">
                    Produk untuk kategori ini segera hadir.
                </div>
            @else
                <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($produks as $p)
                        <a href="{{ $p->url }}"
                           class="group flex flex-col rounded-2xl bg-white p-7 ring-1 ring-slate-200 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:ring-brand-600/30">
                            <div class="flex h-20 items-center">
                                @if ($p->logo_url)
                                    <img src="{{ $p->logo_url }}" alt="{{ $p->nama }}" loading="lazy"
                                         class="max-h-20 w-auto max-w-[170px] object-contain">
                                @else
                                    <span class="flex size-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">
                                        <x-dynamic-component :component="'flux::icon.'.$kategori->ikon" class="size-8" />
                                    </span>
                                @endif
                            </div>

                            <h3 class="mt-6 text-xl font-bold text-brand-900">{{ $p->nama }}</h3>

                            @if ($p->ringkasan)
                                <p class="mt-3 line-clamp-3 flex-1 text-sm leading-relaxed text-slate-600">{{ $p->ringkasan }}</p>
                            @else
                                <span class="flex-1"></span>
                            @endif

                            <span class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-brand-600">
                                Selengkapnya
                                <flux:icon.arrow-right class="size-4 transition group-hover:translate-x-1" />
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>