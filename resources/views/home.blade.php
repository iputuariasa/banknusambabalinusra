<x-layouts.public title="Beranda">

    {{-- Hero + bar layanan yang menumpuk di tepi bawah --}}
    <section class="px-2 pt-2 sm:px-4 sm:pt-3">
        <x-public.hero-slider :sliders="$sliders" />

        <div class="relative z-10 mx-auto -mt-9 max-w-6xl px-3 sm:px-8">
            <div class="flex flex-col gap-2 rounded-2xl bg-white p-2 shadow-[0_20px_50px_-12px_rgba(11,59,92,0.30)] ring-1 ring-slate-200 md:flex-row md:items-center">
                <div class="grid flex-1 divide-y divide-slate-100 md:grid-cols-3 md:divide-x md:divide-y-0">
                    @foreach ($kategoriProduk->take(3) as $k)
                        <x-public.bar-item :url="$k->url" kecil="Produk" :besar="$k->nama">
                            <x-dynamic-component :component="'flux::icon.'.$k->ikon" class="size-5" />
                        </x-public.bar-item>
                    @endforeach
                </div>

                <a href="{{ route('pengaduan') }}"
                   class="flex items-center justify-center gap-2 rounded-xl bg-accent-500 px-8 py-4 font-bold text-white transition hover:bg-accent-600 md:py-5">
                    <flux:icon.chat-bubble-left-right class="size-5" />
                    Pengaduan
                </a>
            </div>
        </div>
    </section>

    {{-- Kartu info kantor (dari tabel kantors, hanya yang terisi) --}}
    <section class="px-4 pt-12 sm:px-8 lg:px-10">
        
    </section>

    {{-- Produk Kami (teks masih contoh) --}}
    <section class="py-16 lg:py-24">
        <div class="mx-auto max-w-6xl px-4 sm:px-8 lg:px-10">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-bold uppercase tracking-[0.2em] text-accent-600">Produk Kami</p>
                    <h2 class="mt-3 max-w-xl text-3xl font-extrabold leading-tight text-brand-900 lg:text-4xl">
                        Produk finansial PT BPR Bank Nusamba Balinusra
                    </h2>
                </div>
                <a href="#" class="inline-flex items-center gap-2 text-sm font-bold text-brand-600 hover:text-accent-600">
                    Lihat semua produk <flux:icon.arrow-right class="size-4" />
                </a>
            </div>

            <div class="mt-12 flex flex-wrap gap-px overflow-hidden rounded-2xl border border-slate-200 bg-slate-200">
                @foreach ($kategoriProduk as $k)
                    <a href="{{ $k->url }}"
                    class="group relative min-w-[240px] flex-1 basis-[240px] bg-white p-8 transition hover:bg-brand-50 lg:p-10">
                        <span class="text-5xl font-extrabold text-slate-200 transition group-hover:text-accent-500">
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <h3 class="mt-6 text-xl font-bold text-brand-900">{{ $k->nama }}</h3>
                        @if ($k->deskripsi)
                            <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-slate-600">{{ $k->deskripsi }}</p>
                        @endif
                        <span class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-brand-600">
                            Selengkapnya
                            <flux:icon.arrow-right class="size-4 transition group-hover:translate-x-1" />
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <x-public.keuntungan :items="$keuntungans" :judul="$judulKeuntungan" :nama="$namaPerusahaan" />

    <x-public.langkah :items="$langkahs" :nama="$namaPerusahaan" />

    <x-public.mitra :induk="$indukMitra" :items="$mitras" :nama="$namaPerusahaan" />

    <section class="py-16 lg:py-24">
        <div class="mx-auto max-w-6xl px-4 sm:px-8 lg:px-10">

        </div>
    </section>
</x-layouts.public>