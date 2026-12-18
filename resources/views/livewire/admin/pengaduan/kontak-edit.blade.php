<div>
    <x-admin.page-header title="Kontak Pengaduan"
        desc="Informasi kontak yang tampil di kartu pada halaman Pengaduan. Data ini terpisah dari Profil Perusahaan." />

    <form wire:submit="simpan" class="mt-6 max-w-3xl">
        <section class="space-y-5 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <x-admin.field label="Alamat" name="alamat">
                <textarea wire:model="alamat" rows="3" class="adm-input"></textarea>
            </x-admin.field>

            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.field label="Telepon" name="telepon" hint="Boleh lebih dari satu, pisahkan dengan koma.">
                    <input type="text" wire:model="telepon" class="adm-input">
                </x-admin.field>

                <x-admin.field label="Email" name="email">
                    <input type="email" wire:model="email" class="adm-input">
                </x-admin.field>
            </div>

            <x-admin.field label="WhatsApp layanan pengaduan" name="whatsapp"
                hint="Boleh ditulis 0812... atau 62812..., tautannya otomatis disesuaikan. Kartu WhatsApp hanya tampil jika kolom ini diisi.">
                <input type="text" wire:model="whatsapp" placeholder="0812xxxxxxxx" class="adm-input sm:max-w-sm">
            </x-admin.field>
        </section>

        <div class="mt-6 flex justify-end">
            <button type="submit" class="adm-btn adm-btn-primary" wire:loading.attr="disabled" wire:target="simpan">
                <span wire:loading.remove wire:target="simpan">Simpan Perubahan</span>
                <span wire:loading wire:target="simpan">Menyimpan...</span>
            </button>
        </div>
    </form>
</div>