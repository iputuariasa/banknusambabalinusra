<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GaleriFoto extends Model
{
    protected $fillable = ['galeri_id', 'path', 'urutan'];

    public function galeri(): BelongsTo
    {
        return $this->belongsTo(Galeri::class);
    }

    protected function url(): Attribute
    {
        return Attribute::get(fn () => asset('storage/'.$this->path));
    }
}