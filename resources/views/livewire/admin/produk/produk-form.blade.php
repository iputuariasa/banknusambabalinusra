<div>
    <x-admin.page-header :title="$produkId ? 'Ubah Produk' : 'Tambah Produk'"
        desc="Logo tampil di kartu produk. Cover tampil besar di halaman detail produk.">
        <a href="{{ route('admin.produk.index') }}" class="adm-btn adm-btn-ghost">
            <flux:icon.arrow-left class="size-5" /> Kembali
        </a>
    </x-admin.page-header>

    <form wire:submit="simpan" class="mt-6">
        <div class="grid gap-6 xl:grid-cols-3">

            <div class="space-y-6 xl:col-span-2">
                <section class="space-y-5 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="font-bold text-brand-900">Informasi Produk</h3>

                    <x-admin.field label="Nama produk" name="nama">
                        <input type="text" wire:model="nama" placeholder="Contoh: Tabungan Nusamba" class="adm-input">
                    </x-admin.field>

                    <x-admin.field label="Kategori" name="kategori_produk_id">
                        <select wire:model="kategori_produk_id" class="adm-input">
                            @foreach ($kategoris as $k)
                                <option value="{{ $k->id }}">{{ $k->nama }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                </section>

                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <x-admin.field label="Deskripsi produk" name="deskripsi"
                        hint="Gunakan tombol gambar di toolbar untuk menyisipkan foto. Gambar yang ditempel (paste) tidak akan tersimpan.">
                        <div wire:ignore x-data x-init="bukaEditor($el, $wire, 'deskripsi')"
                             data-unggah="{{ route('admin.unggah-gambar') }}">
                            <div data-editor></div>
                        </div>
                    </x-admin.field>
                </section>
            </div>

            <div class="space-y-6">
                <section class="space-y-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="font-bold text-brand-900">Status</h3>
                    <label class="flex items-center gap-3 text-sm font-semibold text-slate-700">
                        <input type="checkbox" wire:model="aktif" class="size-4 rounded border-slate-300 text-brand-600">
                        Tampilkan di website
                    </label>
                </section>

                <section class="space-y-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-brand-900">Logo</h3>
                        @if ($logoSaatIni && ! $logoBaru)
                            <button type="button" wire:click="hapusLogo" wire:confirm="Hapus logo produk ini?"
                                    class="text-xs font-semibold text-red-500 hover:text-red-700">Hapus</button>
                        @endif
                    </div>

                    <div class="flex h-32 items-center justify-center rounded-xl bg-slate-50 p-3 ring-1 ring-slate-200">
                        @if ($logoBaru)
                            <img src="{{ $logoBaru->temporaryUrl() }}" alt="Pratinjau logo" class="max-h-full max-w-full object-contain">
                        @elseif ($logoSaatIni)
                            <img src="{{ asset('storage/'.$logoSaatIni) }}" alt="Logo saat ini" class="max-h-full max-w-full object-contain">
                        @else
                            <span class="text-sm text-slate-400">Belum ada logo</span>
                        @endif
                    </div>

                    <x-admin.field label="Unggah logo" name="logoBaru" hint="PNG, JPG, atau WebP. Maks. 2 MB.">
                        <input type="file" wire:model="logoBaru" accept="image/png,image/jpeg,image/webp"
                               class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-slate-100">
                    </x-admin.field>
                    <p wire:loading wire:target="logoBaru" class="text-xs font-semibold text-brand-600">Mengunggah...</p>
                </section>

                <section class="space-y-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-brand-900">Cover</h3>
                        @if ($coverSaatIni && ! $coverBaru)
                            <button type="button" wire:click="hapusCover" wire:confirm="Hapus cover produk ini?"
                                    class="text-xs font-semibold text-red-500 hover:text-red-700">Hapus</button>
                        @endif
                    </div>

                    <div class="aspect-[16/8] overflow-hidden rounded-xl bg-slate-50 ring-1 ring-slate-200">
                        @if ($coverBaru)
                            <img src="{{ $coverBaru->temporaryUrl() }}" alt="Pratinjau cover" class="size-full object-cover">
                        @elseif ($coverSaatIni)
                            <img src="{{ asset('storage/'.$coverSaatIni) }}" alt="Cover saat ini" class="size-full object-cover">
                        @else
                            <div class="flex size-full items-center justify-center text-sm text-slate-400">Belum ada cover</div>
                        @endif
                    </div>

                    <x-admin.field label="Unggah cover" name="coverBaru" hint="Rasio lebar (misalnya 1600 × 800 px). Maks. 4 MB.">
                        <input type="file" wire:model="coverBaru" accept="image/png,image/jpeg,image/webp"
                               class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-slate-100">
                    </x-admin.field>
                    <p wire:loading wire:target="coverBaru" class="text-xs font-semibold text-brand-600">Mengunggah...</p>
                </section>
            </div>
        </div>

        <div class="sticky bottom-0 -mx-4 mt-6 flex justify-end gap-2 border-t border-slate-200 bg-white/90 px-4 py-4 backdrop-blur sm:-mx-6 sm:px-6 lg:-mx-8 lg:px-8">
            <a href="{{ route('admin.produk.index') }}" class="adm-btn adm-btn-ghost">Batal</a>
            <button type="submit" class="adm-btn adm-btn-primary" wire:loading.attr="disabled" wire:target="simpan,logoBaru,coverBaru">
                <span wire:loading.remove wire:target="simpan">Simpan Produk</span>
                <span wire:loading wire:target="simpan">Menyimpan...</span>
            </button>
        </div>
    </form>
</div>