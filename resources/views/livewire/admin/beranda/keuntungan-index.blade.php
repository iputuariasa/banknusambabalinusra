<div>
    <x-admin.page-header title="Keuntungan"
        desc="Kartu keuntungan yang tampil di halaman depan, di bawah bagian Produk Kami.">
        <button type="button" wire:click="buat" class="adm-btn adm-btn-primary">
            <flux:icon.plus class="size-5" /> Tambah Keuntungan
        </button>
    </x-admin.page-header>

    {{-- Judul bagian --}}
    <form wire:submit="simpanJudul" class="mt-6 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <x-admin.field label="Judul bagian" name="judulBagian"
            hint="Kosongkan untuk memakai judul bawaan: “Keuntungan yang Anda dapatkan jika bergabung bersama [nama perusahaan]”. Nama perusahaan otomatis diberi warna oranye.">
            <div class="flex flex-col gap-3 sm:flex-row">
                <input type="text" wire:model="judulBagian" class="adm-input">
                <button type="submit" class="adm-btn adm-btn-primary shrink-0">Simpan Judul</button>
            </div>
        </x-admin.field>
    </form>

    {{-- Daftar kartu --}}
    <div class="mt-6 divide-y divide-slate-100 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
        @forelse ($items as $k)
            <div wire:key="keuntungan-{{ $k->id }}" class="flex flex-wrap items-center gap-4 p-4 sm:px-6">
                <span class="w-6 shrink-0 text-center text-sm font-extrabold text-slate-300">{{ $loop->iteration }}</span>

                <div class="flex size-14 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-slate-50 ring-1 ring-slate-200">
                    @if ($k->gambar_url)
                        <img src="{{ $k->gambar_url }}" alt="" class="size-full object-contain p-1.5">
                    @else
                        <x-dynamic-component :component="'flux::icon.'.$k->ikon" class="size-6 text-brand-600" />
                    @endif
                </div>

                <div class="min-w-0 flex-1 basis-56">
                    <p class="font-bold text-brand-900">{{ $k->judul }}</p>
                    <p class="truncate text-xs text-slate-500">{{ $k->deskripsi ?: 'Tanpa deskripsi' }}</p>
                    @if ($k->tautan)
                        <p class="mt-0.5 truncate text-[11px] text-slate-400">{{ $k->tautan }}</p>
                    @endif
                </div>

                <div class="flex items-center gap-2">
                    <x-admin.switch :on="$k->aktif" wire:click="toggleAktif({{ $k->id }})" aria-label="Aktifkan keuntungan" />
                    <span class="w-16 text-xs font-semibold text-slate-500">{{ $k->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                </div>

                <div class="flex gap-1">
                    <button type="button" wire:click="naik({{ $k->id }})" title="Naikkan"
                            class="flex size-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100">
                        <flux:icon.arrow-up class="size-4" />
                    </button>
                    <button type="button" wire:click="turun({{ $k->id }})" title="Turunkan"
                            class="flex size-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100">
                        <flux:icon.arrow-down class="size-4" />
                    </button>
                    <button type="button" wire:click="ubah({{ $k->id }})" title="Ubah"
                            class="flex size-9 items-center justify-center rounded-lg text-brand-600 hover:bg-brand-50">
                        <flux:icon.pencil-square class="size-4" />
                    </button>
                    <button type="button" wire:click="hapus({{ $k->id }})" wire:confirm="Hapus {{ $k->judul }}?" title="Hapus"
                            class="flex size-9 items-center justify-center rounded-lg text-red-500 hover:bg-red-50">
                        <flux:icon.trash class="size-4" />
                    </button>
                </div>
            </div>
        @empty
            <div class="p-12 text-center text-sm text-slate-500">Belum ada keuntungan. Klik <strong>Tambah Keuntungan</strong> untuk mulai.</div>
        @endforelse
    </div>

    <p class="mt-4 text-xs text-slate-400">Urutan di sini menentukan urutan kartu di website. Kartu pertama tampil di kiri atas.</p>

    @if ($showForm)
        <div x-data @keydown.escape.window="$wire.tutup()"
             class="fixed inset-0 z-[55] flex items-end justify-center sm:items-center sm:p-6">
            <div class="absolute inset-0 bg-slate-900/50" wire:click="tutup"></div>

            <form wire:submit="simpan"
                  class="relative max-h-[92vh] w-full space-y-5 overflow-y-auto rounded-t-3xl bg-white p-6 shadow-2xl sm:max-w-xl sm:rounded-3xl">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-extrabold text-brand-900">{{ $editId ? 'Ubah Keuntungan' : 'Tambah Keuntungan' }}</h3>
                    <button type="button" wire:click="tutup" class="text-slate-400 hover:text-slate-700" aria-label="Tutup">
                        <flux:icon.x-mark class="size-6" />
                    </button>
                </div>

                <x-admin.field label="Judul" name="judul">
                    <input type="text" wire:model="judul" placeholder="Contoh: Banyak Hadiah" class="adm-input">
                </x-admin.field>

                <x-admin.field label="Deskripsi (opsional)" name="deskripsi" hint="Maksimal 300 karakter.">
                    <textarea wire:model="deskripsi" rows="3" class="adm-input"></textarea>
                </x-admin.field>

                <x-admin.field label="Gambar ilustrasi (opsional)" name="gambar"
                    hint="PNG transparan sekitar 256 × 256 px, maksimal 2 MB. Jika diunggah, gambar dipakai menggantikan ikon.">
                    <div class="mb-3 flex h-28 items-center justify-center rounded-xl bg-slate-50 p-3 ring-1 ring-slate-200">
                        @if ($gambar)
                            <img src="{{ $gambar->temporaryUrl() }}" alt="Pratinjau" class="max-h-full max-w-full object-contain">
                        @elseif ($gambarLama)
                            <img src="{{ asset('storage/'.$gambarLama) }}" alt="Gambar saat ini" class="max-h-full max-w-full object-contain">
                        @else
                            <span class="text-sm text-slate-400">Belum ada gambar, ikon di bawah yang dipakai</span>
                        @endif
                    </div>

                    <input type="file" wire:model="gambar" accept="image/png,image/jpeg,image/webp"
                           class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-slate-100">
                    <p wire:loading wire:target="gambar" class="mt-1.5 text-xs font-semibold text-brand-600">Mengunggah...</p>

                    @if ($gambarLama && ! $gambar)
                        <button type="button" wire:click="hapusGambar" wire:confirm="Hapus gambar ini?"
                                class="mt-2 text-xs font-semibold text-red-500 hover:text-red-700">Hapus gambar</button>
                    @endif
                </x-admin.field>

                <x-admin.field label="Ikon (dipakai jika tidak ada gambar)" name="ikon">
                    <div class="flex items-center gap-3">
                        <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                            <x-dynamic-component :component="'flux::icon.'.$ikon" class="size-6" />
                        </span>
                        <select wire:model.live="ikon" class="adm-input">
                            @foreach (\App\Livewire\Admin\Beranda\KeuntunganIndex::IKON as $kode => $nama)
                                <option value="{{ $kode }}">{{ $nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </x-admin.field>

                <x-admin.field label="Tautan (opsional)" name="tautan"
                    hint="Awali dengan / untuk halaman di website (contoh: /jaringan-kantor) atau https:// untuk situs lain. Kosongkan jika kartu tidak perlu bisa diklik.">
                    <input type="text" wire:model="tautan" class="adm-input">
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