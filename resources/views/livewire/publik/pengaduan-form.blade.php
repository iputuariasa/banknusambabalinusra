<div>
    @if ($terkirim)
        <div class="rounded-3xl bg-white p-8 text-center shadow-sm ring-1 ring-slate-200 sm:p-12">
            <span class="mx-auto flex size-16 items-center justify-center rounded-full bg-brand-50 text-brand-600">
                <flux:icon.check-circle class="size-9" />
            </span>
            <h3 class="mt-6 text-2xl font-extrabold text-brand-900">Pengaduan Anda telah kami terima</h3>
            <p class="mt-2 text-sm text-slate-500">Simpan nomor register berikut sebagai referensi.</p>

            <p class="mt-6 inline-block rounded-2xl bg-brand-900 px-8 py-4 text-xl font-extrabold tracking-wide text-white sm:text-2xl">
                {{ $nomorRegister }}
            </p>

            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ $unduhUrl }}" class="adm-btn adm-btn-primary">
                    <flux:icon.arrow-down-tray class="size-5" /> Unduh Formulir (PDF)
                </a>
                <button type="button" wire:click="ulang" class="adm-btn adm-btn-ghost">Kirim pengaduan lain</button>
            </div>

            <p class="mt-6 text-xs text-slate-400">Tautan unduhan berlaku selama 24 jam.</p>
        </div>
    @else
        <form wire:submit="kirim" class="space-y-6">

            {{-- Data konsumen --}}
            <section class="space-y-5 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200 sm:p-8">
                <h3 class="text-lg font-extrabold text-brand-900">Data Konsumen</h3>

                <div class="grid gap-5 sm:grid-cols-2">
                    <x-admin.field label="Nomor rekening *" name="nomor_rekening">
                        <input type="text" inputmode="numeric" wire:model="nomor_rekening" class="adm-input">
                    </x-admin.field>

                    <x-admin.field label="Nama sesuai rekening *" name="nama">
                        <input type="text" wire:model="nama" class="adm-input">
                    </x-admin.field>

                    <x-admin.field label="NIK *" name="nik" hint="16 digit sesuai KTP.">
                        <input type="text" inputmode="numeric" maxlength="16" wire:model="nik" class="adm-input">
                    </x-admin.field>

                    <x-admin.field label="Jenis transaksi *" name="jenis_transaksi">
                        <input type="text" list="daftar-transaksi" wire:model="jenis_transaksi" class="adm-input">
                        <datalist id="daftar-transaksi">
                            <option value="Tabungan"></option>
                            <option value="Deposito"></option>
                            <option value="Kredit"></option>
                            <option value="Lainnya"></option>
                        </datalist>
                    </x-admin.field>

                    <x-admin.field label="Tempat lahir *" name="tempat_lahir">
                        <input type="text" wire:model="tempat_lahir" class="adm-input">
                    </x-admin.field>

                    <x-admin.field label="Tanggal lahir *" name="tanggal_lahir">
                        <input type="date" wire:model="tanggal_lahir" class="adm-input">
                    </x-admin.field>
                </div>

                <x-admin.field label="Alamat *" name="alamat">
                    <textarea wire:model="alamat" rows="3" class="adm-input"></textarea>
                </x-admin.field>

                <div class="grid gap-5 sm:grid-cols-2">
                    <x-admin.field label="Tanggal pembukaan rekening" name="tanggal_buka_rekening" hint="Boleh dikosongkan jika lupa.">
                        <input type="date" wire:model="tanggal_buka_rekening" class="adm-input">
                    </x-admin.field>

                    <x-admin.field label="Nomor telepon / WhatsApp *" name="telepon" hint="Untuk menghubungi Anda terkait pengaduan.">
                        <input type="tel" wire:model="telepon" class="adm-input">
                    </x-admin.field>
                </div>

                <x-admin.field label="Email (opsional)" name="email">
                    <input type="email" wire:model="email" class="adm-input">
                </x-admin.field>
            </section>

            {{-- Permasalahan --}}
            <section class="space-y-5 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200 sm:p-8">
                <h3 class="text-lg font-extrabold text-brand-900">Permasalahan / Pengaduan</h3>

                <x-admin.field label="Uraikan permasalahan Anda *" name="isi" hint="Minimal 20 karakter. Sertakan waktu dan kronologi singkat kejadian.">
                    <textarea wire:model="isi" rows="6" class="adm-input"></textarea>
                </x-admin.field>
            </section>

            {{-- Tanda tangan --}}
            <section class="space-y-4 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200 sm:p-8">
                <h3 class="text-lg font-extrabold text-brand-900">Tanda Tangan Konsumen</h3>

                <div x-data="padTtd($wire)">
                    <div wire:ignore class="relative overflow-hidden rounded-xl border border-dashed border-slate-300 bg-slate-50">
                        <canvas x-ref="kanvas"
                                class="block h-44 w-full cursor-crosshair touch-none sm:h-52"
                                @pointerdown="mulai($event)" @pointermove="gerak($event)"
                                @pointerup="selesai()" @pointerleave="selesai()" @pointercancel="selesai()"></canvas>

                        <p x-show="kosong" class="pointer-events-none absolute inset-0 flex items-center justify-center text-sm text-slate-400">
                            Tanda tangan di sini (dengan jari atau mouse)
                        </p>

                        <button type="button" x-show="!kosong" x-cloak @click="hapus()"
                                class="absolute right-3 top-3 rounded-lg bg-white px-3 py-1.5 text-xs font-bold text-slate-600 shadow ring-1 ring-slate-200 hover:text-red-600">
                            Hapus
                        </button>
                    </div>
                    @error('tandaTangan') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                </div>

                <p class="text-xs text-slate-400">Kolom tanda tangan Pelaksana Layanan PK dan Kepala Layanan PK diisi oleh pihak bank.</p>
            </section>

            {{-- Persetujuan dan kirim --}}
            <section class="space-y-5 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200 sm:p-8">
                <div class="absolute -left-[9999px]" aria-hidden="true">
                    <input type="text" wire:model="website" tabindex="-1" autocomplete="off">
                </div>

                <div>
                    <label class="flex items-start gap-3 text-sm text-slate-600">
                        <input type="checkbox" wire:model="setuju" class="mt-0.5 size-4 shrink-0 rounded border-slate-300 text-brand-600">
                        <span>Saya menyatakan data yang saya isi adalah benar dan menyetujui data tersebut digunakan untuk memproses pengaduan ini.</span>
                    </label>
                    @error('setuju') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="adm-btn adm-btn-primary w-full sm:w-auto sm:px-10" wire:loading.attr="disabled" wire:target="kirim">
                    <span wire:loading.remove wire:target="kirim">Kirim Pengaduan</span>
                    <span wire:loading wire:target="kirim">Mengirim...</span>
                </button>
            </section>
        </form>
    @endif
</div>