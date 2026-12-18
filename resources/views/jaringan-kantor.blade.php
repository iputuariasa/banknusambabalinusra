<x-layouts.public title="Jaringan Kantor">
    <x-public.page-hero title="Jaringan Kantor"
        desc="Temukan kantor kami yang terdekat dari lokasi Anda."
        :crumbs="[['label' => 'Jaringan Kantor']]" />

    <section class="py-12 lg:py-16" x-data="jaringanKantor(@js($titik))">
        <div class="mx-auto max-w-6xl px-4 sm:px-8 lg:px-10">

            @if ($semua->isEmpty())
                <div class="rounded-2xl border-2 border-dashed border-slate-300 p-14 text-center text-slate-500">
                    Data jaringan kantor segera hadir.
                </div>
            @else
                {{-- Filter jenis kantor --}}
                <div class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-2 sm:mx-0 sm:px-0">
                    <button type="button" @click="filter = 'semua'"
                            :class="filter === 'semua' ? 'bg-brand-900 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:text-brand-700 hover:ring-brand-600'"
                            class="shrink-0 rounded-full px-5 py-2.5 text-sm font-bold transition">
                        Semua ({{ $semua->count() }})
                    </button>

                    @foreach (\App\Models\Cabang::JENIS as $kode => $label)
                        @if ($grup->has($kode))
                            <button type="button" @click="filter = '{{ $kode }}'"
                                    :class="filter === '{{ $kode }}' ? 'bg-brand-900 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:text-brand-700 hover:ring-brand-600'"
                                    class="flex shrink-0 items-center gap-2 rounded-full px-5 py-2.5 text-sm font-bold transition">
                                <span class="size-2.5 rounded-full" style="background: {{ \App\Models\Cabang::WARNA[$kode] }}"></span>
                                {{ $label }} ({{ $grup[$kode]->count() }})
                            </button>
                        @endif
                    @endforeach
                </div>

                {{-- Peta --}}
                @if ($titik->isNotEmpty())
                    <div class="peta-kantor isolate mt-6 overflow-hidden rounded-3xl bg-slate-100 shadow-[0_20px_50px_-20px_rgba(11,59,92,0.35)] ring-1 ring-slate-200">
                        <div x-ref="peta" class="h-[400px] sm:h-[500px] lg:h-[540px]"></div>
                    </div>
                @endif

                {{-- Kartu per jenis --}}
                <div class="mt-14 space-y-12">
                    @foreach (\App\Models\Cabang::JENIS as $kode => $label)
                        @if ($grup->has($kode))
                            <div x-show="filter === 'semua' || filter === '{{ $kode }}'" x-transition.opacity>
                                <div class="flex items-center gap-3">
                                    <span class="size-3 rounded-full" style="background: {{ \App\Models\Cabang::WARNA[$kode] }}"></span>
                                    <h2 class="text-2xl font-extrabold text-brand-900">{{ $label }}</h2>
                                    <span class="rounded-full bg-slate-200 px-2.5 py-0.5 text-xs font-bold text-slate-600">{{ $grup[$kode]->count() }}</span>
                                </div>

                                <div class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                                    @foreach ($grup[$kode] as $k)
                                        <x-public.kantor-card :kantor="$k" />
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>