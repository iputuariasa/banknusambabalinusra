@props(['label', 'name' => null, 'hint' => null])

<div>
    <label class="mb-1.5 block text-sm font-semibold text-slate-700">{{ $label }}</label>
    {{ $slot }}
    @if ($hint)
        <p class="mt-1.5 text-xs text-slate-400">{{ $hint }}</p>
    @endif
    @if ($name)
        @error($name) <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
    @endif
</div>