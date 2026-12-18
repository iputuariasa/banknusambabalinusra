<?php

namespace App\Http\Controllers;

use App\Models\KategoriLaporan;
use App\Models\Laporan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LaporanController extends Controller
{
    public function index()
    {
        $laporans = Laporan::aktif()
            ->with('kategori')
            ->whereHas('kategori', fn ($q) => $q->where('aktif', true))
            ->get();

        $kategoris = KategoriLaporan::aktif()->get()
            ->filter(fn ($k) => $laporans->contains('kategori_laporan_id', $k->id))
            ->values();

        $data = $laporans->map(fn ($l) => [
            'id' => $l->id,
            'k'  => $l->kategori_laporan_id,
            't'  => $l->tahun,
            'q'  => mb_strtolower($l->judul.' '.$l->deskripsi),
        ])->values();

        return view('laporan-publikasi', [
            'laporans'  => $laporans,
            'kategoris' => $kategoris,
            'tahuns'    => $laporans->pluck('tahun')->unique()->sortDesc()->values(),
            'perTahun'  => $laporans->groupBy('tahun')->sortKeysDesc(),
            'data'      => $data,
        ]);
    }

    public function unduh(Laporan $laporan)
    {
        abort_unless($laporan->aktif && $laporan->kategori?->aktif, 404);
        abort_unless(Storage::disk('public')->exists($laporan->file), 404);

        $nama = Str::slug($laporan->judul.' '.$laporan->tahun).'.'.strtolower($laporan->ekstensi);

        return Storage::disk('public')->download($laporan->file, $nama);
    }
}