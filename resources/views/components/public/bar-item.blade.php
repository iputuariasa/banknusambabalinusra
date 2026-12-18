@props(['url' => '#', 'kecil', 'besar'])

<a href="{{ $url }}" class="group flex items-center gap-4 rounded-xl px-5 py-3.5 transition hover:bg-brand-50">
    <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-600 transition group-hover:bg-brand-600 group-hover:text-white">
        {{ $slot }}
    </span>
    <span class="leading-tight">
        <span class="block text-xs text-slate-400">{{ $kecil }}</span>
        <span class="mt-0.5 block font-bold text-brand-900">{{ $besar }}</span>
    </span>
    <flux:icon.chevron-right class="ml-auto size-4 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-brand-600" />
</a>