<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SocialMediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['label' => 'Facebook',  'icon' => 'fab-facebook-f', 'url' => 'https://facebook.com/',  'urutan' => 1],
            ['label' => 'WhatsApp',  'icon' => 'fab-whatsapp',   'url' => 'https://wa.me/',         'urutan' => 2],
            ['label' => 'Instagram', 'icon' => 'fab-instagram',  'url' => 'https://instagram.com/', 'urutan' => 3],
        ];

        foreach ($data as $item) {
            \App\Models\SocialMedia::updateOrCreate(['label' => $item['label']], $item);
        }
    }
}
