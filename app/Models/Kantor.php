<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kantor extends Model
{
    protected $fillable = [
        'nama_perusahaan', 'logo', 'telepon', 'whatsapp', 'email', 'alamat',
        'jam_operasional', 'deskripsi', 'deskripsi_footer', 'google_maps_url',
    ];

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset('storage/' . $this->logo) : null;
    }

    public function getDeskripsiHtmlAttribute(): string
    {
        return str_replace(['&nbsp;', '&#160;', "\u{00A0}"], ' ', (string) $this->deskripsi);
    }
}