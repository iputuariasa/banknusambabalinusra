@props(['title', 'desc' => null])

<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h2 class="text-2xl font-extrabold text-brand-900">{{ $title }}</h2>
        @if ($desc)
            <p class="mt-1 max-w-2xl text-sm text-slate-500">{{ $desc }}</p>
        @endif
    </div>
    <div class="flex shrink-0 gap-2">{{ $slot }}</div>
</div>