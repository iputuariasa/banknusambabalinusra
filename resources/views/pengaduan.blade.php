<x-layouts.public title="Pengaduan">
    <x-public.page-hero title="Pengaduan"
        desc="Sampaikan pertanyaan, keluhan, atau pengaduan Anda kepada kami."
        :crumbs="[['label' => 'Pengaduan']]" />

    @php
        $telNomor = $kontak?->telepon ? preg_replace('/[^\d+]/', '', explode(',', $kontak->telepon)[0]) : null;
    @endphp

    {{-- Kartu kontak pengaduan --}}
    <section class="pt-12 lg:pt-16">
        <div class="mx-auto flex max-w-6xl flex-wrap gap-4 px-4 sm:px-8 lg:px-10">

            @if ($kontak?->alamat)
                <div class="flex min-w-[250px] flex-1 flex-col gap-4 rounded-2xl bg-white p-6 ring-1 ring-slate-200">
                    <span class="flex size-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                        <flux:icon.map-pin class="size-6" />
                    </span>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-slate-400">Alamat</p>
                        <p class="mt-1.5 text-sm font-semibold leading-relaxed text-brand-900">{{ $kontak->alamat }}</p>
                    </div>
                </div>
            @endif

            @if ($kontak?->telepon)
                <div class="flex min-w-[250px] flex-1 flex-col gap-4 rounded-2xl bg-white p-6 ring-1 ring-slate-200">
                    <span class="flex size-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                        <flux:icon.phone class="size-6" />
                    </span>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-slate-400">Telepon</p>
                        @if ($telNomor)
                            <a href="tel:{{ $telNomor }}" class="mt-1.5 block text-sm font-semibold leading-relaxed text-brand-900 hover:text-brand-600">{{ $kontak->telepon }}</a>
                        @else
                            <p class="mt-1.5 text-sm font-semibold text-brand-900">{{ $kontak->telepon }}</p>
                        @endif
                    </div>
                </div>
            @endif

            @if ($kontak?->email)
                <div class="flex min-w-[250px] flex-1 flex-col gap-4 rounded-2xl bg-white p-6 ring-1 ring-slate-200">
                    <span class="flex size-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                        <flux:icon.envelope class="size-6" />
                    </span>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-slate-400">Email</p>
                        <a href="mailto:{{ $kontak->email }}" class="mt-1.5 block break-all text-sm font-semibold text-brand-900 hover:text-brand-600">{{ $kontak->email }}</a>
                    </div>
                </div>
            @endif

            @if ($kontak?->wa_nomor)
                <a href="https://wa.me/{{ $kontak->wa_nomor }}?text={{ rawurlencode('Halo, saya ingin menyampaikan pengaduan.') }}"
                   target="_blank" rel="noopener"
                   class="group flex min-w-[250px] flex-1 flex-col gap-4 rounded-2xl bg-accent-500 p-6 text-white transition hover:bg-accent-600">
                    <span class="flex size-12 items-center justify-center rounded-xl bg-white/20">
                        <x-fab-whatsapp class="size-6" />
                    </span>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-white/80">Layanan Pengaduan</p>
                        <p class="mt-1.5 text-sm font-semibold">{{ $kontak->whatsapp }}</p>
                    </div>
                    <span class="mt-auto inline-flex items-center gap-2 text-sm font-bold">
                        Chat via WhatsApp
                        <flux:icon.arrow-up-right class="size-4 transition group-hover:translate-x-0.5" />
                    </span>
                </a>
            @endif
        </div>
    </section>

    {{-- Formulir LPK --}}
    <section id="formulir" class="py-12 lg:py-16">
        <div class="mx-auto max-w-4xl px-4 sm:px-8 lg:px-10">
            <p class="text-sm font-bold uppercase tracking-[0.2em] text-accent-600">Formulir</p>
            <h2 class="mt-3 text-3xl font-extrabold leading-tight text-brand-900 lg:text-4xl">
                Layanan Pengaduan Konsumen (LPK)
            </h2>
            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-600">
                Lengkapi formulir berikut. Setelah terkirim, Anda akan mendapatkan nomor register dan formulir dalam bentuk PDF.
            </p>

            <div class="mt-8">
                <livewire:publik.pengaduan-form />
            </div>
        </div>
    </section>
</x-layouts.public>