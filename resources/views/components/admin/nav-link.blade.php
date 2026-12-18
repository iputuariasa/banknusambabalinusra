@props(['href', 'active' => false])

<a href="{{ $href }}" @class([
    'group flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition',
    'bg-white/10 text-white' => $active,
    'text-white/65 hover:bg-white/5 hover:text-white' => ! $active,
])>
    <span @class([
        'transition',
        'text-accent-500' => $active,
        'text-white/50 group-hover:text-white' => ! $active,
    ])>{{ $icon }}</span>
    {{ $slot }}
</a>