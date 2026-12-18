@props(['items', 'judul', 'nama' => null])

@php
    // Nama perusahaan di dalam judul diberi warna oranye
    $judulHtml = $nama && str_contains($judul, $nama)
        ? str_replace(e($nama), '<span class="text-accent-500">'.e($nama).'</span>', e($judul))
        : e($judul);
@endphp

@if ($items->isNotEmpty())
    <section class="px-2 pb-8 sm:px-4 sm:pb-12">
        <div class="relative overflow-hidden rounded-3xl bg-brand-900 py-16 text-white lg:py-24">
            <div class="pointer-events-none absolute -left-32 top-10 size-[420px] rounded-full border-[56px] border-white/[0.04]"></div>
            <div class="pointer-events-none absolute -bottom-40 right-10 size-[360px] rounded-full border-[48px] border-accent-500/15"></div>

            <div class="relative mx-auto grid max-w-6xl gap-12 px-4 sm:px-8 lg:grid-cols-12 lg:gap-16 lg:px-10">

                <div class="lg:col-span-5">
                    <div class="lg:sticky lg:top-32" data-reveal>
                        <p class="flex items-center gap-3 text-sm font-bold uppercase tracking-[0.2em] text-accent-500">
                            <span class="h-px w-10 bg-accent-500"></span> Keuntungan
                        </p>
                        <h2 class="mt-5 text-3xl font-extrabold leading-tight sm:text-4xl lg:text-[2.6rem]">{!! $judulHtml !!}</h2>
                        <span class="mt-8 block h-1 w-16 bg-accent-500"></span>
                    </div>
                </div>

                <div class="grid gap-5 pb-10 sm:grid-cols-2 lg:col-span-7">
                    @foreach ($items as $k)
                        <div data-reveal style="--d: {{ $loop->index * 110 }}ms" @class(['flex', 'sm:mt-10' => $loop->even])>
                            <x-public.keuntungan-card :item="$k" :nomor="$loop->iteration" />
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif