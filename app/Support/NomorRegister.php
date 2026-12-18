<?php

namespace App\Support;

use App\Models\Pengaduan;
use App\Models\Pengaturan;
use Carbon\CarbonInterface;

class NomorRegister
{
    public const BAWAAN = '{no}/LPK/{bulan_romawi}/{tahun}';
    public const NAMA_PT = 'PT BPR BANK NUSAMBA BALINUSRA';

    private const ROMAWI = [
        1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
        7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
    ];

    public static function format(): string
    {
        return Pengaturan::ambil('lpk.format_nomor', self::BAWAAN);
    }

    public static function digit(): int
    {
        return (int) Pengaturan::ambil('lpk.digit_nomor', 3);
    }

    public static function reset(): string
    {
        return Pengaturan::ambil('lpk.reset_nomor', 'tahun');
    }

    // Kunci periode: nomor urut kembali ke 1 saat kunci ini berganti
    public static function periode(CarbonInterface $waktu, ?string $reset = null): string
    {
        return match ($reset ?? self::reset()) {
            'bulan' => $waktu->format('Y-m'),
            'tidak' => 'semua',
            default => $waktu->format('Y'),
        };
    }

    public static function urutBerikutnya(CarbonInterface $waktu, ?string $reset = null): int
    {
        return (Pengaduan::where('periode', self::periode($waktu, $reset))->max('urut') ?? 0) + 1;
    }

    public static function susun(string $format, int $digit, int $urut, CarbonInterface $waktu): string
    {
        return strtr($format, [
            '{no}'           => str_pad((string) $urut, $digit, '0', STR_PAD_LEFT),
            '{bulan}'        => $waktu->format('m'),
            '{bulan_romawi}' => self::ROMAWI[(int) $waktu->format('n')],
            '{tahun}'        => $waktu->format('Y'),
            '{tahun2}'       => $waktu->format('y'),
        ]);
    }
}