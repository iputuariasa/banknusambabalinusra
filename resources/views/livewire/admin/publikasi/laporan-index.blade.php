<div>
    <x-admin.page-header title="Laporan Publikasi"
        desc="Laporan yang dapat dilihat dan diunduh pengunjung pada halaman Laporan Publikasi.">
        @if ($kategoris->isNotEmpty())
            <button type="button" wire:click="buat" class="adm-btn adm-btn-primary">
                <flux:icon.plus class="size-5" /> Tambah Laporan
            </button>
        @endif
    </x-admin.page-header>

    @if ($kategoris->isEmpty())
        <div class="mt-6 rounded-2xl bg-amber-50 p-6 text-sm text-amber-800 ring-1 ring-amber-200">
            Belum ada kategori laporan. Buat kategori terlebih dahulu di menu
            <a href="{{ route('admin.publikasi.kategori') }}" class="font-bold underline">Kategori Laporan</a>.
        </div>
    @else
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <input type="search" wire:model.live.debounce.300ms="cari" placeholder="Cari judul laporan..." class="adm-input sm:max-w-xs">
            <select wire:model.live="filterKategori" class="adm-input sm:max-w-[220px]">
                <option value="">Semua kategori</option>
                @foreach ($kategoris as $k)
                    <option value="{{ $k->id }}">{{ $k->nama }}</option>
                @endforeach
            </select>
            <select wire:model.live="filterTahun" class="adm-input sm:max-w-[160px]">
                <option value="">Semua tahun</option>
                @foreach ($tahuns as $t)
                    <option value="{{ $t }}">{{ $t }}</option>
                @endforeach
            </select>
        </div>

        <div class="mt-4 divide-y divide-slate-100 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
            @forelse ($laporans as $l)
                <div wire:key="laporan-{{ $l->id }}" class="flex flex-wrap items-center gap-4 p-4 sm:px-6">
                    <span class="flex size-12 shrink-0 flex-col items-center justify-center rounded-xl bg-brand-50 text-[10px] font-extrabold tracking-wider text-brand-700">
                        <flux:icon.document-text class="size-5" />
                        {{ $l->ekstensi }}
                    </span>

                    <div class="min-w-0 flex-1 basis-60">
                        <p class="font-bold text-brand-900">{{ $l->judul }}</p>
                        <p class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
                            <span class="rounded-full bg-brand-50 px-2.5 py-0.5 font-semibold text-brand-700">{{ $l->kategori->nama }}</span>
                            <span class="font-semibold">{{ $l->tahun }}</span>
                            @if ($l->ukuran_label) <span>{{ $l->ukuran_label }}</span> @endif
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <x-admin.switch :on="$l->aktif" wire:click="toggleAktif({{ $l->id }})" aria-label="Aktifkan laporan" />
                        <span class="w-16 text-xs font-semibold text-slate-500">{{ $l->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                    </div>

                    <div class="flex gap-1">
                        <a href="{{ $l->file_url }}" target="_blank" title="Buka file"
                           class="flex size-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100">
                            <flux:icon.eye class="size-4" />
                        </a>
                        <button type="button" wire:click="ubah({{ $l->id }})" title="Ubah"
                                class="flex size-9 items-center justify-center rounded-lg text-brand-600 hover:bg-brand-50">
                            <flux:icon.pencil-square class="size-4" />
                        </button>
                        <button type="button" wire:click="hapus({{ $l->id }})" wire:confirm="Hapus laporan ini? File-nya juga akan dihapus." title="Hapus"
                                class="flex size-9 items-center justify-center rounded-lg text-red-500 hover:bg-red-50">
                            <flux:icon.trash class="size-4" />
                        </button>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center text-sm text-slate-500">
                    Belum ada laporan. Klik <strong>Tambah Laporan</strong> untuk mulai.
                </div>
            @endforelse
        </div>

        <div class="mt-4">{{ $laporans->links() }}</div>
    @endif

    @if ($showForm)
        <div x-data @keydown.escape.window="$wire.tutup()"
             class="fixed inset-0 z-[55] flex items-end justify-center sm:items-center sm:p-6">
            <div class="absolute inset-0 bg-slate-900/50" wire:click="tutup"></div>

            <form wire:submit="simpan"
                  class="relative max-h-[92vh] w-full space-y-5 overflow-y-auto rounded-t-3xl bg-white p-6 shadow-2xl sm:max-w-xl sm:rounded-3xl">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-extrabold text-brand-900">{{ $editId ? 'Ubah Laporan' : 'Tambah Laporan' }}</h3>
                    <button type="button" wire:click="tutup" class="text-slate-400 hover:text-slate-700" aria-label="Tutup">
                        <flux:icon.x-mark class="size-6" />
                    </button>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <x-admin.field label="Kategori" name="kategori_laporan_id">
                        <select wire:model="kategori_laporan_id" class="adm-input">
                            @foreach ($kategoris as $k)
                                <option value="{{ $k->id }}">{{ $k->nama }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>

                    <x-admin.field label="Tahun" name="tahun">
                        <select wire:model="tahun" class="adm-input">
                            @for ($t = now()->year + 1; $t >= 2000; $t--)
                                <option value="{{ $t }}">{{ $t }}</option>
                            @endfor
                        </select>
                    </x-admin.field>
                </div>

                <x-admin.field label="Judul laporan" name="judul">
                    <input type="text" wire:model="judul" placeholder="Contoh: Laporan Keuangan Triwulan I" class="adm-input">
                </x-admin.field>

                <x-admin.field label="Deskripsi (opsional)" name="deskripsi" hint="Maksimal 1000 karakter.">
                    <textarea wire:model="deskripsi" rows="3" class="adm-input"></textarea>
                </x-admin.field>

                <x-admin.field label="File laporan" name="berkas" hint="PDF, Word, atau Excel. Maksimal 10 MB.">
                    @if ($berkasLama && ! $berkas)
                        <p class="mb-2 flex items-center gap-2 rounded-lg bg-slate-50 px-3 py-2 text-xs text-slate-600 ring-1 ring-slate-200">
                            <flux:icon.document-text class="size-4 text-brand-600" />
                            File saat ini: {{ strtoupper(pathinfo($berkasLama, PATHINFO_EXTENSION)) }}
                            <a href="{{ asset('storage/'.$berkasLama) }}" target="_blank" class="font-bold text-brand-600 underline">Buka</a>
                        </p>
                    @endif
                    @if ($berkas)
                        <p class="mb-2 flex items-center gap-2 rounded-lg bg-brand-50 px-3 py-2 text-xs font-semibold text-brand-700">
                            <flux:icon.document-text class="size-4" /> {{ $berkas->getClientOriginalName() }}
                        </p>
                    @endif
                    <input type="file" wire:model="berkas" accept=".pdf,.doc,.docx,.xls,.xlsx"
                           class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-slate-100">
                    <p wire:loading wire:target="berkas" class="mt-1.5 text-xs font-semibold text-brand-600">Mengunggah...</p>
                </x-admin.field>

                <label class="flex items-center gap-3 text-sm font-semibold text-slate-700">
                    <input type="checkbox" wire:model="aktif" class="size-4 rounded border-slate-300 text-brand-600">
                    Tampilkan di website
                </label>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="tutup" class="adm-btn adm-btn-ghost">Batal</button>
                    <button type="submit" class="adm-btn adm-btn-primary" wire:loading.attr="disabled" wire:target="simpan,berkas">
                        <span wire:loading.remove wire:target="simpan">Simpan</span>
                        <span wire:loading wire:target="simpan">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>