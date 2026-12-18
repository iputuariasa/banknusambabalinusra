<div>
    <x-admin.page-header title="Galeri"
        desc="Album foto kegiatan yang tampil di halaman Galeri, diurutkan dari tanggal terbaru.">
        <button type="button" wire:click="buat" class="adm-btn adm-btn-primary">
            <flux:icon.plus class="size-5" /> Tambah Album
        </button>
    </x-admin.page-header>

    {{-- Daftar album --}}
    <div class="mt-6 divide-y divide-slate-100 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
        @forelse ($items as $g)
            <div wire:key="galeri-{{ $g->id }}" class="flex flex-wrap items-center gap-4 p-4 sm:px-6">
                <div class="flex size-16 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-slate-50 ring-1 ring-slate-200">
                    @if ($g->fotos->first())
                        <img src="{{ $g->fotos->first()->url }}" alt="" class="size-full object-cover">
                    @else
                        <flux:icon.photo class="size-6 text-slate-300" />
                    @endif
                </div>

                <div class="min-w-0 flex-1 basis-56">
                    <p class="font-bold text-brand-900">{{ $g->judul }}</p>
                    <p class="truncate text-xs text-slate-500">
                        {{ $g->tanggal->translatedFormat('d F Y') }}@if ($g->lokasi) · {{ $g->lokasi }} @endif
                    </p>
                    <p class="mt-0.5 text-[11px] font-semibold text-brand-600">{{ $g->fotos->count() }} foto</p>
                </div>

                <div class="flex items-center gap-2">
                    <x-admin.switch :on="$g->aktif" wire:click="toggleAktif({{ $g->id }})" aria-label="Aktifkan album" />
                    <span class="w-16 text-xs font-semibold text-slate-500">{{ $g->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                </div>

                <div class="flex gap-1">
                    <button type="button" wire:click="ubah({{ $g->id }})" title="Ubah"
                            class="flex size-9 items-center justify-center rounded-lg text-brand-600 hover:bg-brand-50">
                        <flux:icon.pencil-square class="size-4" />
                    </button>
                    <button type="button" wire:click="hapus({{ $g->id }})" wire:confirm="Hapus album {{ $g->judul }} beserta semua fotonya?" title="Hapus"
                            class="flex size-9 items-center justify-center rounded-lg text-red-500 hover:bg-red-50">
                        <flux:icon.trash class="size-4" />
                    </button>
                </div>
            </div>
        @empty
            <div class="p-12 text-center text-sm text-slate-500">Belum ada album. Klik <strong>Tambah Album</strong> untuk mulai.</div>
        @endforelse
    </div>

    @if ($showForm)
        <div x-data @keydown.escape.window="$wire.tutup()"
             class="fixed inset-0 z-[55] flex items-end justify-center sm:items-center sm:p-6">
            <div class="absolute inset-0 bg-slate-900/50" wire:click="tutup"></div>

            <form wire:submit="simpan"
                  class="relative max-h-[92vh] w-full space-y-5 overflow-y-auto rounded-t-3xl bg-white p-6 shadow-2xl sm:max-w-2xl sm:rounded-3xl">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-extrabold text-brand-900">{{ $editId ? 'Ubah Album' : 'Tambah Album' }}</h3>
                    <button type="button" wire:click="tutup" class="text-slate-400 hover:text-slate-700" aria-label="Tutup">
                        <flux:icon.x-mark class="size-6" />
                    </button>
                </div>

                <x-admin.field label="Judul album" name="judul">
                    <input type="text" wire:model="judul" placeholder="Contoh: Gathering Karyawan" class="adm-input">
                </x-admin.field>

                <div class="grid gap-5 sm:grid-cols-2">
                    <x-admin.field label="Tanggal kegiatan" name="tanggal">
                        <input type="date" wire:model="tanggal" class="adm-input">
                    </x-admin.field>

                    <x-admin.field label="Lokasi (opsional)" name="lokasi">
                        <input type="text" wire:model="lokasi" placeholder="Contoh: Badung, Bali" class="adm-input">
                    </x-admin.field>
                </div>

                <x-admin.field label="Deskripsi (opsional)" name="deskripsi" hint="Maksimal 1000 karakter.">
                    <textarea wire:model="deskripsi" rows="3" class="adm-input"></textarea>
                </x-admin.field>

                {{-- Foto yang sudah ada --}}
                @if ($fotosEdit->isNotEmpty())
                    <div>
                        <p class="mb-2 text-sm font-semibold text-slate-700">Foto di album ({{ $fotosEdit->count() }})</p>
                        <div class="grid grid-cols-3 gap-3 sm:grid-cols-4">
                            @foreach ($fotosEdit as $f)
                                <div wire:key="foto-{{ $f->id }}" class="group relative aspect-square overflow-hidden rounded-xl ring-1 ring-slate-200">
                                    <img src="{{ $f->url }}" alt="" class="size-full object-cover">

                                    @if ($loop->first)
                                        <span class="absolute left-1.5 top-1.5 rounded-full bg-accent-500 px-2 py-0.5 text-[10px] font-extrabold text-white">Sampul</span>
                                    @endif

                                    <div class="absolute inset-x-0 bottom-0 flex justify-between gap-1 bg-gradient-to-t from-slate-900/70 p-1.5 opacity-100 sm:opacity-0 sm:transition sm:group-hover:opacity-100">
                                        @unless ($loop->first)
                                            <button type="button" wire:click="jadikanSampul({{ $f->id }})"
                                                    class="rounded-md bg-white/90 px-2 py-1 text-[10px] font-bold text-brand-700 hover:bg-white">
                                                Jadikan sampul
                                            </button>
                                        @else
                                            <span></span>
                                        @endunless
                                        <button type="button" wire:click="hapusFoto({{ $f->id }})" wire:confirm="Hapus foto ini?" title="Hapus foto"
                                                class="flex size-6 items-center justify-center rounded-md bg-white/90 text-red-500 hover:bg-white">
                                            <flux:icon.trash class="size-3.5" />
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Unggah foto baru --}}
                <x-admin.field label="{{ $editId ? 'Tambah foto' : 'Foto' }}" name="fotoBaru"
                    hint="JPG, PNG, atau WEBP, maksimal 4 MB per foto dan 20 foto sekali simpan. Foto pertama menjadi sampul album. Memilih ulang akan mengganti pilihan sebelumnya, dan foto baru tersimpan setelah klik Simpan.">
                    <input type="file" wire:model="fotoBaru" multiple accept="image/png,image/jpeg,image/webp"
                           class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-slate-100">
                    <p wire:loading wire:target="fotoBaru" class="mt-1.5 text-xs font-semibold text-brand-600">Mengunggah...</p>

                    @error('fotoBaru') <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                    @error('fotoBaru.*') <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror

                    @if (count($fotoBaru))
                        <div class="mt-3 grid grid-cols-4 gap-2 sm:grid-cols-5">
                            @foreach ($fotoBaru as $i => $f)
                                @if ($f->isPreviewable())
                                    <img wire:key="baru-{{ $i }}" src="{{ $f->temporaryUrl() }}" alt=""
                                         class="aspect-square rounded-lg object-cover ring-1 ring-slate-200">
                                @endif
                            @endforeach
                        </div>
                        <p class="mt-1.5 text-xs text-slate-500">{{ count($fotoBaru) }} foto siap disimpan.</p>
                    @endif
                </x-admin.field>

                <label class="flex items-center gap-3 text-sm font-semibold text-slate-700">
                    <input type="checkbox" wire:model="aktif" class="size-4 rounded border-slate-300 text-brand-600">
                    Tampilkan di website
                </label>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="tutup" class="adm-btn adm-btn-ghost">Batal</button>
                    <button type="submit" class="adm-btn adm-btn-primary" wire:loading.attr="disabled" wire:target="simpan,fotoBaru">Simpan</button>
                </div>
            </form>
        </div>
    @endif
</div>