<x-layouts.public title="Laporan Publikasi">
    <x-public.page-hero title="Laporan Publikasi"
        desc="Laporan resmi perusahaan yang dapat Anda lihat dan unduh."
        :crumbs="[['label' => 'Media & Informasi'], ['label' => 'Laporan Publikasi']]" />

    <section class="py-12 lg:py-16" x-data="laporanPublik(@js($data))">
        <div class="mx-auto max-w-6xl px-4 sm:px-8 lg:px-10">

            @if ($laporans->isEmpty())
                <div class="rounded-2xl border-2 border-dashed border-slate-300 p-14 text-center text-slate-500">
                    Laporan publikasi segera hadir.
                </div>
            @else
                {{-- Filter --}}
                <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200 sm:p-5">
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <div class="relative flex-1">
                            <flux:icon.magnifying-glass class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-slate-400" />
                            <input type="search" x-model.debounce.200ms="cari" placeholder="Cari judul atau deskripsi laporan..."
                                   class="w-full rounded-xl border border-slate-300 bg-white py-3 pl-12 pr-4 text-sm outline-none transition placeholder:text-slate-400 focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10">
                        </div>

                        <select x-model.number="tahun"
                                class="rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-700 outline-none transition focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10 sm:w-48">
                            <option value="semua">Semua tahun</option>
                            @foreach ($tahuns as $t)
                                <option value="{{ $t }}">{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="-mx-1 mt-4 flex gap-2 overflow-x-auto px-1 pb-1">
                        <button type="button" @click="kategori = 'semua'"
                                :class="kategori === 'semua' ? 'bg-brand-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-brand-50 hover:text-brand-700'"
                                class="shrink-0 rounded-full px-4 py-2 text-sm font-bold transition">
                            Semua ({{ $laporans->count() }})
                        </button>

                        @foreach ($kategoris as $k)
                            <button type="button" @click="kategori = {{ $k->id }}"
                                    :class="kategori === {{ $k->id }} ? 'bg-brand-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-brand-50 hover:text-brand-700'"
                                    class="shrink-0 rounded-full px-4 py-2 text-sm font-bold transition">
                                {{ $k->nama }} ({{ $laporans->where('kategori_laporan_id', $k->id)->count() }})
                            </button>
                        @endforeach
                    </div>
                </div>

                <p class="mt-6 text-sm text-slate-500">
                    Menampilkan <strong class="text-brand-900" x-text="jumlah"></strong> laporan
                </p>

                {{-- Daftar per tahun --}}
                <div class="mt-6 space-y-10">
                    @foreach ($perTahun as $tahun => $daftar)
                        <div x-show="jumlahTahun({{ $tahun }}) > 0" class="grid gap-4 lg:grid-cols-[140px_1fr] lg:gap-8">
                            <div class="lg:sticky lg:top-28 lg:self-start">
                                <p class="text-5xl font-extrabold leading-none text-slate-300 lg:text-6xl">{{ $tahun }}</p>
                            </div>

                            <div class="space-y-3">
                                @foreach ($daftar as $l)
                                    <x-public.laporan-item :laporan="$l" x-show="tampil({{ $l->id }})" />
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Tidak ada hasil --}}
                <div x-show="jumlah === 0" x-cloak class="mt-6 rounded-2xl border-2 border-dashed border-slate-300 p-14 text-center">
                    <p class="font-bold text-brand-900">Tidak ada laporan yang cocok</p>
                    <p class="mt-1 text-sm text-slate-500">Coba ubah kata kunci, tahun, atau kategori.</p>
                    <button type="button" @click="reset()"
                            class="mt-5 rounded-xl bg-brand-900 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-brand-700">
                        Reset filter
                    </button>
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>