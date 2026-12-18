<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Cabang extends Model
{
    // Urutan di sini = urutan tampil di website. Label bisa diubah sesuai istilah perusahaan.
    public const JENIS = [
        'pusat'  => 'Kantor Pusat',
        'cabang' => 'Kantor Cabang',
        'skk kredit'    => 'Kantor Sentra Keuangan Khusus Kredit',
        'kas'    => 'Kantor Kas',
    ];

    public const WARNA = [
        'pusat'  => '#f7941d',
        'cabang' => '#0b79bd',
        'skk kredit'    => '#0b3b5c',
        'kas'    => '#38a3a5',
    ];

    protected $fillable = [
        'jenis', 'nama', 'alamat', 'telepon', 'jam_operasional',
        'latitude', 'longitude', 'urutan', 'aktif',
    ];

    protected $casts = [
        'aktif'     => 'boolean',
        'latitude'  => 'float',
        'longitude' => 'float',
    ];

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('aktif', true)->orderBy('urutan')->orderBy('id');
    }

    public function getJenisLabelAttribute(): string
    {
        return self::JENIS[$this->jenis] ?? ucfirst($this->jenis);
    }

    public function getAdaKoordinatAttribute(): bool
    {
        return $this->latitude !== null && $this->longitude !== null;
    }

    public function getPetunjukUrlAttribute(): ?string
    {
        return $this->ada_koordinat
            ? 'https://www.google.com/maps/dir/?api=1&destination='.$this->latitude.','.$this->longitude
            : null;
    }
}