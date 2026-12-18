@props(['laporan'])

@php
    $ext = $laporan->ekstensi;
    $warna = match (true) {
        $ext === 'PDF'                => 'bg-accent-500/10 text-accent-600',
        str_starts_with($ext, 'XLS')  => 'bg-teal-50 text-teal-700',
        default                       => 'bg-brand-50 text-brand-600',
    };
@endphp

<article {{ $attributes->class(['group flex flex-col gap-4 rounded-2xl bg-white p-5 ring-1 ring-slate-200 transition duration-300 hover:shadow-lg hover:ring-brand-600/30 sm:flex-row sm:items-center sm:gap-5']) }}>
    <span class="flex size-16 shrink-0 flex-col items-center justify-center gap-0.5 rounded-xl text-[11px] font-extrabold tracking-wider {{ $warna }}">
        <flux:icon.document-text class="size-6" />
        {{ $ext }}
    </span>

    <div class="min-w-0 flex-1">
        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs">
            <span class="rounded-full bg-brand-50 px-2.5 py-0.5 font-bold text-brand-700">{{ $laporan->kategori->nama }}</span>
            @if ($laporan->ukuran_label)
                <span class="text-slate-400">{{ $laporan->ukuran_label }}</span>
            @endif
        </div>

        <h3 class="mt-1.5 text-lg font-bold leading-snug text-brand-900">{{ $laporan->judul }}</h3>

        @if ($laporan->deskripsi)
            <p class="mt-1 line-clamp-2 text-sm text-slate-500">{{ $laporan->deskripsi }}</p>
        @endif
    </div>

    <div class="flex shrink-0 gap-2">
        @if ($laporan->bisa_dilihat)
            <a href="{{ $laporan->file_url }}" target="_blank" rel="noopener"
               class="inline-flex items-center gap-2 rounded-xl bg-brand-50 px-4 py-2.5 text-sm font-bold text-brand-700 transition hover:bg-brand-600 hover:text-white">
                <flux:icon.eye class="size-4" /> Lihat
            </a>
        @endif
        <a href="{{ route('laporan.unduh', $laporan) }}"
           class="inline-flex items-center gap-2 rounded-xl bg-brand-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-accent-500">
            <flux:icon.arrow-down-tray class="size-4" /> Unduh
        </a>
    </div>
</article>