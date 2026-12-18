<div>
    <x-admin.page-header title="Slider Beranda"
        desc="Banner yang tampil di bagian atas halaman depan. Ukuran ideal 1920 × 650 px.">
        <button type="button" wire:click="buat" class="adm-btn adm-btn-primary">
            <flux:icon.plus class="size-5" /> Tambah Slider
        </button>
    </x-admin.page-header>

    <div class="mt-6 grid gap-5 sm:grid-cols-2 2xl:grid-cols-3">
        @forelse ($sliders as $s)
            <div wire:key="slider-{{ $s->id }}" class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
                <div class="relative aspect-[3/1] bg-slate-100">
                    <img src="{{ $s->gambar_url }}" alt="{{ $s->judul }}"
                         class="size-full object-cover {{ $s->aktif ? '' : 'opacity-40 grayscale' }}">
                    <span class="absolute left-3 top-3 rounded-full bg-black/60 px-2.5 py-1 text-xs font-bold text-white">
                        #{{ $loop->iteration }}
                    </span>
                    @unless ($s->aktif)
                        <span class="absolute right-3 top-3 rounded-full bg-white px-2.5 py-1 text-xs font-bold text-slate-600">Nonaktif</span>
                    @endunless
                </div>

                <div class="p-4">
                    <p class="truncate font-bold text-brand-900">{{ $s->judul ?: 'Tanpa judul' }}</p>
                    <p class="truncate text-xs text-slate-400">{{ $s->url ?: 'Tanpa tautan' }}</p>

                    <div class="mt-4 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <x-admin.switch :on="$s->aktif" wire:click="toggleAktif({{ $s->id }})" aria-label="Aktifkan slider" />
                            <span class="text-xs font-semibold text-slate-500">{{ $s->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                        </div>

                        <div class="flex gap-1">
                            <button type="button" wire:click="naik({{ $s->id }})" title="Naikkan"
                                    class="flex size-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100">
                                <flux:icon.arrow-up class="size-4" />
                            </button>
                            <button type="button" wire:click="turun({{ $s->id }})" title="Turunkan"
                                    class="flex size-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100">
                                <flux:icon.arrow-down class="size-4" />
                            </button>
                            <button type="button" wire:click="ubah({{ $s->id }})" title="Ubah"
                                    class="flex size-9 items-center justify-center rounded-lg text-brand-600 hover:bg-brand-50">
                                <flux:icon.pencil-square class="size-4" />
                            </button>
                            <button type="button" wire:click="hapus({{ $s->id }})" wire:confirm="Hapus slider ini? Gambarnya juga akan dihapus."
                                    title="Hapus" class="flex size-9 items-center justify-center rounded-lg text-red-500 hover:bg-red-50">
                                <flux:icon.trash class="size-4" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="rounded-2xl border-2 border-dashed border-slate-300 p-12 text-center text-sm text-slate-500 sm:col-span-2 2xl:col-span-3">
                Belum ada slider. Klik <strong>Tambah Slider</strong> untuk mulai.
            </div>
        @endforelse
    </div>

    {{-- Form tambah / ubah --}}
    @if ($showForm)
        <div x-data @keydown.escape.window="$wire.tutup()"
             class="fixed inset-0 z-[55] flex items-end justify-center sm:items-center sm:p-6">
            <div class="absolute inset-0 bg-slate-900/50" wire:click="tutup"></div>

            <form wire:submit="simpan"
                  class="relative max-h-[92vh] w-full space-y-5 overflow-y-auto rounded-t-3xl bg-white p-6 shadow-2xl sm:max-w-lg sm:rounded-3xl">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-extrabold text-brand-900">{{ $editId ? 'Ubah Slider' : 'Tambah Slider' }}</h3>
                    <button type="button" wire:click="tutup" class="text-slate-400 hover:text-slate-700" aria-label="Tutup">
                        <flux:icon.x-mark class="size-6" />
                    </button>
                </div>

                <x-admin.field label="Gambar" name="gambar" hint="JPG, PNG, atau WebP. Ukuran ideal 1920 × 650 px, maksimal 4 MB.">
                    <div class="mb-3 aspect-[3/1] overflow-hidden rounded-xl bg-slate-100 ring-1 ring-slate-200">
                        @if ($gambar)
                            <img src="{{ $gambar->temporaryUrl() }}" alt="Pratinjau" class="size-full object-cover">
                        @elseif ($gambarLama)
                            <img src="{{ $gambarLama }}" alt="Gambar saat ini" class="size-full object-cover">
                        @else
                            <div class="flex size-full items-center justify-center text-sm text-slate-400">Belum ada gambar</div>
                        @endif
                    </div>
                    <input type="file" wire:model="gambar" accept="image/png,image/jpeg,image/webp"
                           class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-slate-100">
                    <p wire:loading wire:target="gambar" class="mt-1.5 text-xs font-semibold text-brand-600">Mengunggah...</p>
                </x-admin.field>

                <x-admin.field label="Judul (opsional)" name="judul" hint="Tidak tampil di gambar, dipakai sebagai teks alternatif.">
                    <input type="text" wire:model="judul" class="adm-input">
                </x-admin.field>

                <x-admin.field label="Tautan (opsional)" name="url" hint="Halaman yang dibuka saat slider diklik.">
                    <input type="text" wire:model="url" placeholder="https://..." class="adm-input">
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