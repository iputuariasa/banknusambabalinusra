<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KontakPengaduan extends Model
{
    protected $fillable = ['alamat', 'telepon', 'email', 'whatsapp'];

    // Nomor WhatsApp siap dipakai di tautan wa.me (0812... otomatis menjadi 62812...)
    public function getWaNomorAttribute(): ?string
    {
        $angka = preg_replace('/\D/', '', (string) $this->whatsapp);

        if ($angka === '') {
            return null;
        }

        if (str_starts_with($angka, '0')) {
            $angka = '62'.substr($angka, 1);
        }

        return $angka;
    }
}