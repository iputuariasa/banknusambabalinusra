<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KantorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Kantor::updateOrCreate(['id' => 1], [
            'nama_perusahaan' => 'BPR Bank Nusamba Balinusra',
            'logo'            => 'logo/logo.png',
            'telepon'         => '(0361) 812139, 8941568, 429983',
            'whatsapp'        => '',
            'email'           => '',
            'alamat'          => '',
            'jam_operasional' => 'Senin - Jumat (08.00 s/d 17.00 WITA)',
        ]);
    }
}
