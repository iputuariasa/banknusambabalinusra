<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }} | Admin</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-slate-100 font-sans text-slate-700 antialiased"
      x-data="{ sidebar: false }" @keydown.escape.window="sidebar = false">

@php $kantorAdmin = \App\Models\Kantor::first(); @endphp

{{-- Lapisan gelap saat sidebar terbuka di HP --}}
<div x-show="sidebar" x-cloak x-transition.opacity @click="sidebar = false"
     class="fixed inset-0 z-40 bg-slate-900/60 lg:hidden"></div>

{{-- Sidebar --}}
<aside :class="sidebar ? 'translate-x-0' : '-translate-x-full'"
       class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col bg-brand-900 text-white transition-transform duration-300 lg:translate-x-0">

    <div class="flex h-20 shrink-0 items-center justify-between gap-3 px-6">
        <div class="flex items-center gap-3">
            <span class="flex h-11 items-center rounded-xl bg-white px-3">
                @if ($kantorAdmin?->logo_url)
                    <img src="{{ $kantorAdmin->logo_url }}" alt="Logo" class="h-7 w-auto">
                @else
                    <span class="text-sm font-extrabold text-brand-600">Admin</span>
                @endif
            </span>
            <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-white/50">Admin Panel</span>
        </div>
        <button type="button" @click="sidebar = false" class="text-white/60 hover:text-white lg:hidden" aria-label="Tutup menu">
            <flux:icon.x-mark class="size-6" />
        </button>
    </div>

    <nav class="flex-1 space-y-6 overflow-y-auto px-4 py-4">
        <div class="space-y-1">
            <x-admin.nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                <x-slot:icon><flux:icon.home class="size-5" /></x-slot:icon>
                Dashboard
            </x-admin.nav-link>
        </div>

        <div>
            <p class="mb-2 px-3 text-[11px] font-bold uppercase tracking-[0.2em] text-white/40">Beranda</p>
            <div class="space-y-1">
                <x-admin.nav-link :href="route('admin.slider')" :active="request()->routeIs('admin.slider')">
                    <x-slot:icon><flux:icon.photo class="size-5" /></x-slot:icon>
                    Slider
                </x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.beranda.keuntungan')" :active="request()->routeIs('admin.beranda.keuntungan')">
                    <x-slot:icon><flux:icon.sparkles class="size-5" /></x-slot:icon>
                    Keuntungan
                </x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.beranda.langkah')" :active="request()->routeIs('admin.beranda.langkah')">
                    <x-slot:icon><flux:icon.queue-list class="size-5" /></x-slot:icon>
                    Langkah Pengajuan
                </x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.beranda.mitra')" :active="request()->routeIs('admin.beranda.mitra')">
                    <x-slot:icon><flux:icon.building-office-2 class="size-5" /></x-slot:icon>
                    Mitra
                </x-admin.nav-link>
            </div>
        </div>

        <div>
            <p class="mb-2 px-3 text-[11px] font-bold uppercase tracking-[0.2em] text-white/40">Profil</p>
            <div class="space-y-1">
                <x-admin.nav-link :href="route('admin.profil.penghargaan')" :active="request()->routeIs('admin.profil.penghargaan')">
                    <x-slot:icon><flux:icon.star class="size-5" /></x-slot:icon>
                    Penghargaan
                </x-admin.nav-link>
            </div>
        </div>

        <div>
            <p class="mb-2 px-3 text-[11px] font-bold uppercase tracking-[0.2em] text-white/40">Produk</p>
            <div class="space-y-1">
                <x-admin.nav-link :href="route('admin.produk.index')" :active="request()->routeIs('admin.produk.index', 'admin.produk.buat', 'admin.produk.ubah')">
                    <x-slot:icon><flux:icon.cube class="size-5" /></x-slot:icon>
                    Daftar Produk
                </x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.produk.kategori')" :active="request()->routeIs('admin.produk.kategori')">
                    <x-slot:icon><flux:icon.squares-2x2 class="size-5" /></x-slot:icon>
                    Kategori Produk
                </x-admin.nav-link>
            </div>
        </div>

        <div>
            <p class="mb-2 px-3 text-[11px] font-bold uppercase tracking-[0.2em] text-white/40">Lokasi</p>
            <div class="space-y-1">
                <x-admin.nav-link :href="route('admin.cabang.index')" :active="request()->routeIs('admin.cabang.*')">
                    <x-slot:icon><flux:icon.map-pin class="size-5" /></x-slot:icon>
                    Jaringan Kantor
                </x-admin.nav-link>
            </div>
        </div>

        <div>
            <p class="mb-2 px-3 text-[11px] font-bold uppercase tracking-[0.2em] text-white/40">Media & Informasi</p>
            <div class="space-y-1">
                <x-admin.nav-link :href="route('admin.publikasi.laporan')" :active="request()->routeIs('admin.publikasi.laporan')">
                    <x-slot:icon><flux:icon.document-text class="size-5" /></x-slot:icon>
                    Laporan Publikasi
                </x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.publikasi.kategori')" :active="request()->routeIs('admin.publikasi.kategori')">
                    <x-slot:icon><flux:icon.tag class="size-5" /></x-slot:icon>
                    Kategori Laporan
                </x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.media.galeri')" :active="request()->routeIs('admin.media.galeri')">
                    <x-slot:icon><flux:icon.photo class="size-5" /></x-slot:icon>
                    Galeri
                </x-admin.nav-link>
            </div>
        </div>

        <div>
            <p class="mb-2 px-3 text-[11px] font-bold uppercase tracking-[0.2em] text-white/40">Pengaduan</p>
            <div class="space-y-1">
                <x-admin.nav-link :href="route('admin.pengaduan.index')" :active="request()->routeIs('admin.pengaduan.index')">
                    <x-slot:icon><flux:icon.inbox class="size-5" /></x-slot:icon>
                    Daftar Pengaduan
                </x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.pengaduan.kontak')" :active="request()->routeIs('admin.pengaduan.kontak')">
                    <x-slot:icon><flux:icon.phone class="size-5" /></x-slot:icon>
                    Kontak Pengaduan
                </x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.pengaduan.nomor')" :active="request()->routeIs('admin.pengaduan.nomor')">
                    <x-slot:icon><flux:icon.hashtag class="size-5" /></x-slot:icon>
                    Format Nomor Register
                </x-admin.nav-link>
            </div>
        </div>

        <div>
            <p class="mb-2 px-3 text-[11px] font-bold uppercase tracking-[0.2em] text-white/40">Pengaturan</p>
            <div class="space-y-1">
                <x-admin.nav-link :href="route('admin.kantor')" :active="request()->routeIs('admin.kantor')">
                    <x-slot:icon><flux:icon.building-office-2 class="size-5" /></x-slot:icon>
                    Profil Perusahaan
                </x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.sosmed')" :active="request()->routeIs('admin.sosmed')">
                    <x-slot:icon><flux:icon.share class="size-5" /></x-slot:icon>
                    Sosial Media
                </x-admin.nav-link>
            </div>
        </div>
    </nav>

    <div class="shrink-0 space-y-1 border-t border-white/10 p-4">
        <x-admin.nav-link :href="route('home')">
            <x-slot:icon><flux:icon.arrow-top-right-on-square class="size-5" /></x-slot:icon>
            Lihat Website
        </x-admin.nav-link>
        <x-admin.nav-link :href="url('/settings/profile')">
            <x-slot:icon><flux:icon.user-circle class="size-5" /></x-slot:icon>
            Akun Saya
        </x-admin.nav-link>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="group flex w-full items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold text-white/65 transition hover:bg-red-500/15 hover:text-red-300">
                <flux:icon.arrow-right-start-on-rectangle class="size-5 text-white/50 group-hover:text-red-300" />
                Keluar
            </button>
        </form>
    </div>
