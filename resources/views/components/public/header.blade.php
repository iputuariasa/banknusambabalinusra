@props(['kantor' => null, 'sosmed' => collect(), 'kategoriProduk' => collect()])

@php
    $menu = collect(config('menu'))->map(function ($item) use ($kategoriProduk) {
        if (($item['dinamis'] ?? null) === 'produk') {
            $item['children'] = $kategoriProduk
                ->map(fn ($k) => ['label' => $k->nama, 'url' => $k->url])
                ->all();
        }

        return $item;
    })->all();
@endphp

{{-- Strip info paling atas --}}
<div class="bg-brand-900 text-[13px] text-white/85">
    <div class="mx-auto flex max-w-[1800px] items-center justify-between gap-4 px-4 py-2 sm:px-6 lg:px-8">
        <div class="flex min-w-0 items-center gap-x-8">
            @if ($kantor?->telepon)
                <span class="flex min-w-0 items-center gap-2">
                    <flux:icon.phone class="size-4 shrink-0 text-accent-500" />
                    <span class="truncate">{{ $kantor->telepon }}</span>
                </span>
            @endif
            @if ($kantor?->jam_operasional)
                <span class="hidden items-center gap-2 md:flex">
                    <flux:icon.clock class="size-4 shrink-0 text-accent-500" />
                    <span>{{ $kantor->jam_operasional }}</span>
                </span>
            @endif
            @if ($kantor?->email)
                <span class="hidden items-center gap-2 lg:flex">
                    <flux:icon.envelope class="size-4 shrink-0 text-accent-500" />
                    <span>{{ $kantor->email }}</span>
                </span>
            @endif
        </div>

        <div class="hidden items-center gap-1 sm:flex">
            @foreach ($sosmed as $s)
                <a href="{{ $s->url }}" target="_blank" rel="noopener" aria-label="{{ $s->label }}" title="{{ $s->label }}"
                   class="flex size-7 items-center justify-center text-white/70 transition hover:text-accent-500">
                    <x-dynamic-component :component="$s->icon" class="size-3.5" />
                </a>
            @endforeach
        </div>
    </div>
</div>

{{-- Header: melayang di atas, menempel rapat saat di-scroll --}}
<div x-data="{ open: false, scrolled: false }"
     x-init="scrolled = window.scrollY > 20"
     @scroll.window.passive="scrolled = window.scrollY > 20"
     class="sticky top-0 z-50 px-2 pt-2 sm:px-4 sm:pt-4">

    <nav :class="scrolled
            ? '-mx-2 -mt-2 mb-2 rounded-none bg-white px-6 shadow-md sm:-mx-4 sm:-mt-4 sm:mb-4 sm:px-10'
            : 'rounded-2xl bg-white/90 px-4 shadow-[0_8px_30px_rgb(0,0,0,0.07)] ring-1 ring-slate-200/70 sm:px-6'"
         class="flex items-center justify-between gap-4 py-2.5 backdrop-blur-md transition-all duration-300"
         aria-label="Menu utama">

        <a href="{{ route('home') }}" class="shrink-0">
            @if ($kantor?->logo_url)
                <img src="{{ $kantor->logo_url }}" alt="{{ $kantor->nama_perusahaan }}" class="h-10 w-auto sm:h-12">
            @else
                <span class="text-lg font-extrabold text-brand-600">{{ $kantor?->nama_perusahaan ?? config('app.name') }}</span>
            @endif
        </a>

        {{-- Menu desktop --}}
        <ul class="hidden items-center gap-0.5 lg:flex">
            @foreach ($menu as $item)
                <li class="relative" x-data="{ sub: false }" @mouseenter="sub = true" @mouseleave="sub = false">
                    <a href="{{ $item['url'] }}"
                       class="flex items-center gap-1 rounded-full px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-brand-50 hover:text-brand-700 xl:px-4">
                        {{ $item['label'] }}
                        @if (!empty($item['children']))
                            <span class="transition" :class="sub && 'rotate-180'"><flux:icon.chevron-down class="size-3.5" /></span>
                        @endif
                    </a>

                    @if (!empty($item['children']))
                        <div x-show="sub" x-cloak x-transition.opacity.duration.150ms class="absolute left-0 top-full w-56 pt-3">
                            <div class="rounded-2xl bg-white p-2 shadow-xl ring-1 ring-slate-200/70">
                                @foreach ($item['children'] as $child)
                                    <a href="{{ $child['url'] }}"
                                       class="block rounded-xl px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-brand-50 hover:text-brand-700">
                                        {{ $child['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>

        <div class="flex items-center gap-2">
            <a href="#kontak"
               class="hidden rounded-full bg-brand-900 px-6 py-2.5 text-sm font-bold text-white transition hover:bg-brand-700 xl:inline-flex">
                Hubungi Kami
            </a>

            {{-- Tombol menu (mobile) --}}
            <button type="button" @click="open = !open" aria-label="Buka menu"
                    class="flex size-10 items-center justify-center rounded-xl bg-brand-50 text-brand-700 lg:hidden">
                <span x-show="!open"><flux:icon.bars-3 class="size-6" /></span>
                <span x-show="open" x-cloak><flux:icon.x-mark class="size-6" /></span>
            </button>
        </div>
    </nav>

    {{-- Panel menu (mobile) --}}
    <div x-show="open" x-cloak x-transition
         class="max-h-[75vh] overflow-y-auto rounded-2xl bg-white p-3 shadow-xl ring-1 ring-slate-200/70 lg:hidden">
        @foreach ($menu as $item)
            @if (empty($item['children']))
                <a href="{{ $item['url'] }}" class="block rounded-xl px-4 py-3 font-semibold text-slate-700 hover:bg-brand-50">
                    {{ $item['label'] }}
                </a>
            @else
                <div x-data="{ sub: false }">
                    <button type="button" @click="sub = !sub"
                            class="flex w-full items-center justify-between rounded-xl px-4 py-3 font-semibold text-slate-700 hover:bg-brand-50">
                        {{ $item['label'] }}
                        <span class="transition" :class="sub && 'rotate-180'"><flux:icon.chevron-down class="size-4" /></span>
                    </button>
                    <div x-show="sub" x-cloak class="ml-4 border-l-2 border-accent-500 pl-2">
                        @foreach ($item['children'] as $child)
                            <a href="{{ $child['url'] }}" class="block rounded-lg px-4 py-2.5 text-sm text-slate-600 hover:text-brand-700">
                                {{ $child['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach

        <a href="#kontak" class="mt-2 block rounded-xl bg-brand-900 px-4 py-3 text-center font-bold text-white">Hubungi Kami</a>

        <div class="flex gap-2 px-1 pb-1 pt-4">
            @foreach ($sosmed as $s)
                <a href="{{ $s->url }}" target="_blank" rel="noopener" aria-label="{{ $s->label }}"
                   class="flex size-10 items-center justify-center rounded-full bg-brand-50 text-brand-600">
                    <x-dynamic-component :component="$s->icon" class="size-5" />
                </a>
            @endforeach
        </div>
    </div>
</div>