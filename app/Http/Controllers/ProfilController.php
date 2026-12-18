<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Kantor;
use App\Models\Penghargaan;
use App\Models\Produk;

class ProfilController extends Controller
{
    public function tentang()
    {
        return view('tentang-kami', [
            'kantor'            => Kantor::first(),
            'jumlahKantor'      => Cabang::where('aktif', true)->count(),
            'jumlahProduk'      => Produk::where('aktif', true)->count(),
            'jumlahPenghargaan' => Penghargaan::where('aktif', true)->count(),
        ]);
    }

    public function penghargaan()
    {
        $penghargaans = Penghargaan::aktif()->get();

        return view('penghargaan', [
            'penghargaans' => $penghargaans,
            'tahuns'       => $penghargaans->pluck('tahun')->unique()->sortDesc()->values(),
        ]);
    }
}