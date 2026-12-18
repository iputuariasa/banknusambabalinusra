<?php

namespace App\Models;

use App\Support\NomorRegister;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class Pengaduan extends Model
{
    public const STATUS = [
        'baru'     => 'Baru',
        'diproses' => 'Diproses',
        'selesai'  => 'Selesai',
    ];

    protected $fillable = [
        'nomor_register', 'periode', 'urut', 'nomor_rekening', 'nama', 'nik', 'tempat_lahir',
        'tanggal_lahir', 'alamat', 'jenis_transaksi', 'tanggal_buka_rekening', 'telepon', 'email',
        'isi', 'tanda_tangan', 'status', 'tindak_lanjut',
    ];

    protected $casts = [
        'nik'                   => 'encrypted',
        'tanggal_lahir'         => 'date',
        'tanggal_buka_rekening' => 'date',
    ];

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status] ?? ucfirst($this->status);
    }

    // Tautan WhatsApp ke konsumen (0812... diubah menjadi 62812...)
    public function getWaUrlAttribute(): ?string
    {
        $angka = preg_replace('/\D/', '', (string) $this->telepon);

        if ($angka === '') {
            return null;
        }

        if (str_starts_with($angka, '0')) {
            $angka = '62'.substr($angka, 1);
        }

        return 'https://wa.me/'.$angka;
    }

    // Membuat pengaduan baru lengkap dengan nomor register (aman dari nomor kembar)
    public static function buat(array $data, string $png): self
    {
        $sekarang = now();
        $periode = NomorRegister::periode($sekarang);
        $format = NomorRegister::format();
        $digit = NomorRegister::digit();

        $path = 'pengaduan/ttd/'.Str::random(40).'.png';
        Storage::disk('local')->put($path, $png);

        for ($coba = 1; $coba <= 5; $coba++) {
            try {
                return DB::transaction(function () use ($data, $periode, $format, $digit, $sekarang, $path) {
                    $urut = (static::where('periode', $periode)->lockForUpdate()->max('urut') ?? 0) + 1;

                    return static::create($data + [
                        'periode'        => $periode,
                        'urut'           => $urut,
                        'nomor_register' => NomorRegister::susun($format, $digit, $urut, $sekarang),
                        'tanda_tangan'   => $path,
                        'status'         => 'baru',
                    ]);
                });
            } catch (UniqueConstraintViolationException $e) {
                // Nomor bentrok dengan pengiriman lain di saat yang sama: coba lagi
            }
        }

        Storage::disk('local')->delete($path);

        throw new RuntimeException('Gagal membuat nomor register.');
    }
}