<?php

namespace App\Livewire\Admin\Publikasi;

use App\Livewire\Concerns\PesanValidasi;
use App\Models\KategoriLaporan;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.admin')]
#[Title('Kategori Laporan')]
class KategoriIndex extends Component
{
    use PesanValidasi;

    public bool $showForm = false;
    public ?int $editId = null;
    public string $nama = '';
    public bool $aktif = true;

    protected function rules(): array
    {
        return [
            'nama'  => ['required', 'string', 'max:80', Rule::unique('kategori_laporans', 'nama')->ignore($this->editId)],
            'aktif' => ['boolean'],
        ];
    }

    protected function validationAttributes(): array
    {
        return ['nama' => 'Nama kategori'];
    }

    public function buat(): void
    {
        $this->kosongkanForm();
        $this->showForm = true;
    }

    public function ubah(int $id): void
    {
        $kategori = KategoriLaporan::findOrFail($id);

        $this->kosongkanForm();
        $this->editId = $kategori->id;
        $this->nama = $kategori->nama;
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

        if ($this->editId) {
            KategoriLaporan::findOrFail($this->editId)->update(['nama' => $this->nama, 'aktif' => $this->aktif]);
            $pesan = 'Kategori berhasil diperbarui.';
        } else {
            KategoriLaporan::create([
                'nama'   => $this->nama,
                'aktif'  => $this->aktif,
                'urutan' => (KategoriLaporan::max('urutan') ?? 0) + 1,
            ]);
            $pesan = 'Kategori berhasil ditambahkan.';
        }

        $this->tutup();
        $this->dispatch('notif', pesan: $pesan);
    }

    public function toggleAktif(int $id): void
    {
        $kategori = KategoriLaporan::findOrFail($id);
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
        $kategori = KategoriLaporan::findOrFail($id);

        if ($kategori->laporans()->exists()) {
            $this->dispatch('notif', pesan: 'Kategori masih memiliki laporan, tidak bisa dihapus.');

            return;
        }

        $kategori->delete();
        $this->dispatch('notif', pesan: 'Kategori dihapus.');
    }

    private function geser(int $id, int $arah): void
    {
        $ids = KategoriLaporan::orderBy('urutan')->orderBy('id')->pluck('id')->all();
        $i = array_search($id, $ids, true);
        $j = $i === false ? false : $i + $arah;

        if ($i === false || ! isset($ids[$j])) {
            return;
        }

        [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];

        foreach ($ids as $n => $kategoriId) {
            KategoriLaporan::whereKey($kategoriId)->update(['urutan' => $n + 1]);
        }
    }

    private function kosongkanForm(): void
    {
        $this->reset(['editId', 'nama', 'aktif']);
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.publikasi.kategori-index', [
            'items' => KategoriLaporan::withCount('laporans')->orderBy('urutan')->orderBy('id')->get(),
        ]);
    }
}