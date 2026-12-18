<?php

namespace Database\Seeders;

use App\Models\Mitra;
use Illuminate\Database\Seeder;

class MitraSeeder extends Seeder
{
    public function run(): void
    {
        Mitra::updateOrCreate(
            ['jenis' => 'induk'],
            ['nama' => 'PT Sentra Modal Harmoni', 'urutan' => 0, 'aktif' => true],
        );
    }
}