<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Produk extends Model
{
    protected $fillable = [
        'kategori_produk_id', 'nama', 'slug', 'logo', 'cover', 'deskripsi', 'urutan', 'aktif',
    ];

    protected $casts = ['aktif' => 'boolean'];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriProduk::class, 'kategori_produk_id');
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('aktif', true)->orderBy('urutan')->orderBy('id');
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset('storage/'.$this->logo) : null;
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->cover ? asset('storage/'.$this->cover) : null;
    }

    public function getUrlAttribute(): string
    {
        return route('produk.show', [$this->kategori->slug, $this->slug]);
    }

    // Teks polos untuk kartu (tanpa format HTML)
    public function getRingkasanAttribute(): string
    {
        $teks = preg_replace('/<[^>]+>/', ' ', (string) $this->deskripsi);
        $teks = html_entity_decode($teks, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $teks = str_replace("\u{00A0}", ' ', $teks);
        $teks = trim(preg_replace('/\s+/u', ' ', $teks));

        return Str::limit($teks, 150);
    }

    // Deskripsi siap tampil: spasi "keras" (nbsp) dari editor diganti spasi biasa agar teks bisa turun baris
    public function getDeskripsiHtmlAttribute(): string
    {
        return str_replace(['&nbsp;', '&#160;', "\u{00A0}"], ' ', (string) $this->deskripsi);
    }
}