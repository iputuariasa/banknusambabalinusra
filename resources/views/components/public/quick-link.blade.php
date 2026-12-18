@props(['url' => '#', 'label', 'desc' => ''])

<a href="{{ $url }}"
   class="group relative flex items-center gap-4 bg-brand-700 px-5 py-6 transition hover:bg-brand-600 sm:px-8">
    <span class="absolute inset-x-0 top-0 h-1 origin-left scale-x-0 bg-accent-500 transition duration-300 group-hover:scale-x-100"></span>

    <span class="flex size-12 shrink-0 items-center justify-center rounded-lg bg-white/10 text-white transition group-hover:bg-accent-500">
        {{ $slot }}
    </span>
    <span class="min-w-0 leading-tight">
        <span class="block text-base font-bold text-white">{{ $label }}</span>
        <span class="mt-1 block truncate text-xs text-white/70">{{ $desc }}</span>
    </span>
    <flux:icon.arrow-right class="ml-auto size-5 shrink-0 text-white/40 transition group-hover:translate-x-1 group-hover:text-white" />
</a>