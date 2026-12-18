<x-layouts.admin title="Dashboard">
    <div class="rounded-3xl bg-brand-900 p-6 text-white sm:p-8">
        <p class="text-sm text-white/60">Selamat datang,</p>
        <h2 class="mt-1 text-2xl font-extrabold">{{ auth()->user()->name }}</h2>
        <p class="mt-2 max-w-xl text-sm text-white/70">Kelola konten website perusahaan dari panel ini.</p>
        <a href="{{ route('home') }}" target="_blank"
           class="mt-5 inline-flex items-center gap-2 rounded-xl bg-accent-500 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-accent-600">
            Lihat Website <flux:icon.arrow-top-right-on-square class="size-4" />
        </a>
    </div>

    <div class="mt-6 grid gap-4 md:grid-cols-3">
        <a href="{{ route('admin.slider') }}" class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-sm font-semibold text-slate-500">Slider aktif</p>
            <p class="mt-2 text-3xl font-extrabold text-brand-900">{{ $sliderAktif }}<span class="text-lg text-slate-300"> / {{ $jumlahSlider }}</span></p>
        </a>

        <a href="{{ route('admin.sosmed') }}" class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-sm font-semibold text-slate-500">Sosial media aktif</p>
            <p class="mt-2 text-3xl font-extrabold text-brand-900">{{ $sosmedAktif }}</p>
        </a>

        <a href="{{ route('admin.kantor') }}" class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-sm font-semibold text-slate-500">Kelengkapan profil</p>
            <p class="mt-2 text-3xl font-extrabold text-brand-900">{{ $lengkap }}<span class="text-lg text-slate-300"> / {{ $totalKolom }}</span></p>
            <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full bg-accent-500" style="width: {{ round($lengkap / $totalKolom * 100) }}%"></div>
            </div>
        </a>
    </div>
</x-layouts.admin>