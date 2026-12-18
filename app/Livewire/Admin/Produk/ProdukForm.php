<?php

namespace App\Livewire\Admin\Produk;

use App\Livewire\Concerns\PesanValidasi;
use App\Models\KategoriProduk;
use App\Models\Produk;
use App\Support\HtmlBersih;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
#[Title('Produk')]
class ProdukForm extends Component
{
    use WithFileUploads, PesanValidasi;

    public ?int $produkId = null;
    public ?int $kategori_produk_id = null;
    public string $nama = '';
    public string $deskripsi = '';
    public bool $aktif = true;

    public $logoBaru = null;
    public $coverBaru = null;
    public ?string $logoSaatIni = null;
    public ?string $coverSaatIni = null;

    public function mount($produk = null): void
    {
        if ($produk) {
            $p = Produk::findOrFail($produk);

            $this->produkId = $p->id;
            $this->kategori_produk_id = $p->kategori_produk_id;
            $this->nama = $p->nama;
            $this->deskripsi = $p->deskripsi ?? '';
            $this->aktif = $p->aktif;
            $this->logoSaatIni = $p->logo;
            $this->coverSaatIni = $p->cover;

            return;
        }

        $this->kategori_produk_id = request()->integer('kategori')
            ?: KategoriProduk::orderBy('urutan')->orderBy('id')->value('id');
    }

    protected function rules(): array
    {
        return [
            'kategori_produk_id' => ['required', Rule::exists('kategori_produks', 'id')],
            'nama'               => ['required', 'string', 'max:120'],
            'deskripsi'          => ['nullable', 'string', 'max:200000'],
            'aktif'              => ['boolean'],
            'logoBaru'           => ['nullable', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'coverBaru'          => ['nullable', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'kategori_produk_id' => 'Kategori', 'nama' => 'Nama produk', 'deskripsi' => 'Deskripsi',
            'logoBaru' => 'Logo', 'coverBaru' => 'Cover',
        ];
    }

    public function updatedLogoBaru(): void
    {
        $this->cekUnggahan('logoBaru');
    }

    public function updatedCoverBaru(): void
    {
        $this->cekUnggahan('coverBaru');
    }

    private function cekUnggahan(string $properti): void
    {
        try {
            $this->validateOnly($properti);
        } catch (ValidationException $e) {
            $this->reset($properti);
            throw $e;
        }
    }

    public function simpan()
    {
        $this->validate();

        $produk = $this->produkId ? Produk::findOrFail($this->produkId) : new Produk();

        $data = [
            'kategori_produk_id' => $this->kategori_produk_id,
            'nama'               => $this->nama,
            'deskripsi'          => HtmlBersih::bersihkan($this->deskripsi),
            'aktif'              => $this->aktif,
        ];

        if (! $produk->exists) {
            $data['slug'] = $this->buatSlug($this->nama);
            $data['urutan'] = $this->urutanBerikut((int) $this->kategori_produk_id);
        } elseif ((int) $produk->kategori_produk_id !== (int) $this->kategori_produk_id) {
            $data['urutan'] = $this->urutanBerikut((int) $this->kategori_produk_id);
        }

        if ($this->logoBaru) {
            if ($produk->logo) {
                Storage::disk('public')->delete($produk->logo);
            }
            $data['logo'] = $this->logoBaru->store('produk/logo', 'public');
        }

        if ($this->coverBaru) {
            if ($produk->cover) {
                Storage::disk('public')->delete($produk->cover);
            }
            $data['cover'] = $this->coverBaru->store('produk/cover', 'public');
        }

        $baru = ! $produk->exists;
        $produk->fill($data)->save();

        if ($baru) {
            session()->flash('notif', 'Produk berhasil ditambahkan.');

            return redirect()->route('admin.produk.index');
        }

        $this->logoSaatIni = $produk->logo;
        $this->coverSaatIni = $produk->cover;
        $this->reset(['logoBaru', 'coverBaru']);
        $this->dispatch('notif', pesan: 'Produk berhasil disimpan.');
    }

    public function hapusLogo(): void
    {
        $this->hapusGambar('logo', 'logoSaatIni');
    }

    public function hapusCover(): void
    {
        $this->hapusGambar('cover', 'coverSaatIni');
    }

    private function hapusGambar(string $kolom, string $properti): void
    {
        if (! $this->produkId) {
            return;
        }

        $produk = Produk::findOrFail($this->produkId);

        if ($produk->{$kolom}) {
            Storage::disk('public')->delete($produk->{$kolom});
        }

        $produk->update([$kolom => null]);
        $this->{$properti} = null;
    }

    private function buatSlug(string $nama): string
    {
        $dasar = Str::slug($nama) ?: 'produk';
        $slug = $dasar;
        $i = 2;

        while (Produk::where('slug', $slug)->exists()) {
            $slug = $dasar.'-'.$i++;
        }

        return $slug;
    }

    private function urutanBerikut(int $kategoriId): int
    {
        return (Produk::where('kategori_produk_id', $kategoriId)->max('urutan') ?? 0) + 1;
    }

    public function render()
    {
        return view('livewire.admin.produk.produk-form', [
            'kategoris' => KategoriProduk::orderBy('urutan')->orderBy('id')->get(),
        ]);
    }
}