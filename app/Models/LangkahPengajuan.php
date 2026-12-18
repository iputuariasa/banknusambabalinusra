<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class LangkahPengajuan extends Model
{
    protected $fillable = ['judul', 'deskripsi', 'gambar', 'ikon', 'urutan', 'aktif'];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    protected function gambarUrl(): Attribute
    {
        return Attribute::get(fn () => $this->gambar ? asset('storage/'.$this->gambar) : null);
    }

    public function scopeTampil(Builder $query): Builder
    {
        return $query->where('aktif', true)->orderBy('urutan')->orderBy('id');
    }
}