</aside>

{{-- Konten --}}
<div class="lg:pl-72">
    <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-6 lg:px-8">
        <div class="flex items-center gap-3">
            <button type="button" @click="sidebar = true" aria-label="Buka menu"
                    class="flex size-10 items-center justify-center rounded-xl text-slate-600 ring-1 ring-slate-200 lg:hidden">
                <flux:icon.bars-3 class="size-6" />
            </button>
            <p class="text-sm font-semibold text-slate-400">Admin <span class="mx-1">/</span>
                <span class="text-brand-900">{{ $title ?? 'Dashboard' }}</span>
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}" target="_blank"
               class="hidden items-center gap-2 text-sm font-semibold text-brand-600 hover:text-brand-700 sm:inline-flex">
                Lihat Website <flux:icon.arrow-top-right-on-square class="size-4" />
            </a>
            <span class="flex size-10 items-center justify-center rounded-full bg-brand-600 text-sm font-bold text-white"
                  title="{{ auth()->user()->name }}">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </span>
        </div>
    </header>

    <main class="p-4 sm:p-6 lg:p-8">
        {{ $slot }}
    </main>
</div>

{{-- Notifikasi (dipanggil dari Livewire dengan dispatch('notif', pesan: '...')) --}}
<div x-data="{ show: false, pesan: '', t: null }"
     @notif.window="pesan = $event.detail.pesan; show = true; clearTimeout(t); t = setTimeout(() => show = false, 3500)">
    <div x-show="show" x-cloak x-transition
         class="fixed bottom-5 right-5 z-[60] flex max-w-sm items-center gap-3 rounded-xl bg-brand-900 px-5 py-3.5 text-sm font-semibold text-white shadow-2xl">
        <flux:icon.check-circle class="size-5 shrink-0 text-accent-500" />
        <span x-text="pesan"></span>
    </div>
</div>
@if (session('notif'))
    <div x-data x-init="$nextTick(() => $dispatch('notif', { pesan: @js(session('notif')) }))"></div>
@endif

@livewireScripts
</body>
</html>