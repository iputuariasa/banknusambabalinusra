<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Support\LpkPdf;
use App\Models\KontakPengaduan;

class PengaduanController extends Controller
{
    public function index()
    {
        return view('pengaduan', ['kontak' => KontakPengaduan::first()]);
    }

    // Dilindungi tautan bertanda tangan (signed URL), dibuat setelah pengaduan terkirim
    public function pdf(Pengaduan $pengaduan)
    {
        return LpkPdf::unduh($pengaduan);
    }
}