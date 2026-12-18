<x-layouts.public title="Tentang Kami">
    <x-public.page-hero title="Tentang Kami" :desc="$kantor?->nama_perusahaan"
        :crumbs="[['label' => 'Profil'], ['label' => 'Tentang Kami']]" />

    @php
        $stat = collect([
            ['angka' => $jumlahKantor, 'label' => 'Jaringan Kantor'],
            ['angka' => $jumlahProduk, 'label' => 'Produk'],
            ['angka' => $jumlahPenghargaan, 'label' => 'Penghargaan'],
        ])->filter(fn ($s) => $s['angka'] > 0);
    @endphp

    <section class="py-12 lg:py-16">
        <div class="mx-auto max-w-6xl space-y-12 px-4 sm:px-8 lg:px-10">

            @if ($stat->isNotEmpty())
                <div class="grid divide-y divide-white/10 overflow-hidden rounded-3xl bg-brand-900 text-white sm:grid-flow-col sm:auto-cols-fr sm:divide-x sm:divide-y-0">
                    @foreach ($stat as $s)
                        <div class="px-8 py-7 text-center">
                            <p class="text-4xl font-extrabold text-accent-500">{{ $s['angka'] }}</p>
                            <p class="mt-1 text-sm font-semibold uppercase tracking-[0.15em] text-white/70">{{ $s['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="grid gap-10 lg:grid-cols-3">
                <article class="lg:col-span-2">
                    @if ($kantor?->deskripsi)
                        <div class="konten-rich break-words">
                            {!! $kantor->deskripsi_html !!}
                        </div>
                    @else
                        <p class="text-slate-500">Informasi tentang perusahaan segera hadir.</p>
                    @endif
                </article>

                <aside class="lg:sticky lg:top-28 lg:self-start">
                    <div class="rounded-2xl bg-white p-6 ring-1 ring-slate-200">
                        @if ($kantor?->logo_url)
                            <img src="{{ $kantor->logo_url }}" alt="{{ $kantor->nama_perusahaan }}" class="h-14 w-auto">
                        @endif

                        <h2 class="mt-4 text-lg font-extrabold text-brand-900">{{ $kantor?->nama_perusahaan }}</h2>

                        <ul class="mt-5 space-y-4 text-sm text-slate-600">
                            @if ($kantor?->alamat)
                                <li class="flex gap-3">
                                    <flux:icon.map-pin class="mt-0.5 size-5 shrink-0 text-accent-500" />
                                    <span>{{ $kantor->alamat }}</span>
                                </li>
                            @endif
                            @if ($kantor?->telepon)
                                <li class="flex gap-3">
                                    <flux:icon.phone class="mt-0.5 size-5 shrink-0 text-accent-500" />
                                    <span>{{ $kantor->telepon }}</span>
                                </li>
                            @endif
                            @if ($kantor?->email)
                                <li class="flex gap-3">
                                    <flux:icon.envelope class="mt-0.5 size-5 shrink-0 text-accent-500" />
                                    <span class="break-all">{{ $kantor->email }}</span>
                                </li>
                            @endif
                            @if ($kantor?->jam_operasional)
                                <li class="flex gap-3">
                                    <flux:icon.clock class="mt-0.5 size-5 shrink-0 text-accent-500" />
                                    <span>{{ $kantor->jam_operasional }}</span>
                                </li>
                            @endif
                        </ul>

                        <a href="{{ route('jaringan-kantor') }}"
                           class="mt-6 flex items-center justify-center gap-2 rounded-xl bg-brand-900 px-5 py-3 text-sm font-bold text-white transition hover:bg-brand-700">
                            <flux:icon.map-pin class="size-5" /> Lihat Jaringan Kantor
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.public>