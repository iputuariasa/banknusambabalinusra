@php
    $tgl = fn ($d) => $d ? $d->copy()->locale('id')->translatedFormat('d F Y') : '';

    $baris = [
        ['Nomor rekening', $p->nomor_rekening],
        ['Nama', $p->nama],
        ['NIK', $p->nik],
        ['Tempat, Tanggal Lahir', $p->tempat_lahir.', '.$tgl($p->tanggal_lahir)],
        ['Alamat', $p->alamat],
        ['Jenis transaksi', $p->jenis_transaksi],
        ['Tanggal Pembukaan Rekening', $tgl($p->tanggal_buka_rekening)],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 56px 64px; }
        body { font-family: times, serif; font-size: 12pt; color: #000; }
        table { width: 100%; border-collapse: collapse; }
        .kotak td, .kotak th { border: 1px solid #000; }
        .c { text-align: center; }
        .nama-pt { margin: 0 0 14px 0; font-weight: bold; }
        .sub { margin: 28px 0 8px 8px; font-weight: bold; }
        .cek { font-family: "DejaVu Sans", sans-serif; font-size: 10pt; text-align: center; }
    </style>
</head>
<body>

    <p class="nama-pt">{{ $namaPt }}</p>

    <table class="kotak">
        <tr>
            <td class="c" style="width: 62%; padding: 16px 10px; font-weight: bold; line-height: 1.9;">
                FORMULIR PENERIMAAN<br>LAYANAN PENGADUAN KONSUMEN (LPK)
            </td>
            <td style="width: 38%; padding: 0; vertical-align: top;">
                <table style="width: 100%; border-collapse: collapse;">
                    <tr><td class="c" style="border: 0; border-bottom: 1px solid #000; padding: 6px 4px;">Register</td></tr>
                    <tr><td style="border: 0; padding: 6px 8px 2px 8px;">Nomor : {{ $p->nomor_register }}</td></tr>
                    <tr><td style="border: 0; padding: 2px 8px 8px 8px;">Tanggal : {{ $tgl($p->created_at) }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <p class="sub">Konsumen</p>

    <table class="kotak">
        <tr>
            <td class="c" style="width: 19%; padding: 5px 4px;">Ceklist dokumen</td>
            <td class="c" style="width: 40%; padding: 5px 4px;">Daftar Periksa Dokumen</td>
            <td class="c" style="width: 41%; padding: 5px 4px;">Keterangan</td>
        </tr>
        @foreach ($baris as [$label, $nilai])
            <tr>
                <td class="cek" style="height: 22px;">@if (filled($nilai))&#10003;@endif</td>
                <td style="padding: 3px 7px;">{{ $label }}</td>
                <td style="padding: 3px 7px;">{{ $nilai }}</td>
            </tr>
        @endforeach
    </table>

    <p class="sub">Permasalahan / pengaduan</p>

    <table class="kotak">
        <tr>
            <td colspan="3" style="height: 64px; padding: 6px 8px; vertical-align: top;">{!! nl2br(e($p->isi)) !!}</td>
        </tr>
        <tr>
            <td class="c" style="width: 33.33%; height: 82px;">
                @if ($ttd)
                    <img src="{{ $ttd }}" alt="Tanda tangan" style="height: 66px;">
                @endif
            </td>
            <td style="width: 33.33%;"></td>
            <td style="width: 33.33%;"></td>
        </tr>
        <tr>
            <td class="c" style="padding: 5px 4px;">Konsumen</td>
            <td class="c" style="padding: 5px 4px;">Pelaksana Layanan PK</td>
            <td class="c" style="padding: 5px 4px;">Kepala Layanan PK</td>
        </tr>
    </table>

    <p class="sub" style="margin-top: 14px;">Tindak lanjut</p>

    <table class="kotak">
        <tr>
            <td style="height: 64px; padding: 6px 8px; vertical-align: top;">{!! nl2br(e($p->tindak_lanjut)) !!}</td>
        </tr>
    </table>

</body>
</html>