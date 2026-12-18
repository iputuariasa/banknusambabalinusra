@php
    $warnaStatus = [
        'baru'     => 'bg-amber-50 text-amber-700',
        'diproses' => 'bg-brand-50 text-brand-700',
        'selesai'  => 'bg-emerald-50 text-emerald-700',
    ];
@endphp

<div>
    <x-admin.page-header title="Pengaduan Konsumen"
        desc="Formulir LPK yang dikirim konsumen dari halaman Pengaduan." />

    <div class="mt-6 flex flex-col gap-3 sm:flex-row">
        <input type="search" wire:model.live.debounce.300ms="cari" placeholder="Cari nomor register, nama, atau nomor rekening..." class="adm-input sm:max-w-sm">
        <select wire:model.live="filterStatus" class="adm-input sm:max-w-[200px]">
            <option value="">Semua status</option>
            @foreach (\App\Models\Pengaduan::STATUS as $kode => $label)
                <option value="{{ $kode }}">{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="mt-4 divide-y divide-slate-100 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
        @forelse ($daftar as $p)
            <div wire:key="pengaduan-{{ $p->id }}" class="flex flex-wrap items-center gap-4 p-4 sm:px-6">
                <div class="min-w-0 flex-1 basis-64">
                    <p class="font-bold text-brand-900">{{ $p->nomor_register }}</p>
                    <p class="mt-0.5 text-sm text-slate-600">{{ $p->nama }}</p>
                    <p class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-400">
                        <span>{{ $p->jenis_transaksi }}</span>
                        <span>{{ $p->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</span>
                    </p>
                </div>

                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $warnaStatus[$p->status] ?? 'bg-slate-100 text-slate-600' }}">
                    {{ $p->status_label }}
                </span>

                <div class="flex gap-1">
                    <button type="button" wire:click="lihat({{ $p->id }})" title="Lihat detail"
                            class="flex size-9 items-center justify-center rounded-lg text-brand-600 hover:bg-brand-50">
                        <flux:icon.eye class="size-4" />
                    </button>
                    <a href="{{ route('admin.pengaduan.pdf', $p->id) }}" title="Unduh PDF"
                       class="flex size-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100">
                        <flux:icon.arrow-down-tray class="size-4" />
                    </a>
                    <button type="button" wire:click="hapus({{ $p->id }})" wire:confirm="Hapus pengaduan {{ $p->nomor_register }}? Tindakan ini tidak bisa dibatalkan." title="Hapus"
                            class="flex size-9 items-center justify-center rounded-lg text-red-500 hover:bg-red-50">
                        <flux:icon.trash class="size-4" />
                    </button>
                </div>
            </div>
        @empty
            <div class="p-12 text-center text-sm text-slate-500">Belum ada pengaduan masuk.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $daftar->links() }}</div>

    {{-- Detail --}}
    @if ($detail)
        <div x-data @keydown.escape.window="$wire.tutup()"
             class="fixed inset-0 z-[55] flex items-end justify-center sm:items-center sm:p-6">
            <div class="absolute inset-0 bg-slate-900/50" wire:click="tutup"></div>

            <div class="relative max-h-[92vh] w-full overflow-y-auto rounded-t-3xl bg-white p-6 shadow-2xl sm:max-w-2xl sm:rounded-3xl">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-accent-600">Nomor Register</p>
                        <h3 class="mt-1 text-xl font-extrabold text-brand-900">{{ $detail->nomor_register }}</h3>
                    </div>
                    <button type="button" wire:click="tutup" class="text-slate-400 hover:text-slate-700" aria-label="Tutup">
                        <flux:icon.x-mark class="size-6" />
                    </button>
                </div>

                <dl class="mt-6 grid gap-x-6 gap-y-4 text-sm sm:grid-cols-2">
                    @foreach ([
                        'Nomor rekening'        => $detail->nomor_rekening,
                        'Nama'                  => $detail->nama,
                        'NIK'                   => $detail->nik,
                        'Tempat, tanggal lahir' => $detail->tempat_lahir.', '.$detail->tanggal_lahir->locale('id')->translatedFormat('d F Y'),
                        'Jenis transaksi'       => $detail->jenis_transaksi,
                        'Tanggal buka rekening' => $detail->tanggal_buka_rekening?->locale('id')->translatedFormat('d F Y') ?? '-',
                        'Telepon'               => $detail->telepon,
                        'Email'                 => $detail->email ?: '-',
                    ] as $label => $nilai)
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ $label }}</dt>
                            <dd class="mt-0.5 font-semibold text-brand-900">{{ $nilai }}</dd>
                        </div>
                    @endforeach

                    <div class="sm:col-span-2">
                        <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Alamat</dt>
                        <dd class="mt-0.5 font-semibold text-brand-900">{{ $detail->alamat }}</dd>
                    </div>

                    <div class="sm:col-span-2">
                        <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Permasalahan</dt>
                        <dd class="mt-1 whitespace-pre-line rounded-xl bg-slate-50 p-4 leading-relaxed text-slate-700">{{ $detail->isi }}</dd>
                    </div>
                </dl>

                @if ($detail->wa_url)
                    <a href="{{ $detail->wa_url }}" target="_blank" rel="noopener"
                       class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-brand-600 hover:text-accent-600">
                        <x-fab-whatsapp class="size-4" /> Hubungi konsumen via WhatsApp
                    </a>
                @endif

                <form wire:submit="simpan" class="mt-6 space-y-5 border-t border-slate-100 pt-6">
                    <x-admin.field label="Status" name="status">
                        <select wire:model="status" class="adm-input sm:max-w-[220px]">
                            @foreach (\App\Models\Pengaduan::STATUS as $kode => $label)
                                <option value="{{ $kode }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>

                    <x-admin.field label="Tindak lanjut" name="tindak_lanjut" hint="Tampil pada kotak Tindak lanjut di PDF.">
                        <textarea wire:model="tindak_lanjut" rows="4" class="adm-input"></textarea>
                    </x-admin.field>

                    <div class="flex flex-wrap justify-end gap-2">
                        <a href="{{ route('admin.pengaduan.pdf', $detail->id) }}" class="adm-btn adm-btn-ghost">
                            <flux:icon.arrow-down-tray class="size-5" /> Unduh PDF
                        </a>
                        <button type="submit" class="adm-btn adm-btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>