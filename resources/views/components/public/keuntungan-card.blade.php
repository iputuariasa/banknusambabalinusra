@props(['item', 'nomor'])

@php
    $url = $item->tautan;
    $tag = $url ? 'a' : 'div';
    $luar = $url && str_starts_with($url, 'http');
@endphp

<{{ $tag }}
    @if ($url) href="{{ $url }}" @if ($luar) target="_blank" rel="noopener" @endif @endif
    class="spotlight group relative flex w-full flex-col rounded-3xl bg-white p-7 text-slate-700 shadow-xl shadow-black/10 transition duration-300 hover:-translate-y-1.5 hover:shadow-2xl"
>
    <span class="absolute right-6 top-5 text-5xl font-extrabold leading-none text-slate-100 transition duration-300 group-hover:text-accent-500/30">
        {{ str_pad((string) $nomor, 2, '0', STR_PAD_LEFT) }}
    </span>

    <div class="relative">
        @if ($item->gambar_url)
            <img src="{{ $item->gambar_url }}" alt="" loading="lazy"
                 class="melayang size-16 object-contain transition duration-500 group-hover:-rotate-3 group-hover:scale-110"
                 style="--d: {{ $nomor * 400 }}ms">
        @else
            <span class="melayang flex size-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-600 transition duration-500 group-hover:rotate-6 group-hover:scale-110 group-hover:bg-accent-500 group-hover:text-white"
                  style="--d: {{ $nomor * 400 }}ms">
                <x-dynamic-component :component="'flux::icon.'.$item->ikon" class="size-8" />
            </span>
        @endif
    </div>

    <h3 class="relative mt-6 text-xl font-bold leading-snug text-brand-900">{{ $item->judul }}</h3>

    @if ($item->deskripsi)
        <p class="relative mt-3 text-sm leading-relaxed text-slate-600">{{ $item->deskripsi }}</p>
    @endif

    @if ($url)
        <span class="relative mt-6 inline-flex items-center gap-2 text-sm font-bold text-brand-600">
            Selengkapnya
            <flux:icon.arrow-right class="size-4 transition duration-300 group-hover:translate-x-1.5" />
        </span>
    @endif
</{{ $tag }}>