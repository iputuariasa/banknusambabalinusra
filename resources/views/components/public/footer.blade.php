@props(['kantor' => null, 'sosmed' => collect()])

<footer id="kontak" class="bg-brand-900 text-white/75">
    <div class="mx-auto grid max-w-[1400px] gap-12 px-4 py-16 sm:px-6 lg:grid-cols-12 lg:px-10">

        <div class="lg:col-span-5">
            <p class="text-2xl font-extrabold text-white">{{ $kantor?->nama_perusahaan ?? config('app.name') }}</p>
            <span class="mt-4 block h-1 w-12 bg-accent-500"></span>

            @if ($kantor?->deskripsi_footer)
                <p class="mt-5 max-w-md text-sm leading-relaxed">{{ $kantor->deskripsi_footer }}</p>
            @endif

            <div class="mt-6 flex gap-2">
                @foreach ($sosmed as $s)
                    <a href="{{ $s->url }}" target="_blank" rel="noopener" aria-label="{{ $s->label }}" title="{{ $s->label }}"
                       class="flex size-10 items-center justify-center rounded-lg bg-white/10 text-white transition hover:bg-accent-500">
                        <x-dynamic-component :component="$s->icon" class="size-[18px]" />
                    </a>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-4">
            <h3 class="text-sm font-bold uppercase tracking-[0.2em] text-white">Hubungi Kami</h3>
            <ul class="mt-5 space-y-4 text-sm">
                @if ($kantor?->alamat)
                    <li class="flex gap-3"><flux:icon.map-pin class="mt-0.5 size-5 shrink-0 text-accent-500" /> <span>{{ $kantor->alamat }}</span></li>
                @endif
                @if ($kantor?->telepon)
                    <li class="flex gap-3"><flux:icon.phone class="mt-0.5 size-5 shrink-0 text-accent-500" /> <span>{{ $kantor->telepon }}</span></li>
                @endif
                @if ($kantor?->email)
                    <li class="flex gap-3"><flux:icon.envelope class="mt-0.5 size-5 shrink-0 text-accent-500" /> <span>{{ $kantor->email }}</span></li>
                @endif
            </ul>
        </div>

        <div class="lg:col-span-3">
            <h3 class="text-sm font-bold uppercase tracking-[0.2em] text-white">Jam Operasional</h3>
            @if ($kantor?->jam_operasional)
                <p class="mt-5 flex gap-3 text-sm">
                    <flux:icon.clock class="mt-0.5 size-5 shrink-0 text-accent-500" /> <span>{{ $kantor->jam_operasional }}</span>
                </p>
            @endif
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="mx-auto max-w-[1400px] px-4 py-5 text-xs text-white/50 sm:px-6 lg:px-10">
            &copy; {{ date('Y') }} {{ $kantor?->nama_perusahaan ?? config('app.name') }}. Hak cipta dilindungi.
        </div>
    </div>
</footer>