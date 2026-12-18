@props(['on' => false])

<button type="button" role="switch" aria-checked="{{ $on ? 'true' : 'false' }}"
        {{ $attributes->class(['relative h-6 w-11 shrink-0 rounded-full transition', $on ? 'bg-brand-600' : 'bg-slate-300']) }}>
    <span @class(['absolute left-0.5 top-0.5 size-5 rounded-full bg-white shadow transition', 'translate-x-5' => $on])></span>
</button>