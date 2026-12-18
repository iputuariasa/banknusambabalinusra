<div>
    <x-admin.page-header title="Jaringan Kantor"
        desc="Kantor Pusat, Kantor Cabang, Kantor SKK Kredit, dan Kantor Kas yang tampil di peta dan kartu pada halaman Jaringan Kantor.">
        <a href="{{ route('admin.cabang.buat') }}" class="adm-btn adm-btn-primary">
            <flux:icon.plus class="size-5" /> Tambah Kantor
        </a>
    </x-admin.page-header>

    <div class="mt-6 space-y-6">
        @foreach (\App\Models\Cabang::JENIS as $kode => $label)
            @php $daftar = $grup->get($kode, collect()); @endphp

            @if ($daftar->isNotEmpty())
                <section>
                    <div class="mb-3 flex items-center gap-2.5">
                        <span class="size-3 rounded-full" style="background: {{ \App\Models\Cabang::WARNA[$kode] }}"></span>
                        <h3 class="font-bold text-brand-900">{{ $label }}</h3>
                        <span class="rounded-full bg-slate-200 px-2 py-0.5 text-xs font-bold text-slate-600">{{ $daftar->count() }}</span>
                    </div>

                    <div class="divide-y divide-slate-100 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
                        @foreach ($daftar as $c)
                            <div wire:key="cabang-{{ $c->id }}" class="flex flex-wrap items-center gap-4 p-4 sm:px-6">
                                <div class="min-w-0 flex-1 basis-60">
                                    <p class="font-bold text-brand-900">{{ $c->nama }}</p>
                                    <p class="truncate text-xs text-slate-500">{{ $c->alamat ?: 'Alamat belum diisi' }}</p>
                                    <p class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-400">
                                        @if ($c->telepon) <span>{{ $c->telepon }}</span> @endif
                                        @unless ($c->ada_koordinat)
                                            <span class="rounded-full bg-amber-50 px-2 py-0.5 font-semibold text-amber-700">Belum ada pin di peta</span>
                                        @endunless
                                    </p>
                                </div>

                                <div class="flex items-center gap-2">
                                    <x-admin.switch :on="$c->aktif" wire:click="toggleAktif({{ $c->id }})" aria-label="Aktifkan kantor" />
                                    <span class="w-16 text-xs font-semibold text-slate-500">{{ $c->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                                </div>

                                <div class="flex gap-1">
                                    <button type="button" wire:click="naik({{ $c->id }})" title="Naikkan"
                                            class="flex size-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100">
                                        <flux:icon.arrow-up class="size-4" />
                                    </button>
                                    <button type="button" wire:click="turun({{ $c->id }})" title="Turunkan"
                                            class="flex size-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100">
                                        <flux:icon.arrow-down class="size-4" />
                                    </button>
                                    <a href="{{ route('admin.cabang.ubah', $c->id) }}" title="Ubah"
                                       class="flex size-9 items-center justify-center rounded-lg text-brand-600 hover:bg-brand-50">
                                        <flux:icon.pencil-square class="size-4" />
                                    </a>
                                    <button type="button" wire:click="hapus({{ $c->id }})" wire:confirm="Hapus {{ $c->nama }}?" title="Hapus"
                                            class="flex size-9 items-center justify-center rounded-lg text-red-500 hover:bg-red-50">
                                        <flux:icon.trash class="size-4" />
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        @endforeach

        @if ($grup->isEmpty())
            <div class="rounded-2xl border-2 border-dashed border-slate-300 p-14 text-center text-sm text-slate-500">
                Belum ada kantor. Klik <strong>Tambah Kantor</strong> untuk mulai.
            </div>
        @endif
    </div>
</div>