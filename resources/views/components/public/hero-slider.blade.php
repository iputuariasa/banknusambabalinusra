@props(['sliders'])

@if ($sliders->isNotEmpty())
    <div
        x-data="{
            active: 0,
            total: {{ $sliders->count() }},
            timer: null,
            next() { this.active = (this.active + 1) % this.total },
            prev() { this.active = (this.active - 1 + this.total) % this.total },
            play() { this.stop(); if (this.total > 1) this.timer = setInterval(() => this.next(), 6000) },
            stop() { clearInterval(this.timer) },
        }"
        x-init="play()" @mouseenter="stop()" @mouseleave="play()"
        class="relative overflow-hidden rounded-2xl bg-brand-900 sm:rounded-3xl"
        aria-roledescription="carousel" aria-label="Banner utama">

        <div class="relative aspect-[16/9] sm:aspect-[2/1] lg:aspect-auto lg:h-[clamp(480px,62svh,680px)]">
            @foreach ($sliders as $i => $slider)
                <div x-show="active === {{ $i }}"
                     x-transition:enter="transition-opacity duration-700" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                     x-transition:leave="transition-opacity duration-700" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                     @if ($i > 0) x-cloak @endif
                     class="absolute inset-0">
                    @if ($slider->url)
                        <a href="{{ $slider->url }}" class="block size-full">
                    @endif
                        <img src="{{ $slider->gambar_url }}" alt="{{ $slider->judul }}"
                             class="size-full object-cover" @if ($i > 0) loading="lazy" @endif>
                    @if ($slider->url)
                        </a>
                    @endif
                </div>
            @endforeach
        </div>

        @if ($sliders->count() > 1)
            {{-- Penanda slide (kanan atas) --}}
            <div class="absolute right-4 top-4 flex items-center gap-1.5 rounded-full bg-white/80 px-3 py-2 backdrop-blur sm:right-6 sm:top-6">
                @foreach ($sliders as $i => $slider)
                    <button type="button" @click="active = {{ $i }}" aria-label="Slide {{ $i + 1 }}"
                            class="h-1.5 rounded-full transition-all duration-300"
                            :class="active === {{ $i }} ? 'w-7 bg-accent-500' : 'w-3 bg-slate-400 hover:bg-slate-600'"></button>
                @endforeach
            </div>

            <button type="button" @click="prev()" aria-label="Sebelumnya"
                    class="absolute left-3 top-1/2 flex size-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/95 text-brand-700 shadow-lg transition hover:bg-accent-500 hover:text-white sm:left-6 sm:size-12">
                <flux:icon.chevron-left class="size-5 sm:size-6" />
            </button>
            <button type="button" @click="next()" aria-label="Berikutnya"
                    class="absolute right-3 top-1/2 flex size-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/95 text-brand-700 shadow-lg transition hover:bg-accent-500 hover:text-white sm:right-6 sm:size-12">
                <flux:icon.chevron-right class="size-5 sm:size-6" />
            </button>
        @endif
    </div>
@endif