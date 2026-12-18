@props(['kantor'])

@php
    $pusat = $kantor->jenis === 'pusat';
    $nomor = $kantor->telepon ? preg_replace('/[^\d+]/', '', explode(',', $kantor->telepon)[0]) : null;
@endphp

<article @class([
    'flex flex-col gap-5 rounded-2xl p-6 transition duration-300',
    'bg-brand-900 text-white md:col-span-2 lg:col-span-3 lg:flex-row lg:items-center lg:gap-10 lg:p-8' => $pusat,
    'bg-white ring-1 ring-slate-200 hover:-translate-y-1 hover:shadow-xl' => ! $pusat,
])>
    <div @class(['lg:w-1/3' => $pusat])>
        <span @class([
            'inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.15em]',
            'text-accent-500' => $pusat,
            'text-slate-400' => ! $pusat,
        ])>
            <span class="size-2 rounded-full" style="background: {{ \App\Models\Cabang::WARNA[$kantor->jenis] ?? '#0b79bd' }}"></span>
            {{ $kantor->jenis_label }}
        </span>
        <h3 @class([
            'mt-2 text-xl font-extrabold',
            'text-white lg:text-2xl' => $pusat,
            'text-brand-900' => ! $pusat,
        ])>{{ $kantor->nama }}</h3>
    </div>

    <ul @class([
        'flex-1 space-y-3 text-sm',
        'text-white/80' => $pusat,
        'text-slate-600' => ! $pusat,
    ])>
        @if ($kantor->alamat)
            <li class="flex gap-3">
                <flux:icon.map-pin class="mt-0.5 size-5 shrink-0 text-accent-500" />
                <span>{{ $kantor->alamat }}</span>
            </li>
        @endif
        @if ($kantor->telepon)
            <li class="flex gap-3">
                <flux:icon.phone class="mt-0.5 size-5 shrink-0 text-accent-500" />
                @if ($nomor)
                    <a href="tel:{{ $nomor }}" class="hover:underline">{{ $kantor->telepon }}</a>
                @else
                    <span>{{ $kantor->telepon }}</span>
                @endif
            </li>
        @endif
        @if ($kantor->jam_operasional)
            <li class="flex gap-3">
                <flux:icon.clock class="mt-0.5 size-5 shrink-0 text-accent-500" />
                <span>{{ $kantor->jam_operasional }}</span>
            </li>
        @endif
    </ul>

    @if ($kantor->ada_koordinat)
        <div @class([
            'flex flex-wrap gap-2 lg:shrink-0',
            'lg:flex-col' => $pusat,
            'mt-auto' => ! $pusat,
        ])>
            <button type="button" @click="fokus({{ $kantor->id }})" @class([
                'inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold transition',
                'bg-accent-500 text-white hover:bg-accent-600' => $pusat,
                'bg-brand-900 text-white hover:bg-brand-700' => ! $pusat,
            ])>
                <flux:icon.map-pin class="size-4" /> Lihat di Peta
            </button>
            <a href="{{ $kantor->petunjuk_url }}" target="_blank" rel="noopener" @class([
                'inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold transition',
                'bg-white/10 text-white hover:bg-white/20' => $pusat,
                'bg-brand-50 text-brand-700 hover:bg-brand-600 hover:text-white' => ! $pusat,
            ])>
                Petunjuk Arah <flux:icon.arrow-up-right class="size-4" />
            </a>
        </div>
    @endif
</article>