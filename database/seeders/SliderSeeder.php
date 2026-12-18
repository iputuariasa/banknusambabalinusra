<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['slide-1.png', 'slide-2.png'] as $i => $file) {
            \App\Models\Slider::updateOrCreate(
                ['gambar' => 'sliders/' . $file],
                ['judul' => 'Banner ' . ($i + 1), 'urutan' => $i + 1],
            );
        }
    }
}
