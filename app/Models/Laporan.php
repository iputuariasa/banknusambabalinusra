<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Laporan extends Model
{
    protected $fillable = [
        'kategori_laporan_id', 'tahun', 'judul', 'deskripsi', 'file', 'ukuran', 'aktif',
    ];

    protected $casts = [
        'aktif'  => 'boolean',
        'tahun'  => 'integer',
        'ukuran' => 'integer',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriLaporan::class, 'kategori_laporan_id');
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('aktif', true)->orderByDesc('tahun')->orderByDesc('id');
    }

    public function getFileUrlAttribute(): string
    {
        return asset('storage/'.$this->file);
    }

    public function getEkstensiAttribute(): string
    {
        return strtoupper(pathinfo((string) $this->file, PATHINFO_EXTENSION));
    }

    public function getBisaDilihatAttribute(): bool
    {
        return $this->ekstensi === 'PDF';
    }

    public function getUkuranLabelAttribute(): ?string
    {
        if (! $this->ukuran) {
            return null;
        }

        $kb = $this->ukuran / 1024;

        return $kb >= 1024
            ? number_format($kb / 1024, 1, ',', '.').' MB'
            : number_format($kb, 0, ',', '.').' KB';
    }
}