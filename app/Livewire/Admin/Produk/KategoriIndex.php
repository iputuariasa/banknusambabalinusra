<?php

namespace App\Livewire\Admin\Produk;

use App\Livewire\Concerns\PesanValidasi;
use App\Models\KategoriProduk;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.admin')]
#[Title('Kategori Produk')]
class KategoriIndex extends Component
{
    use PesanValidasi;

    public const IKON = [
        'banknotes'           => 'Uang',
        'building-library'    => 'Gedung bank',
        'credit-card'         => 'Kartu',
        'wallet'              => 'Dompet',
        'briefcase'           => 'Koper usaha',
        'home'                => 'Rumah',
        'chart-bar'           => 'Grafik',
        'shield-check'        => 'Perisai',
        'device-phone-mobile' => 'Ponsel',
        'squares-2x2'         => 'Umum',
    ];

    public bool $showForm = false;
    public ?int $editId = null;
    public string $nama = '';
    public string $ikon = 'squares-2x2';
    public string $deskripsi = '';
    public bool $aktif = true;

    protected function rules(): array
    {
        return [
            'nama'      => ['required', 'string', 'max:80', Rule::unique('kategori_produks', 'nama')->ignore($this->editId)],
            'ikon'      => ['required', Rule::in(array_keys(self::IKON))],
            'deskripsi' => ['nullable', 'string', 'max:300'],
            'aktif'     => ['boolean'],
        ];
    }

    protected function validationAttributes(): array
    {
        return ['nama' => 'Nama kategori', 'ikon' => 'Ikon', 'deskripsi' => 'Deskripsi'];
    }

    public function buat(): void
    {
        $this->kosongkanForm();
        $this->showForm = true;
    }

    public function ubah(int $id): void
    {
        $kategori = KategoriProduk::findOrFail($id);

        $this->kosongkanForm();
        $this->editId = $kategori->id;
        $this->nama = $kategori->nama;
        $this->ikon = $kategori->ikon;
        $this->deskripsi = $kategori->deskripsi ?? '';
        $this->aktif = $kategori->aktif;
        $this->showForm = true;
    }

    public function tutup(): void
    {
        $this->showForm = false;
        $this->kosongkanForm();
    }

    public function simpan(): void
    {
        $this->validate();

        $data = [
            'nama'      => $this->nama,
            'ikon'      => $this->ikon,
            'deskripsi' => $this->deskripsi ?: null,
            'aktif'     => $this->aktif,
        ];

        if ($this->editId) {
            // Slug tidak diubah agar alamat halaman tidak berubah
            KategoriProduk::findOrFail($this->editId)->update($data);
            $pesan = 'Kategori berhasil diperbarui.';
        } else {
            KategoriProduk::create($data + [
                'slug'   => $this->buatSlug($this->nama),
                'urutan' => (KategoriProduk::max('urutan') ?? 0) + 1,
            ]);
            $pesan = 'Kategori berhasil ditambahkan.';
        }

        $this->tutup();
        $this->dispatch('notif', pesan: $pesan);
    }

    public function toggleAktif(int $id): void
    {
        $kategori = KategoriProduk::findOrFail($id);
        $kategori->update(['aktif' => ! $kategori->aktif]);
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
        $kategori = KategoriProduk::findOrFail($id);

        // Aman untuk nanti: kategori yang masih punya produk tidak boleh dihapus
        if (method_exists($kategori, 'produks') && $kategori->produks()->exists()) {
            $this->dispatch('notif', pesan: 'Kategori masih memiliki produk, tidak bisa dihapus.');

            return;
        }

        $kategori->delete();
        $this->dispatch('notif', pesan: 'Kategori dihapus.');
    }

    private function buatSlug(string $nama): string
    {
        $dasar = Str::slug($nama) ?: 'kategori';
        $slug = $dasar;
        $i = 2;

        while (KategoriProduk::where('slug', $slug)->exists()) {
            $slug = $dasar.'-'.$i++;
        }

        return $slug;
    }

    private function geser(int $id, int $arah): void
    {
        $ids = KategoriProduk::orderBy('urutan')->orderBy('id')->pluck('id')->all();
        $i = array_search($id, $ids, true);
        $j = $i === false ? false : $i + $arah;

        if ($i === false || ! isset($ids[$j])) {
            return;
        }

        [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];

        foreach ($ids as $n => $kategoriId) {
            KategoriProduk::whereKey($kategoriId)->update(['urutan' => $n + 1]);
        }
    }

    private function kosongkanForm(): void
    {
        $this->reset(['editId', 'nama', 'ikon', 'deskripsi', 'aktif']);
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.produk.kategori-index', [
            'items' => KategoriProduk::orderBy('urutan')->orderBy('id')->get(),
        ]);
    }
}