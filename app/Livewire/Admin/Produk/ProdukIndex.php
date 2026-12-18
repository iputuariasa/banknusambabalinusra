<?php

namespace App\Livewire\Admin\Produk;

use App\Models\KategoriProduk;
use App\Models\Produk;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
#[Title('Daftar Produk')]
class ProdukIndex extends Component
{
    use WithPagination;

    public string $cari = '';
    public string $kategori = '';

    public function updatingCari(): void
    {
        $this->resetPage();
    }

    public function updatingKategori(): void
    {
        $this->resetPage();
    }

    public function toggleAktif(int $id): void
    {
        $produk = Produk::findOrFail($id);
        $produk->update(['aktif' => ! $produk->aktif]);
    }

    public function naik(int $id): void
    {
        $this->geser($id, -1);
    }

    public function turun(int $id): void
    {
        $this->geser($id, 1);
    }

    public function hapus(int $id): void
    {
        $produk = Produk::findOrFail($id);

        foreach ([$produk->logo, $produk->cover] as $berkas) {
            if ($berkas) {
                Storage::disk('public')->delete($berkas);
            }
        }

        $produk->delete();
        $this->dispatch('notif', pesan: 'Produk dihapus.');
    }

    // Urutan hanya ditukar di dalam kategori yang sama
    private function geser(int $id, int $arah): void
    {
        $produk = Produk::findOrFail($id);

        $ids = Produk::where('kategori_produk_id', $produk->kategori_produk_id)
            ->orderBy('urutan')->orderBy('id')->pluck('id')->all();

        $i = array_search($id, $ids, true);
        $j = $i === false ? false : $i + $arah;

        if ($i === false || ! isset($ids[$j])) {
            return;
        }

        [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];

        foreach ($ids as $n => $produkId) {
            Produk::whereKey($produkId)->update(['urutan' => $n + 1]);
        }
    }

    public function render()
    {
        $produks = Produk::with('kategori')
            ->when($this->cari !== '', fn ($q) => $q->where('nama', 'like', '%'.$this->cari.'%'))
            ->when($this->kategori !== '', fn ($q) => $q->where('kategori_produk_id', $this->kategori))
            ->orderBy(
                KategoriProduk::select('urutan')->whereColumn('kategori_produks.id', 'produks.kategori_produk_id')
            )
            ->orderBy('urutan')
            ->orderBy('id')
            ->paginate(10);

        return view('livewire.admin.produk.produk-index', [
            'produks'   => $produks,
            'kategoris' => KategoriProduk::orderBy('urutan')->orderBy('id')->get(),
        ]);
    }
}