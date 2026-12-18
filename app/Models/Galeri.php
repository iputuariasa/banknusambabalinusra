<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Galeri extends Model
{
    protected $fillable = ['judul', 'tanggal', 'lokasi', 'deskripsi', 'aktif'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'aktif' => 'boolean',
        ];
    }

    public function fotos(): HasMany
    {
        return $this->hasMany(GaleriFoto::class);
    }

    public function scopeTampil(Builder $query): Builder
    {
        return $query->where('aktif', true)->orderByDesc('tanggal')->orderByDesc('id');
    }
}