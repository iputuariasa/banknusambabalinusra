<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Penghargaan extends Model
{
    protected $fillable = ['judul', 'pemberi', 'tahun', 'deskripsi', 'gambar', 'aktif'];

    protected $casts = [
        'aktif' => 'boolean',
        'tahun' => 'integer',
    ];

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('aktif', true)->orderByDesc('tahun')->orderByDesc('id');
    }

    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar ? asset('storage/'.$this->gambar) : null;
    }
}