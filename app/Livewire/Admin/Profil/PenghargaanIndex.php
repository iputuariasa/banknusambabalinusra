<?php

namespace App\Livewire\Admin\Profil;

use App\Livewire\Concerns\PesanValidasi;
use App\Models\Penghargaan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
#[Title('Penghargaan')]
class PenghargaanIndex extends Component
{
    use WithFileUploads, PesanValidasi;

    public bool $showForm = false;
    public ?int $editId = null;
    public string $judul = '';
    public string $pemberi = '';
    public int $tahun = 0;
    public string $deskripsi = '';
    public bool $aktif = true;
    public $gambar = null;
    public ?string $gambarLama = null;

    protected function rules(): array
    {
        return [
            'judul'     => ['required', 'string', 'max:200'],
            'pemberi'   => ['nullable', 'string', 'max:150'],
            'tahun'     => ['required', 'integer', 'between:2000,'.(now()->year + 1)],
            'deskripsi' => ['nullable', 'string', 'max:600'],
            'aktif'     => ['boolean'],
            'gambar'    => ['nullable', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'judul' => 'Judul', 'pemberi' => 'Pemberi penghargaan', 'tahun' => 'Tahun',
            'deskripsi' => 'Deskripsi', 'gambar' => 'Gambar',
        ];
    }

    public function updatedGambar(): void
    {
        try {
            $this->validateOnly('gambar');
        } catch (ValidationException $e) {
            $this->reset('gambar');
            throw $e;
        }
    }

    public function buat(): void
    {
        $this->kosongkanForm();
        $this->showForm = true;
    }

    public function ubah(int $id): void
    {
        $p = Penghargaan::findOrFail($id);

        $this->kosongkanForm();
        $this->editId = $p->id;
        $this->judul = $p->judul;
        $this->pemberi = $p->pemberi ?? '';
        $this->tahun = $p->tahun;
        $this->deskripsi = $p->deskripsi ?? '';
        $this->aktif = $p->aktif;
        $this->gambarLama = $p->gambar;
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

        $penghargaan = $this->editId ? Penghargaan::findOrFail($this->editId) : new Penghargaan();

        $data = [
            'judul'     => $this->judul,
            'pemberi'   => $this->pemberi ?: null,
            'tahun'     => $this->tahun,
            'deskripsi' => $this->deskripsi ?: null,
            'aktif'     => $this->aktif,
        ];

        if ($this->gambar) {
            if ($penghargaan->gambar) {
                Storage::disk('public')->delete($penghargaan->gambar);
            }
            $data['gambar'] = $this->gambar->store('penghargaan', 'public');
        }

        $pesan = $penghargaan->exists ? 'Penghargaan berhasil diperbarui.' : 'Penghargaan berhasil ditambahkan.';

        $penghargaan->fill($data)->save();

        $this->tutup();
        $this->dispatch('notif', pesan: $pesan);
    }

    public function hapusGambar(): void
    {
        if (! $this->editId) {
            return;
        }

        $penghargaan = Penghargaan::findOrFail($this->editId);

        if ($penghargaan->gambar) {
            Storage::disk('public')->delete($penghargaan->gambar);
        }

        $penghargaan->update(['gambar' => null]);
        $this->gambarLama = null;
    }

    public function toggleAktif(int $id): void
    {
        $p = Penghargaan::findOrFail($id);
        $p->update(['aktif' => ! $p->aktif]);
    }

    public function hapus(int $id): void
    {
        $p = Penghargaan::findOrFail($id);

        if ($p->gambar) {
            Storage::disk('public')->delete($p->gambar);
        }

        $p->delete();
        $this->dispatch('notif', pesan: 'Penghargaan dihapus.');
    }

    private function kosongkanForm(): void
    {
        $this->reset(['editId', 'judul', 'pemberi', 'deskripsi', 'aktif', 'gambar', 'gambarLama']);
        $this->tahun = (int) now()->year;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.profil.penghargaan-index', [
            'items' => Penghargaan::orderByDesc('tahun')->orderByDesc('id')->get(),
        ]);
    }
}