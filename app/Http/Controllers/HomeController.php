<?php

namespace App\Http\Controllers;

use App\Models\Kantor;
use App\Models\Keuntungan;
use App\Models\Pengaturan;
use App\Models\Slider;
use App\Models\LangkahPengajuan;
use App\Models\Mitra;

class HomeController extends Controller
{
    public function __invoke()
    {
        $nama = Kantor::first()?->nama_perusahaan ?? config('app.name');

        return view('home', [
            'sliders'         => Slider::aktif()->get(),
            'keuntungans'     => Keuntungan::aktif()->get(),
            'namaPerusahaan'  => $nama,
            'judulKeuntungan' => Pengaturan::ambil('beranda.keuntungan_judul')
                ?: 'Keuntungan yang Anda dapatkan jika bergabung bersama '.$nama,
            'langkahs' => LangkahPengajuan::tampil()->get(),
            'indukMitra' => Mitra::induk()->first(),
            'mitras' => Mitra::mitra()->tampil()->get(),
        ]);
    }
}