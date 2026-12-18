<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriProduk extends Model
{
    protected $fillable = ['nama', 'slug', 'ikon', 'deskripsi', 'urutan', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('aktif', true)->orderBy('urutan')->orderBy('id');
    }

    // Sementara belum ada halaman produk. Nanti ganti menjadi route('produk.kategori', $this->slug)
    public function getUrlAttribute(): string
    {
        return route('produk.kategori', $this->slug);
    }

    public function produks(): HasMany
    {
        return $this->hasMany(Produk::class);
    }

}