<?php

namespace App\Http\Controllers;

use App\Models\Cabang;

class JaringanKantorController extends Controller
{
    public function __invoke()
    {
        $semua = Cabang::aktif()->get();

        $titik = $semua->filter->ada_koordinat->map(fn ($c) => [
            'id'      => $c->id,
            'jenis'   => $c->jenis,
            'label'   => $c->jenis_label,
            'nama'    => $c->nama,
            'alamat'  => $c->alamat,
            'telepon' => $c->telepon,
            'lat'     => $c->latitude,
            'lng'     => $c->longitude,
            'arah'    => $c->petunjuk_url,
        ])->values();

        return view('jaringan-kantor', [
            'semua' => $semua,
            'grup'  => $semua->groupBy('jenis'),
            'titik' => $titik,
        ]);
    }
}