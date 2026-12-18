<?php

return [
    ['label' => 'Beranda', 'url' => '/'],
    ['label' => 'Produk', 'url' => '#', 'dinamis' => 'produk'],
    ['label' => 'Profil', 'url' => '#', 'children' => [
        ['label' => 'Tentang Kami', 'url' => '/tentang-kami'],
        ['label' => 'Penghargaan', 'url' => '/penghargaan'],
    ]],
    ['label' => 'Jaringan Kantor', 'url' => '/jaringan-kantor'],
    ['label' => 'Media & Informasi', 'url' => '#', 'children' => [
        ['label' => 'Berita', 'url' => '#'],
        ['label' => 'Pengumuman', 'url' => '#'],
        ['label' => 'Laporan Publikasi', 'url' => '/laporan-publikasi'],
    ]],
    ['label' => 'Galeri', 'url' => '/galeri'],
    ['label' => 'Pengaduan', 'url' => '/pengaduan'],
];