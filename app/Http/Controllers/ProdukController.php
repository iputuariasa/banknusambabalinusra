<?php

namespace App\Http\Controllers;

use App\Models\KategoriProduk;

class ProdukController extends Controller
{
    public function kategori(string $slug)
    {
        $kategori = KategoriProduk::aktif()->where('slug', $slug)->firstOrFail();
        $produks = $kategori->produks()->aktif()->with('kategori')->get();

        return view('produk.kategori', compact('kategori', 'produks'));
    }

    public function show(string $kategoriSlug, string $slug)
    {
        $kategori = KategoriProduk::aktif()->where('slug', $kategoriSlug)->firstOrFail();
        $produk = $kategori->produks()->aktif()->where('slug', $slug)->with('kategori')->firstOrFail();
        $lainnya = $kategori->produks()->aktif()->whereKeyNot($produk->id)->with('kategori')->limit(5)->get();

        return view('produk.show', compact('kategori', 'produk', 'lainnya'));
    }
}