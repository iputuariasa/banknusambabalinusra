<?php

namespace App\Http\Controllers;

use App\Models\Galeri;

class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::tampil()
            ->with(['fotos' => fn ($q) => $q->orderBy('urutan')->orderBy('id')])
            ->get();

        $tahuns = $galeris->map(fn ($g) => $g->tanggal->year)->unique()->sortDesc()->values();

        return view('galeri', compact('galeris', 'tahuns'));
    }
}