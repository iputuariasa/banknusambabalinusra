<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KeuntunganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['judul' => 'Banyak Hadiah', 'ikon' => 'gift', 'urutan' => 1,
            'deskripsi' => 'Tersedia berbagai pilihan produk dengan program hadiah langsung serta sistem undian.'],
            ['judul' => 'Simpanan Aman dan Dijamin oleh LPS', 'ikon' => 'shield-check', 'urutan' => 2,
            'deskripsi' => 'Maksimum nilai simpanan yang dijamin LPS per nasabah per bank adalah Rp2 miliar.'],
            ['judul' => 'Jaringan Kantor', 'ikon' => 'map-pin', 'urutan' => 3, 'tautan' => '/jaringan-kantor'],
            ['judul' => 'Proses Cepat', 'ikon' => 'bolt', 'urutan' => 4],
        ];

        foreach ($data as $item) {
            \App\Models\Keuntungan::updateOrCreate(['judul' => $item['judul']], $item);
        }
    }
}
