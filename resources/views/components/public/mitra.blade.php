@props([
    'induk' => null,
    'items',
    'nama' => 'PT BPR Bank Nusamba Balinusra',
])

@php
    $attr = fn ($url) => $url
        ? 'href="'.e($url).'"'.(str_starts_with($url, 'http') ? ' target="_blank" rel="noopener"' : '')
        : '';
    $tinggi = [28, 78, 50, 106];
    $durasi = [4.2, 5.4, 4.8, 6.0];
@endphp

@if ($induk || $items->isNotEmpty())
<section id="mitra" data-mitra class="px-4 pb-16 sm:px-8 lg:px-10 lg:pb-20">
    <div class="relative mx-auto max-w-6xl overflow-hidden rounded-3xl bg-brand-900">
        {{-- cincin dekoratif, senada dengan bagian Keuntungan --}}
        <div aria-hidden="true" class="lp-float pointer-events-none absolute -left-20 -top-20 size-64 rounded-full border-[32px] border-white/[0.04]"></div>
        <div aria-hidden="true" class="lp-float pointer-events-none absolute -bottom-24 -right-16 size-72 rounded-full border-[32px] border-accent-500/15" style="animation-delay: -5s"></div>

        <div class="relative grid lg:grid-cols-[5fr_7fr]">

            {{-- Kiri: perusahaan induk --}}
            <div class="flex flex-col justify-center p-8 lg:p-12">
                <p class="flex items-center gap-3 text-xs font-bold uppercase tracking-[0.2em] text-accent-500">
                    <span aria-hidden="true" class="h-px w-8 bg-accent-500"></span> Bagian dari Grup
                </p>

                <h2 class="mt-4 text-3xl font-bold leading-tight text-white lg:text-4xl">
                    {{ $nama }}
                    @if ($induk)
                        <span class="mt-2 block text-lg font-semibold text-white/50 lg:text-xl">Member dari</span>
                        <span class="text-accent-500">{{ $induk->nama }}</span>
                    @endif
                </h2>

                @if ($induk)
                    @php $tag = $induk->tautan ? 'a' : 'div'; @endphp
                    <{{ $tag }} {!! $attr($induk->tautan) !!}
                        class="group mt-8 flex items-center gap-5 rounded-2xl border border-white/10 bg-white/[0.05] p-5 transition duration-300 hover:-translate-y-1 hover:border-white/25 hover:bg-white/10">
                        <span class="flex h-16 w-32 shrink-0 items-center justify-center rounded-xl bg-white p-2">
                            @if ($induk->logo_url)
                                <img src="{{ $induk->logo_url }}" alt="Logo {{ $induk->nama }}" class="max-h-full max-w-full object-contain">
                            @else
                                <span class="text-center text-[11px] font-bold leading-tight text-brand-700">{{ $induk->nama }}</span>
                            @endif
                        </span>
                        @if ($induk->deskripsi)
                            <p class="text-sm leading-6 text-white/70">{{ $induk->deskripsi }}</p>
                        @endif
                    </{{ $tag }}>
                @endif
            </div>

            {{-- Kanan: mitra tergantung --}}
            @if ($items->isNotEmpty())
                <div class="relative overflow-hidden border-t border-white/10 bg-white/[0.04] p-8 lg:border-l lg:border-t-0 lg:p-10">
                    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                         style="background-image: radial-gradient(rgba(255,255,255,.08) 1px, transparent 1px); background-size: 22px 22px;"></div>
                    <div aria-hidden="true" class="lp-float pointer-events-none absolute -right-16 top-1/3 size-56 rounded-full bg-brand-600/30 blur-3xl"></div>

                    <div class="relative flex items-center justify-between gap-4">
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-accent-500">Mitra Terbaik Kami</p>
                        <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-white/80 ring-1 ring-white/15">{{ $items->count() }} mitra</span>
                    </div>

                    <ul class="relative mt-8 grid grid-cols-3 gap-x-3 gap-y-8 pb-10 sm:grid-cols-4">
                        @foreach ($items as $m)
                            @php
                                $i = $loop->index;
                                $tagM = $m->tautan ? 'a' : 'div';
                            @endphp
                            <li class="mt-drop flex justify-center" style="--i: {{ $i }}">
                                <div class="mt-swing" style="--dur: {{ $durasi[$i % 4] }}s; --dl: -{{ number_format(($i * 0.9) % 4, 1) }}s">
                                    <{{ $tagM }} {!! $attr($m->tautan) !!} aria-label="{{ $m->nama }}"
                                        class="group relative flex flex-col items-center outline-none">
                                        <span aria-hidden="true" class="size-1.5 rounded-full bg-white/50"></span>
                                        <span aria-hidden="true" class="block w-px bg-gradient-to-b from-white/50 to-white/10"
                                              style="height: {{ $tinggi[$i % 4] }}px"></span>

                                        <span class="flex size-16 items-center justify-center rounded-full bg-white shadow-lg shadow-black/25 transition duration-300 group-hover:scale-110 group-hover:shadow-xl group-hover:shadow-accent-500/30 group-focus-visible:scale-110 group-focus-visible:ring-2 group-focus-visible:ring-accent-500 sm:size-20">
                                            @if ($m->logo_url)
                                                <img src="{{ $m->logo_url }}" alt="" class="size-full rounded-full object-contain p-3">
                                            @else
                                                <span class="px-2 text-center text-[10px] font-bold leading-tight text-brand-700">{{ $m->nama }}</span>
                                            @endif
                                        </span>

                                        <span aria-hidden="true"
                                              class="pointer-events-none absolute left-1/2 top-full z-10 mt-2 -translate-x-1/2 whitespace-nowrap rounded-md bg-white px-2 py-1 text-[11px] font-semibold text-brand-900 opacity-0 shadow-lg transition duration-200 group-hover:opacity-100 group-focus-visible:opacity-100">
                                            {{ $m->nama }}
                                        </span>
                                    </{{ $tagM }}>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
</section>
@endif