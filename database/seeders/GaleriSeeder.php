<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Gathering Karyawan', '2026-07-12', 'Badung, Bali',
                'Kebersamaan seluruh insan Bank Nusamba Balinusra dalam kegiatan gathering tahunan.'],
            ['Penyerahan Hadiah Nasabah', '2026-09-05', 'Kantor Pusat, Badung',
                'Penyerahan hadiah kepada nasabah setia sebagai bentuk apresiasi atas kepercayaan yang diberikan.'],
            ['Sosialisasi Literasi Keuangan', '2026-10-20', 'Denpasar, Bali',
                'Edukasi pengelolaan keuangan dan pengenalan produk simpanan serta kredit kepada masyarakat.'],
        ];

        foreach ($data as [$judul, $tanggal, $lokasi, $deskripsi]) {
            Galeri::updateOrCreate(
                ['judul' => $judul],
                ['tanggal' => $tanggal, 'lokasi' => $lokasi, 'deskripsi' => $deskripsi, 'aktif' => true],
            );
        }
    }
}