<div>
    <x-admin.page-header :title="$cabangId ? 'Ubah Kantor' : 'Tambah Kantor'"
        desc="Pin di peta menentukan posisi kantor pada halaman Jaringan Kantor.">
        <a href="{{ route('admin.cabang.index') }}" class="adm-btn adm-btn-ghost">
            <flux:icon.arrow-left class="size-5" /> Kembali
        </a>
    </x-admin.page-header>

    <form wire:submit="simpan" class="mt-6">
        <div class="grid gap-6 xl:grid-cols-3">

            <div class="space-y-6 xl:col-span-2">
                <section class="space-y-5 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="font-bold text-brand-900">Informasi Kantor</h3>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-admin.field label="Jenis kantor" name="jenis">
                            <select wire:model="jenis" class="adm-input">
                                @foreach (\App\Models\Cabang::JENIS as $kode => $label)
                                    <option value="{{ $kode }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </x-admin.field>

                        <x-admin.field label="Nama kantor" name="nama">
                            <input type="text" wire:model="nama" placeholder="Contoh: Kantor Cabang Denpasar" class="adm-input">
                        </x-admin.field>
                    </div>

                    <x-admin.field label="Alamat" name="alamat">
                        <textarea wire:model="alamat" rows="3" class="adm-input"></textarea>
                    </x-admin.field>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-admin.field label="Telepon" name="telepon" hint="Boleh lebih dari satu, pisahkan dengan koma.">
                            <input type="text" wire:model="telepon" class="adm-input">
                        </x-admin.field>

                        <x-admin.field label="Jam operasional (opsional)" name="jam_operasional">
                            <input type="text" wire:model="jam_operasional" placeholder="Senin - Jumat (08.00 - 17.00 WITA)" class="adm-input">
                        </x-admin.field>
                    </div>
                </section>

                <section class="space-y-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="font-bold text-brand-900">Lokasi di Peta</h3>

                    <div x-data="pemilihLokasi($wire)" class="space-y-4">
                        <div class="flex gap-2">
                            <input type="text" x-model="cari" @keydown.enter.prevent="cariAlamat()"
                                   placeholder="Cari alamat atau nama tempat, lalu tekan Enter" class="adm-input">
                            <button type="button" @click="cariAlamat()" :disabled="mencari" class="adm-btn adm-btn-ghost shrink-0">
                                <span x-show="!mencari">Cari</span>
                                <span x-show="mencari" x-cloak>Mencari...</span>
                            </button>
                        </div>
                        <p x-show="pesanCari" x-cloak x-text="pesanCari" class="text-xs font-medium text-red-600"></p>

                        <div wire:ignore class="peta-kantor isolate overflow-hidden rounded-xl ring-1 ring-slate-200">
                            <div x-ref="peta" class="h-80 bg-slate-100 sm:h-96"></div>
                        </div>
                        <p class="text-xs text-slate-400">Klik di peta atau geser pin untuk menentukan lokasi yang tepat.</p>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-admin.field label="Latitude" name="latitude">
                                <input type="text" wire:model="latitude" @change="geser()" placeholder="-8.6500000" class="adm-input">
                            </x-admin.field>
                            <x-admin.field label="Longitude" name="longitude">
                                <input type="text" wire:model="longitude" @change="geser()" placeholder="115.2000000" class="adm-input">
                            </x-admin.field>
                        </div>
                    </div>
                </section>
            </div>

            <div>
                <section class="space-y-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="font-bold text-brand-900">Status</h3>
                    <label class="flex items-center gap-3 text-sm font-semibold text-slate-700">
                        <input type="checkbox" wire:model="aktif" class="size-4 rounded border-slate-300 text-brand-600">
                        Tampilkan di website
                    </label>
                    <p class="text-xs text-slate-400">Kantor tanpa pin tetap tampil sebagai kartu, tapi tidak muncul di peta.</p>
                </section>
            </div>
        </div>

        <div class="sticky bottom-0 -mx-4 mt-6 flex justify-end gap-2 border-t border-slate-200 bg-white/90 px-4 py-4 backdrop-blur sm:-mx-6 sm:px-6 lg:-mx-8 lg:px-8">
            <a href="{{ route('admin.cabang.index') }}" class="adm-btn adm-btn-ghost">Batal</a>
            <button type="submit" class="adm-btn adm-btn-primary" wire:loading.attr="disabled" wire:target="simpan">
                <span wire:loading.remove wire:target="simpan">Simpan Kantor</span>
                <span wire:loading wire:target="simpan">Menyimpan...</span>
            </button>
        </div>
    </form>
</div>