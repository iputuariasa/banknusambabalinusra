<?php

namespace App\Support;

use App\Models\Pengaduan;
use App\Models\Pengaturan;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LpkPdf
{
    public static function unduh(Pengaduan $pengaduan)
    {
        $ttd = null;

        if ($pengaduan->tanda_tangan && Storage::disk('local')->exists($pengaduan->tanda_tangan)) {
            $ttd = 'data:image/png;base64,'.base64_encode(Storage::disk('local')->get($pengaduan->tanda_tangan));
        }

        $html = view('pdf.lpk', [
            'p'    => $pengaduan,
            'ttd'  => $ttd,
            'namaPt' => Pengaturan::ambil('lpk.nama_pt', NomorRegister::NAMA_PT),
        ])->render();

        $opsi = new Options();
        $opsi->set('isRemoteEnabled', false);
        $opsi->set('defaultFont', 'Times');

        $pdf = new Dompdf($opsi);
        $pdf->loadHtml($html);
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();

        $nama = 'LPK-'.Str::slug(str_replace('/', '-', $pengaduan->nomor_register)).'.pdf';

        return response($pdf->output(), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$nama.'"',
        ]);
    }
}