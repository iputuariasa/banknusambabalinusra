@props([
    'items',
    'judul' => null,
    'nama' => 'PT BPR Bank Nusamba Balinusra',
])

@php
    $judul = $judul ?: $items->count().' Tahap Mudah Dapatkan Kebutuhan Keuangan Anda';
    $kolom = min($items->count(), 4);
@endphp

@if ($items->isNotEmpty())
<section id="langkah" data-langkah class="relative overflow-hidden">
    {{-- dekorasi lembut, senada ring di bagian Keuntungan --}}
    <div aria-hidden="true" class="lp-float pointer-events-none absolute -right-24 top-10 size-80 rounded-full border-[36px] border-brand-600/[0.07]"></div>
    <div aria-hidden="true" class="lp-float pointer-events-none absolute -left-20 bottom-0 size-64 rounded-full bg-accent-500/10 blur-3xl" style="animation-delay: -4s"></div>

    <div class="relative mx-auto max-w-6xl px-4 pb-16 pt-16 sm:px-8 lg:px-10 lg:pb-20 lg:pt-24">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-xl">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-accent-500">Tata Cara Pengajuan</p>
                <h2 class="mt-3 text-3xl font-bold leading-tight text-brand-900 lg:text-4xl">{{ $judul }}</h2>
            </div>
            <p class="max-w-sm text-sm leading-7 text-slate-500">
                Bagaimana {{ $nama }} membuat Anda meraih untung lebih banyak, cukup lewat langkah sederhana berikut.
            </p>
        </div>

        <ol class="lp-list mt-12 grid lg:mt-14" style="--n: {{ $kolom }}">
            @foreach ($items as $item)
                <li class="lp-step relative pb-8 pl-14 last:pb-0 md:pb-0 md:pl-0" style="--i: {{ $loop->index }}">
                    <span class="lp-node absolute left-0 top-0 z-10 flex size-10 items-center justify-center rounded-full border-2 border-brand-600/25 bg-white text-sm font-bold text-brand-700 md:static md:size-12 md:text-base">
                        {{ $loop->iteration }}
                    </span>

                    @unless ($loop->last)
                        <span aria-hidden="true"
                              class="absolute bottom-0 left-5 top-12 w-0.5 -translate-x-1/2 overflow-hidden rounded-full bg-brand-600/15 md:bottom-auto md:left-[3.75rem] md:top-[1.4375rem] md:h-0.5 md:w-[calc(100%_-_2.5rem)] md:translate-x-0">
                            <span class="lp-fill block size-full bg-gradient-to-b from-accent-500 to-accent-600 md:bg-gradient-to-r"></span>
                        </span>
                    @endunless

                    <div class="lp-card md:mt-6">
                        <article class="h-full rounded-2xl border border-brand-900/10 bg-white p-6 shadow-sm shadow-brand-900/5 transition duration-300 hover:-translate-y-1 hover:border-brand-600/30 hover:shadow-xl hover:shadow-brand-900/10">
                           <span class="mb-4 flex size-12 items-center justify-center rounded-xl bg-brand-50">
                                @if ($item->gambar_url)
                                    <img src="{{ $item->gambar_url }}" alt="" class="size-8 object-contain">
                                @else
                                    <x-dynamic-component :component="'flux::icon.'.$item->ikon" class="size-6 text-brand-600" />
                                @endif
                            </span>

                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-accent-500">Tahap {{ $loop->iteration }}</p>
                            <h3 class="mt-1.5 text-lg font-bold leading-snug text-brand-900">{{ $item->judul }}</h3>

                            @if ($item->deskripsi)
                                <p class="mt-3 text-sm leading-7 text-slate-500">{{ $item->deskripsi }}</p>
                            @endif
                        </article>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
@endif