<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php $nama = $kantor?->nama_perusahaan ?? config('app.name'); @endphp
    <title>{{ isset($title) ? $title.' | '.$nama : $nama }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet">

    <script>document.documentElement.classList.add('js')</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-[#f4f7fb] font-sans text-slate-700 antialiased">
    <x-public.header :kantor="$kantor" :sosmed="$sosmed" :kategori-produk="$kategoriProduk" />

    <main>{{ $slot }}</main>

    <x-public.footer :kantor="$kantor" :sosmed="$sosmed" />

    @livewireScripts
</body>
</html>