<div>
    <x-admin.page-header title="Format Nomor Register"
        desc="Atur bentuk nomor register yang tercetak pada formulir LPK. Perubahan hanya berlaku untuk pengaduan baru." />

    <form wire:submit="simpan" class="mt-6 grid gap-6 xl:grid-cols-3">

        <div class="space-y-6 xl:col-span-2">
            <section class="space-y-5 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h3 class="font-bold text-brand-900">Format Nomor</h3>

                <x-admin.field label="Format" name="format" hint="Susun dari kode di bawah, dipisah teks atau garis miring sesuka Anda.">
                    <input type="text" wire:model.live.debounce.250ms="format" class="adm-input font-mono">
                </x-admin.field>

                <div class="flex flex-wrap gap-2">
                    @foreach (['{no}', '{bulan}', '{bulan_romawi}', '{tahun}', '{tahun2}', '/', '-'] as $kode)
                        <button type="button" wire:click="sisip('{{ $kode }}')"
                                class="rounded-lg bg-slate-100 px-3 py-1.5 font-mono text-xs font-bold text-slate-700 transition hover:bg-brand-50 hover:text-brand-700">
                            {{ $kode }}
                        </button>
                    @endforeach
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <x-admin.field label="Jumlah digit nomor urut" name="digit" hint="3 digit menghasilkan 001, 002, dan seterusnya.">
                        <select wire:model.live="digit" class="adm-input">
                            @for ($i = 1; $i <= 8; $i++)
                                <option value="{{ $i }}">{{ $i }} digit</option>
                            @endfor
                        </select>
                    </x-admin.field>

                    <x-admin.field label="Nomor urut kembali ke 1" name="periodeReset">
                        <select wire:model.live="periodeReset" class="adm-input">
                            <option value="tahun">Setiap tahun baru</option>
                            <option value="bulan">Setiap bulan baru</option>
                            <option value="tidak">Tidak pernah (terus berlanjut)</option>
                        </select>
                    </x-admin.field>
                </div>
            </section>

            <section class="space-y-5 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h3 class="font-bold text-brand-900">Kop PDF</h3>

                <x-admin.field label="Nama perusahaan di PDF" name="namaPt">
                    <input type="text" wire:model="namaPt" class="adm-input">
                </x-admin.field>
            </section>
        </div>

        <div class="space-y-6">
            <section class="rounded-2xl bg-brand-900 p-6 text-white">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-white/60">Nomor berikutnya akan tampil seperti ini</p>
                <p class="mt-3 break-all text-2xl font-extrabold">{{ $contoh }}</p>
            </section>

            <section class="rounded-2xl bg-white p-6 text-sm shadow-sm ring-1 ring-slate-200">
                <h3 class="font-bold text-brand-900">Arti kode</h3>
                <dl class="mt-4 space-y-3 text-slate-600">
                    <div><dt class="font-mono font-bold text-brand-700">{no}</dt><dd>Nomor urut (wajib ada)</dd></div>
                    <div><dt class="font-mono font-bold text-brand-700">{bulan}</dt><dd>Bulan dua digit, contoh 12</dd></div>
                    <div><dt class="font-mono font-bold text-brand-700">{bulan_romawi}</dt><dd>Bulan angka Romawi, contoh XII</dd></div>
                    <div><dt class="font-mono font-bold text-brand-700">{tahun}</dt><dd>Tahun empat digit, contoh 2026</dd></div>
                    <div><dt class="font-mono font-bold text-brand-700">{tahun2}</dt><dd>Tahun dua digit, contoh 26</dd></div>
                </dl>
            </section>
        </div>

        <div class="xl:col-span-3">
            <button type="submit" class="adm-btn adm-btn-primary">Simpan Pengaturan</button>
        </div>
    </form>
</div>