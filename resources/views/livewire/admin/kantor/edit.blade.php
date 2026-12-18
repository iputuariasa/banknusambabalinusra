<div>
    <x-admin.page-header title="Profil Perusahaan"
        desc="Data ini tampil di header, footer, dan halaman publik website." />

    <form wire:submit="simpan" class="mt-6">
        <div class="grid gap-6 xl:grid-cols-3">

            <div class="space-y-6 xl:col-span-2">

                {{-- Identitas --}}
                <section class="space-y-5 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="font-bold text-brand-900">Identitas</h3>

                    <x-admin.field label="Nama perusahaan" name="nama_perusahaan">
                        <input type="text" wire:model="nama_perusahaan" class="adm-input">
                    </x-admin.field>

                    <x-admin.field label="Deskripsi footer" name="deskripsi_footer" hint="Teks singkat yang tampil di footer website.">
                        <textarea wire:model="deskripsi_footer" rows="3" class="adm-input"></textarea>
                    </x-admin.field>
                </section>

                {{-- Kontak --}}
                <section class="space-y-5 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="font-bold text-brand-900">Kontak dan Lokasi</h3>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-admin.field label="Telepon" name="telepon" hint="Boleh lebih dari satu, pisahkan dengan koma.">
                            <input type="text" wire:model="telepon" class="adm-input">
                        </x-admin.field>

                        <x-admin.field label="WhatsApp" name="whatsapp" hint="Format internasional, contoh: 62812xxxxxxx">
                            <input type="text" wire:model="whatsapp" class="adm-input">
                        </x-admin.field>

                        <x-admin.field label="Email" name="email">
                            <input type="email" wire:model="email" class="adm-input">
                        </x-admin.field>

                        <x-admin.field label="Jam operasional" name="jam_operasional">
                            <input type="text" wire:model="jam_operasional" class="adm-input">
                        </x-admin.field>
                    </div>

                    <x-admin.field label="Alamat" name="alamat">
                        <textarea wire:model="alamat" rows="3" class="adm-input"></textarea>
                    </x-admin.field>

                    <x-admin.field label="Tautan Google Maps" name="google_maps_url">
                        <input type="url" wire:model="google_maps_url" placeholder="https://maps.google.com/..." class="adm-input">
                    </x-admin.field>
                </section>

                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <x-admin.field label="Deskripsi (halaman Tentang Kami)" name="deskripsi"
                        hint="Tulis sejarah, visi, misi, dan informasi lain di sini. Gunakan tombol gambar di toolbar untuk menyisipkan foto, dan tombol tabel untuk tabel.">
                        <div wire:ignore x-data x-init="bukaEditor($el, $wire, 'deskripsi')"
                            data-unggah="{{ route('admin.unggah-gambar') }}">
                            <div data-editor></div>
                        </div>
                    </x-admin.field>
                </section>
            </div>

            {{-- Logo --}}
            <div>
                <section class="space-y-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 xl:sticky xl:top-24">
                    <h3 class="font-bold text-brand-900">Logo</h3>

                    <div class="flex h-36 items-center justify-center rounded-xl bg-slate-50 p-4 ring-1 ring-slate-200">
                        @if ($logoBaru)
                            <img src="{{ $logoBaru->temporaryUrl() }}" alt="Pratinjau logo" class="max-h-full max-w-full object-contain">
                        @elseif ($logoSaatIni)
                            <img src="{{ asset('storage/'.$logoSaatIni) }}" alt="Logo saat ini" class="max-h-full max-w-full object-contain">
                        @else
                            <span class="text-sm text-slate-400">Belum ada logo</span>
                        @endif
                    </div>

                    <x-admin.field label="Ganti logo" name="logoBaru" hint="PNG, JPG, atau WebP. Maksimal 2 MB. Latar transparan lebih baik.">
                        <input type="file" wire:model="logoBaru" accept="image/png,image/jpeg,image/webp"
                               class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-slate-100">
                    </x-admin.field>
                    <p wire:loading wire:target="logoBaru" class="text-xs font-semibold text-brand-600">Mengunggah...</p>
                </section>
            </div>
        </div>

        <div class="sticky bottom-0 -mx-4 mt-6 flex justify-end border-t border-slate-200 bg-white/90 px-4 py-4 backdrop-blur sm:-mx-6 sm:px-6 lg:-mx-8 lg:px-8">
            <button type="submit" class="adm-btn adm-btn-primary" wire:loading.attr="disabled" wire:target="simpan,logoBaru">
                <span wire:loading.remove wire:target="simpan">Simpan Perubahan</span>
                <span wire:loading wire:target="simpan">Menyimpan...</span>
            </button>
        </div>
    </form>
</div>