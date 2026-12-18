<?php

namespace Database\Seeders;

use App\Models\LangkahPengajuan;
use Illuminate\Database\Seeder;

class LangkahPengajuanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Pilih Produk & klik Ajukan', 'Tentukan produk tabungan, deposito, atau kredit yang sesuai kebutuhan Anda.', 'cursor-arrow-rays'],
            ['Isi Data & Kirim Persyaratan', 'Lengkapi formulir pengajuan dan unggah dokumen persyaratan yang diminta.', 'document-text'],
            ['Tunggu Petugas Menghubungi Anda', 'Petugas kami akan menghubungi Anda kembali untuk proses selanjutnya.', 'phone'],
        ];

        foreach ($data as $i => [$judul, $deskripsi, $ikon]) {
            LangkahPengajuan::updateOrCreate(
                ['judul' => $judul],
                ['deskripsi' => $deskripsi, 'ikon' => $ikon, 'urutan' => $i + 1],
            );
        }
    }
}