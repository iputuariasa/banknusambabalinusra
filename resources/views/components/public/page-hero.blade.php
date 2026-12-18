@props(['title', 'desc' => null, 'crumbs' => []])

<section class="px-2 pt-2 sm:px-4 sm:pt-3">
    <div class="relative overflow-hidden rounded-2xl bg-brand-900 px-6 py-14 text-white sm:rounded-3xl sm:px-12 lg:py-20">
        <div class="pointer-events-none absolute -right-24 -top-28 size-[440px] rounded-full border-[60px] border-white/[0.04]"></div>
        <div class="pointer-events-none absolute -bottom-36 right-40 size-[320px] rounded-full border-[44px] border-accent-500/20"></div>

        <div class="relative mx-auto max-w-6xl lg:px-10">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-sm text-white/60">
                <a href="{{ route('home') }}" class="transition hover:text-white">Beranda</a>
                @foreach ($crumbs as $c)
                    <flux:icon.chevron-right class="size-3.5" />
                    @if (! empty($c['url']))
                        <a href="{{ $c['url'] }}" class="transition hover:text-white">{{ $c['label'] }}</a>
                    @else
                        <span class="text-white">{{ $c['label'] }}</span>
                    @endif
                @endforeach
            </nav>

            <h1 class="mt-5 max-w-3xl text-4xl font-extrabold leading-tight sm:text-5xl">{{ $title }}</h1>

            @if ($desc)
                <p class="mt-4 max-w-2xl text-base leading-relaxed text-white/70">{{ $desc }}</p>
            @endif

            <span class="mt-8 block h-1 w-16 bg-accent-500"></span>
        </div>
    </div>
</section>