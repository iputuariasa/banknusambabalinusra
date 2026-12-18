<div>
    <x-admin.page-header title="Penghargaan"
        desc="Penghargaan dan pencapaian yang tampil pada halaman Penghargaan di website.">
        <button type="button" wire:click="buat" class="adm-btn adm-btn-primary">
            <flux:icon.plus class="size-5" /> Tambah Penghargaan
        </button>
    </x-admin.page-header>

    <div class="mt-6 divide-y divide-slate-100 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
        @forelse ($items as $p)
            <div wire:key="penghargaan-{{ $p->id }}" class="flex flex-wrap items-center gap-4 p-4 sm:px-6">
                <div class="flex size-16 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-slate-50 ring-1 ring-slate-200">
                    @if ($p->gambar_url)
                        <img src="{{ $p->gambar_url }}" alt="{{ $p->judul }}" class="size-full object-contain p-1">
                    @else
                        <flux:icon.star class="size-6 text-slate-300" />
                    @endif
                </div>

                <div class="min-w-0 flex-1 basis-60">
                    <p class="font-bold text-brand-900">{{ $p->judul }}</p>
                    <p class="mt-0.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
                        <span class="rounded-full bg-brand-50 px-2.5 py-0.5 font-bold text-brand-700">{{ $p->tahun }}</span>
                        @if ($p->pemberi) <span>{{ $p->pemberi }}</span> @endif
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <x-admin.switch :on="$p->aktif" wire:click="toggleAktif({{ $p->id }})" aria-label="Aktifkan penghargaan" />
                    <span class="w-16 text-xs font-semibold text-slate-500">{{ $p->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                </div>

                <div class="flex gap-1">
                    <button type="button" wire:click="ubah({{ $p->id }})" title="Ubah"
                            class="flex size-9 items-center justify-center rounded-lg text-brand-600 hover:bg-brand-50">
                        <flux:icon.pencil-square class="size-4" />
                    </button>
                    <button type="button" wire:click="hapus({{ $p->id }})" wire:confirm="Hapus penghargaan ini? Gambarnya juga akan dihapus." title="Hapus"
                            class="flex size-9 items-center justify-center rounded-lg text-red-500 hover:bg-red-50">
                        <flux:icon.trash class="size-4" />
                    </button>
                </div>
            </div>
        @empty
            <div class="p-12 text-center text-sm text-slate-500">Belum ada penghargaan. Klik <strong>Tambah Penghargaan</strong> untuk mulai.</div>
        @endforelse
    </div>

    @if ($showForm)
        <div x-data @keydown.escape.window="$wire.tutup()"
             class="fixed inset-0 z-[55] flex items-end justify-center sm:items-center sm:p-6">
            <div class="absolute inset-0 bg-slate-900/50" wire:click="tutup"></div>

            <form wire:submit="simpan"
                  class="relative max-h-[92vh] w-full space-y-5 overflow-y-auto rounded-t-3xl bg-white p-6 shadow-2xl sm:max-w-xl sm:rounded-3xl">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-extrabold text-brand-900">{{ $editId ? 'Ubah Penghargaan' : 'Tambah Penghargaan' }}</h3>
                    <button type="button" wire:click="tutup" class="text-slate-400 hover:text-slate-700" aria-label="Tutup">
                        <flux:icon.x-mark class="size-6" />
                    </button>
                </div>

                <x-admin.field label="Judul penghargaan" name="judul">
                    <input type="text" wire:model="judul" class="adm-input">
                </x-admin.field>

                <div class="grid gap-5 sm:grid-cols-3">
                    <div class="sm:col-span-2">
                        <x-admin.field label="Pemberi penghargaan (opsional)" name="pemberi">
                            <input type="text" wire:model="pemberi" class="adm-input">
                        </x-admin.field>
                    </div>

                    <x-admin.field label="Tahun" name="tahun">
                        <select wire:model="tahun" class="adm-input">
                            @for ($t = now()->year + 1; $t >= 2000; $t--)
                                <option value="{{ $t }}">{{ $t }}</option>
                            @endfor
                        </select>
                    </x-admin.field>
                </div>

                <x-admin.field label="Deskripsi singkat (opsional)" name="deskripsi" hint="Maksimal 600 karakter.">
                    <textarea wire:model="deskripsi" rows="3" class="adm-input"></textarea>
                </x-admin.field>

                <x-admin.field label="Gambar (piagam atau trofi)" name="gambar" hint="JPG, PNG, atau WebP. Maksimal 4 MB.">
                    <div class="mb-3 flex h-40 items-center justify-center overflow-hidden rounded-xl bg-slate-50 p-3 ring-1 ring-slate-200">
                        @if ($gambar)
                            <img src="{{ $gambar->temporaryUrl() }}" alt="Pratinjau" class="max-h-full max-w-full object-contain">
                        @elseif ($gambarLama)
                            <img src="{{ asset('storage/'.$gambarLama) }}" alt="Gambar saat ini" class="max-h-full max-w-full object-contain">
                        @else
                            <span class="text-sm text-slate-400">Belum ada gambar</span>
                        @endif
                    </div>

                    <input type="file" wire:model="gambar" accept="image/png,image/jpeg,image/webp"
                           class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-slate-100">
                    <p wire:loading wire:target="gambar" class="mt-1.5 text-xs font-semibold text-brand-600">Mengunggah...</p>

                    @if ($gambarLama && ! $gambar)
                        <button type="button" wire:click="hapusGambar" wire:confirm="Hapus gambar penghargaan ini?"
                                class="mt-2 text-xs font-semibold text-red-500 hover:text-red-700">Hapus gambar</button>
                    @endif
                </x-admin.field>

                <label class="flex items-center gap-3 text-sm font-semibold text-slate-700">
                    <input type="checkbox" wire:model="aktif" class="size-4 rounded border-slate-300 text-brand-600">
                    Tampilkan di website
                </label>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="tutup" class="adm-btn adm-btn-ghost">Batal</button>
                    <button type="submit" class="adm-btn adm-btn-primary" wire:loading.attr="disabled" wire:target="simpan,gambar">Simpan</button>
                </div>
            </form>
        </div>
    @endif
</div>