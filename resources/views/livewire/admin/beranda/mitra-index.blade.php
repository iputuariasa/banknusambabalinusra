<div>
    <x-admin.page-header title="Mitra"
        desc="Perusahaan induk dan logo mitra yang tampil di halaman depan, di bawah bagian Langkah Pengajuan.">
        <button type="button" wire:click="buat" class="adm-btn adm-btn-primary">
            <flux:icon.plus class="size-5" /> Tambah Mitra
        </button>
    </x-admin.page-header>

    {{-- Perusahaan induk --}}
    <form wire:submit="simpanInduk" class="mt-6 space-y-5 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <div>
            <h2 class="text-base font-extrabold text-brand-900">Perusahaan Induk</h2>
            <p class="text-xs text-slate-500">Tampil sebagai “Member dari …” beserta logonya.</p>
        </div>

        <div class="grid gap-5 lg:grid-cols-2">
            <div class="space-y-5">
                <x-admin.field label="Nama perusahaan induk" name="indukNama">
                    <input type="text" wire:model="indukNama" placeholder="PT Sentra Modal Harmoni" class="adm-input">
                </x-admin.field>

                <x-admin.field label="Keterangan singkat (opsional)" name="indukDeskripsi" hint="Maksimal 300 karakter.">
                    <textarea wire:model="indukDeskripsi" rows="3" class="adm-input"></textarea>
                </x-admin.field>

                <x-admin.field label="Tautan (opsional)" name="indukTautan"
                    hint="Awali dengan / untuk halaman di website atau https:// untuk situs lain.">
                    <input type="text" wire:model="indukTautan" class="adm-input">
                </x-admin.field>
            </div>

            <x-admin.field label="Logo (opsional)" name="indukLogo"
                hint="PNG transparan, maksimal 2 MB. Bentuk melebar (horizontal) paling cocok.">
                <div class="mb-3 flex h-28 items-center justify-center rounded-xl bg-slate-50 p-3 ring-1 ring-slate-200">
                    @if ($indukLogo && $indukLogo->isPreviewable())
                        <img src="{{ $indukLogo->temporaryUrl() }}" alt="Pratinjau" class="max-h-full max-w-full object-contain">
                    @elseif ($indukLogoLama)
                        <img src="{{ asset('storage/'.$indukLogoLama) }}" alt="Logo saat ini" class="max-h-full max-w-full object-contain">
                    @else
                        <span class="text-sm text-slate-400">Belum ada logo</span>
                    @endif
                </div>

                <input type="file" wire:model="indukLogo" accept="image/png,image/jpeg,image/webp"
                       class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-slate-100">
                <p wire:loading wire:target="indukLogo" class="mt-1.5 text-xs font-semibold text-brand-600">Mengunggah...</p>

                @if ($indukLogoLama && ! $indukLogo)
                    <button type="button" wire:click="hapusIndukLogo" wire:confirm="Hapus logo ini?"
                            class="mt-2 text-xs font-semibold text-red-500 hover:text-red-700">Hapus logo</button>
                @endif
            </x-admin.field>
        </div>

        <div class="flex items-center justify-end gap-3">
            @if (session('induk_ok'))
                <span class="text-xs font-semibold text-green-600">{{ session('induk_ok') }}</span>
            @endif
            <button type="submit" class="adm-btn adm-btn-primary" wire:loading.attr="disabled" wire:target="simpanInduk,indukLogo">
                Simpan Perusahaan Induk
            </button>
        </div>
    </form>

    {{-- Daftar mitra --}}
    <h2 class="mt-8 text-base font-extrabold text-brand-900">Mitra Terbaik Kami</h2>

    <div class="mt-3 divide-y divide-slate-100 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
        @forelse ($items as $k)
            <div wire:key="mitra-{{ $k->id }}" class="flex flex-wrap items-center gap-4 p-4 sm:px-6">
                <span class="w-6 shrink-0 text-center text-sm font-extrabold text-slate-300">{{ $loop->iteration }}</span>

                <div class="flex size-14 shrink-0 items-center justify-center overflow-hidden rounded-full bg-slate-50 ring-1 ring-slate-200">
                    @if ($k->logo_url)
                        <img src="{{ $k->logo_url }}" alt="" class="size-full object-contain p-2">
                    @else
                        <flux:icon.photo class="size-6 text-slate-300" />
                    @endif
                </div>

                <div class="min-w-0 flex-1 basis-56">
                    <p class="font-bold text-brand-900">{{ $k->nama }}</p>
                    <p class="truncate text-xs text-slate-400">{{ $k->tautan ?: 'Tanpa tautan' }}</p>
                </div>

                <div class="flex items-center gap-2">
                    <x-admin.switch :on="$k->aktif" wire:click="toggleAktif({{ $k->id }})" aria-label="Aktifkan mitra" />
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
                    <button type="button" wire:click="hapus({{ $k->id }})" wire:confirm="Hapus {{ $k->nama }}?" title="Hapus"
                            class="flex size-9 items-center justify-center rounded-lg text-red-500 hover:bg-red-50">
                        <flux:icon.trash class="size-4" />
                    </button>
                </div>
            </div>
        @empty
            <div class="p-12 text-center text-sm text-slate-500">Belum ada mitra. Klik <strong>Tambah Mitra</strong> untuk mulai.</div>
        @endforelse
    </div>

    <p class="mt-4 text-xs text-slate-400">Urutan di sini menentukan urutan logo di website, dari kiri ke kanan lalu ke baris berikutnya. Logo PNG transparan berbentuk persegi paling rapi di dalam lingkaran.</p>

    @if ($showForm)
        <div x-data @keydown.escape.window="$wire.tutup()"
             class="fixed inset-0 z-[55] flex items-end justify-center sm:items-center sm:p-6">
            <div class="absolute inset-0 bg-slate-900/50" wire:click="tutup"></div>

            <form wire:submit="simpan"
                  class="relative max-h-[92vh] w-full space-y-5 overflow-y-auto rounded-t-3xl bg-white p-6 shadow-2xl sm:max-w-xl sm:rounded-3xl">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-extrabold text-brand-900">{{ $editId ? 'Ubah Mitra' : 'Tambah Mitra' }}</h3>
                    <button type="button" wire:click="tutup" class="text-slate-400 hover:text-slate-700" aria-label="Tutup">
                        <flux:icon.x-mark class="size-6" />
                    </button>
                </div>

                <x-admin.field label="Nama mitra" name="nama">
                    <input type="text" wire:model="nama" placeholder="Contoh: PT Contoh Mitra" class="adm-input">
                </x-admin.field>

                <x-admin.field label="Logo" name="logo"
                    hint="PNG transparan sekitar 256 × 256 px, maksimal 2 MB. Jika kosong, nama mitra yang ditampilkan.">
                    <div class="mb-3 flex h-28 items-center justify-center rounded-xl bg-slate-50 p-3 ring-1 ring-slate-200">
                        @if ($logo && $logo->isPreviewable())
                            <img src="{{ $logo->temporaryUrl() }}" alt="Pratinjau" class="max-h-full max-w-full object-contain">
                        @elseif ($logoLama)
                            <img src="{{ asset('storage/'.$logoLama) }}" alt="Logo saat ini" class="max-h-full max-w-full object-contain">
                        @else
                            <span class="text-sm text-slate-400">Belum ada logo</span>
                        @endif
                    </div>

                    <input type="file" wire:model="logo" accept="image/png,image/jpeg,image/webp"
                           class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-slate-100">
                    <p wire:loading wire:target="logo" class="mt-1.5 text-xs font-semibold text-brand-600">Mengunggah...</p>

                    @if ($logoLama && ! $logo)
                        <button type="button" wire:click="hapusLogo" wire:confirm="Hapus logo ini?"
                                class="mt-2 text-xs font-semibold text-red-500 hover:text-red-700">Hapus logo</button>
                    @endif
                </x-admin.field>

                <x-admin.field label="Tautan (opsional)" name="tautan"
                    hint="Awali dengan https:// untuk situs mitra, atau / untuk halaman di website. Kosongkan jika logo tidak perlu bisa diklik.">
                    <input type="text" wire:model="tautan" class="adm-input">
                </x-admin.field>

                <label class="flex items-center gap-3 text-sm font-semibold text-slate-700">
                    <input type="checkbox" wire:model="aktif" class="size-4 rounded border-slate-300 text-brand-600">
                    Tampilkan di website
                </label>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="tutup" class="adm-btn adm-btn-ghost">Batal</button>
                    <button type="submit" class="adm-btn adm-btn-primary" wire:loading.attr="disabled" wire:target="simpan,logo">Simpan</button>
                </div>
            </form>
        </div>
    @endif
</div>