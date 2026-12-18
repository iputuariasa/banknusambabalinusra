@props(['label', 'value'])

<div class="flex min-w-[240px] flex-1 items-center gap-4 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200/80">
    <span class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
        {{ $slot }}
    </span>
    <div class="min-w-0 leading-tight">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ $label }}</p>
        <p class="mt-1 text-sm font-bold text-brand-900">{{ $value }}</p>
    </div>
</div>