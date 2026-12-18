<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Mitra extends Model
{
    protected $fillable = ['jenis', 'nama', 'deskripsi', 'logo', 'tautan', 'urutan', 'aktif'];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    protected function logoUrl(): Attribute
    {
        return Attribute::get(fn () => $this->logo ? asset('storage/'.$this->logo) : null);
    }

    public function scopeInduk(Builder $query): Builder
    {
        return $query->where('jenis', 'induk');
    }

    public function scopeMitra(Builder $query): Builder
    {
        return $query->where('jenis', 'mitra');
    }

    public function scopeTampil(Builder $query): Builder
    {
        return $query->where('aktif', true)->orderBy('urutan')->orderBy('id');
    }
}