<?php

namespace App\Livewire\Concerns;

trait PesanValidasi
{
    protected function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'max'      => ':attribute melebihi batas maksimum (:max).',
            'email'    => 'Format :attribute tidak valid.',
            'url'      => 'Format :attribute tidak valid (awali dengan https://).',
            'mimes'    => ':attribute harus berformat :values.',
            'image'    => ':attribute harus berupa gambar.',
            'uploaded' => ':attribute gagal diunggah. Periksa ukuran file.',
            'in'       => ':attribute tidak valid.',
            'unique'   => ':attribute sudah digunakan.',
            'exists'   => ':attribute tidak valid.',
            'integer'  => ':attribute harus berupa angka.',
            'min'      => ':attribute minimal :min.',
            'numeric'       => ':attribute harus berupa angka.',
            'between'       => ':attribute harus di antara :min dan :max.',
            'required_with' => ':attribute wajib diisi jika koordinat lainnya diisi.',
            'digits'          => ':attribute harus terdiri dari :digits digit.',
            'regex'           => 'Format :attribute tidak valid.',
            'date'            => ':attribute bukan tanggal yang valid.',
            'before'          => ':attribute harus sebelum hari ini.',
            'after'           => ':attribute tidak valid.',
            'before_or_equal' => ':attribute tidak boleh melewati hari ini.',
            'accepted'        => 'Anda harus menyetujui pernyataan ini.',
            'starts_with'     => ':attribute tidak valid.',
        ];
    }
}