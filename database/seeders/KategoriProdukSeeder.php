<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['nama' => 'Tabungan', 'slug' => 'tabungan', 'ikon' => 'banknotes', 'urutan' => 1,
            'deskripsi' => 'Simpanan aman dengan setoran awal terjangkau dan penarikan yang fleksibel.'],
            ['nama' => 'Deposito', 'slug' => 'deposito', 'ikon' => 'building-library', 'urutan' => 2,
            'deskripsi' => 'Pilihan jangka waktu beragam dengan suku bunga yang kompetitif.'],
            ['nama' => 'Kredit', 'slug' => 'kredit', 'ikon' => 'credit-card', 'urutan' => 3,
            'deskripsi' => 'Pembiayaan modal kerja dan investasi dengan proses yang jelas.'],
            ['nama' => 'Jasa Lainnya', 'slug' => 'jasa-lainnya', 'ikon' => 'squares-2x2', 'urutan' => 4,
            'deskripsi' => 'Nikmati kemudahan bayar tagihan dan kebutuhan bulanan Anda.'],
        ];

        foreach ($data as $item) {
            \App\Models\KategoriProduk::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
