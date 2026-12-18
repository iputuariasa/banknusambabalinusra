<div>
    <x-admin.page-header title="Daftar Produk" desc="Produk yang tampil di halaman kategori pada website.">
        <a href="{{ route('admin.produk.buat') }}" class="adm-btn adm-btn-primary">
            <flux:icon.plus class="size-5" /> Tambah Produk
        </a>
    </x-admin.page-header>

    <div class="mt-6 flex flex-col gap-3 sm:flex-row">
        <input type="search" wire:model.live.debounce.300ms="cari" placeholder="Cari nama produk..." class="adm-input sm:max-w-xs">
        <select wire:model.live="kategori" class="adm-input sm:max-w-[220px]">
            <option value="">Semua kategori</option>
            @foreach ($kategoris as $k)
                <option value="{{ $k->id }}">{{ $k->nama }}</option>
            @endforeach
        </select>
    </div>

    <div class="mt-4 divide-y divide-slate-100 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
        @forelse ($produks as $p)
            <div wire:key="produk-{{ $p->id }}" class="flex flex-wrap items-center gap-4 p-4 sm:px-6">
                <div class="flex size-14 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-slate-50 ring-1 ring-slate-200">
                    @if ($p->logo_url)
                        <img src="{{ $p->logo_url }}" alt="{{ $p->nama }}" class="max-h-full max-w-full object-contain p-1">
                    @else
                        <flux:icon.photo class="size-6 text-slate-300" />
                    @endif
                </div>

                <div class="min-w-0 flex-1 basis-56">
                    <p class="font-bold text-brand-900">{{ $p->nama }}</p>
                    <p class="mt-0.5 flex items-center gap-2 text-xs text-slate-500">
                        <span class="rounded-full bg-brand-50 px-2.5 py-0.5 font-semibold text-brand-700">{{ $p->kategori->nama }}</span>
                        <span class="truncate">{{ $p->ringkasan ?: 'Belum ada deskripsi' }}</span>
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <x-admin.switch :on="$p->aktif" wire:click="toggleAktif({{ $p->id }})" aria-label="Aktifkan produk" />
                    <span class="w-16 text-xs font-semibold text-slate-500">{{ $p->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                </div>

                <div class="flex gap-1">
                    <button type="button" wire:click="naik({{ $p->id }})" title="Naikkan (dalam kategori)"
                            class="flex size-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100">
                        <flux:icon.arrow-up class="size-4" />
                    </button>
                    <button type="button" wire:click="turun({{ $p->id }})" title="Turunkan (dalam kategori)"
                            class="flex size-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100">
                        <flux:icon.arrow-down class="size-4" />
                    </button>
                    <a href="{{ route('admin.produk.ubah', $p->id) }}" title="Ubah"
                       class="flex size-9 items-center justify-center rounded-lg text-brand-600 hover:bg-brand-50">
                        <flux:icon.pencil-square class="size-4" />
                    </a>
                    <button type="button" wire:click="hapus({{ $p->id }})" wire:confirm="Hapus produk {{ $p->nama }}? Logo dan cover juga akan dihapus."
                            title="Hapus" class="flex size-9 items-center justify-center rounded-lg text-red-500 hover:bg-red-50">
                        <flux:icon.trash class="size-4" />
                    </button>
                </div>
            </div>
        @empty
            <div class="p-12 text-center text-sm text-slate-500">
                Belum ada produk. Klik <strong>Tambah Produk</strong> untuk mulai.
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $produks->links() }}</div>
</div>