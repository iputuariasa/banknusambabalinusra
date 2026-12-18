<div>
    <x-admin.page-header title="Sosial Media"
        desc="Ikon dan tautan akun sosial media yang tampil di header dan footer website.">
        <button type="button" wire:click="buat" class="adm-btn adm-btn-primary">
            <flux:icon.plus class="size-5" /> Tambah
        </button>
    </x-admin.page-header>

    <div class="mt-6 divide-y divide-slate-100 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
        @forelse ($items as $s)
            <div wire:key="sosmed-{{ $s->id }}" class="flex flex-wrap items-center gap-4 p-4 sm:px-6">
                <span class="flex size-11 shrink-0 items-center justify-center rounded-full {{ $s->aktif ? 'bg-brand-50 text-brand-600' : 'bg-slate-100 text-slate-400' }}">
                    <x-dynamic-component :component="$s->icon" class="size-5" />
                </span>

                <div class="min-w-0 flex-1 basis-48">
                    <p class="font-bold text-brand-900">{{ $s->label }}</p>
                    <p class="truncate text-xs text-slate-400">{{ $s->url }}</p>
                </div>

                <div class="flex items-center gap-2">
                    <x-admin.switch :on="$s->aktif" wire:click="toggleAktif({{ $s->id }})" aria-label="Aktifkan" />
                    <span class="w-16 text-xs font-semibold text-slate-500">{{ $s->aktif ? 'Aktif' : 'Nonaktif' }}</span>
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
                    <button type="button" wire:click="hapus({{ $s->id }})" wire:confirm="Hapus {{ $s->label }}?" title="Hapus"
                            class="flex size-9 items-center justify-center rounded-lg text-red-500 hover:bg-red-50">
                        <flux:icon.trash class="size-4" />
                    </button>
                </div>
            </div>
        @empty
            <div class="p-12 text-center text-sm text-slate-500">Belum ada data. Klik <strong>Tambah</strong> untuk mulai.</div>
        @endforelse
    </div>

    @if ($showForm)
        <div x-data @keydown.escape.window="$wire.tutup()"
             class="fixed inset-0 z-[55] flex items-end justify-center sm:items-center sm:p-6">
            <div class="absolute inset-0 bg-slate-900/50" wire:click="tutup"></div>

            <form wire:submit="simpan"
                  class="relative max-h-[92vh] w-full space-y-5 overflow-y-auto rounded-t-3xl bg-white p-6 shadow-2xl sm:max-w-md sm:rounded-3xl">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-extrabold text-brand-900">{{ $editId ? 'Ubah Sosial Media' : 'Tambah Sosial Media' }}</h3>
                    <button type="button" wire:click="tutup" class="text-slate-400 hover:text-slate-700" aria-label="Tutup">
                        <flux:icon.x-mark class="size-6" />
                    </button>
                </div>

                <x-admin.field label="Ikon" name="icon">
                    <select wire:model.live="icon" class="adm-input">
                        @foreach (\App\Livewire\Admin\Sosmed\Index::ICONS as $kode => $nama)
                            <option value="{{ $kode }}">{{ $nama }}</option>
                        @endforeach
                    </select>
                </x-admin.field>

                <x-admin.field label="Label" name="label">
                    <input type="text" wire:model="label" class="adm-input">
                </x-admin.field>

                <x-admin.field label="URL" name="url" hint="Contoh: https://instagram.com/namaakun atau https://wa.me/62812xxxxxxx">
                    <input type="url" wire:model="url" placeholder="https://..." class="adm-input">
                </x-admin.field>

                <label class="flex items-center gap-3 text-sm font-semibold text-slate-700">
                    <input type="checkbox" wire:model="aktif" class="size-4 rounded border-slate-300 text-brand-600">
                    Tampilkan di website
                </label>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="tutup" class="adm-btn adm-btn-ghost">Batal</button>
                    <button type="submit" class="adm-btn adm-btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    @endif
</div>