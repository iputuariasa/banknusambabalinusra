<?php

namespace App\Livewire\Admin\Beranda;

use App\Models\Mitra;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
class MitraIndex extends Component
{
    use WithFileUploads;

    // Perusahaan induk
    public string $indukNama = '';
    public string $indukDeskripsi = '';
    public string $indukTautan = '';
    public $indukLogo = null;
    public ?string $indukLogoLama = null;

    // Mitra
    public bool $showForm = false;
    public ?int $editId = null;
    public string $nama = '';
    public string $tautan = '';
    public $logo = null;
    public ?string $logoLama = null;
    public bool $aktif = true;

    public function mount(): void
    {
        if ($induk = Mitra::induk()->first()) {
            $this->indukNama = $induk->nama;
            $this->indukDeskripsi = $induk->deskripsi ?? '';
            $this->indukTautan = $induk->tautan ?? '';
            $this->indukLogoLama = $induk->logo;
        }
    }

    /* ---------- Perusahaan induk ---------- */

    public function simpanInduk(): void
    {
        $data = $this->validate([
            'indukNama' => 'required|string|max:150',
            'indukDeskripsi' => 'nullable|string|max:300',
            'indukTautan' => ['nullable', 'max:255', 'regex:#^(https?://|/)#'],
            'indukLogo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
        ], [
            'indukTautan.regex' => 'Tautan harus diawali / atau http(s)://',
        ]);

        $induk = Mitra::induk()->first() ?? new Mitra(['jenis' => 'induk', 'urutan' => 0]);

        $induk->fill([
            'nama' => $data['indukNama'],
            'deskripsi' => $data['indukDeskripsi'] ?: null,
            'tautan' => $data['indukTautan'] ?: null,
            'aktif' => true,
        ]);

        if ($this->indukLogo) {
            if ($induk->logo) {
                Storage::disk('public')->delete($induk->logo);
            }
            $induk->logo = $this->indukLogo->store('mitra', 'public');
        }

        $induk->save();

        $this->indukLogo = null;
        $this->indukLogoLama = $induk->logo;
        session()->flash('induk_ok', 'Perusahaan induk tersimpan.');
    }

    public function hapusIndukLogo(): void
    {
        if ($induk = Mitra::induk()->first()) {
            if ($induk->logo) {
                Storage::disk('public')->delete($induk->logo);
            }
            $induk->update(['logo' => null]);
        }

        $this->indukLogo = null;
        $this->indukLogoLama = null;
    }

    /* ---------- Mitra ---------- */

    public function buat(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function ubah(int $id): void
    {
        $this->resetForm();
        $item = Mitra::mitra()->findOrFail($id);

        $this->editId = $item->id;
        $this->nama = $item->nama;
        $this->tautan = $item->tautan ?? '';
        $this->logoLama = $item->logo;
        $this->aktif = $item->aktif;
        $this->showForm = true;
    }

    public function simpan(): void
    {
        $data = $this->validate([
            'nama' => 'required|string|max:150',
            'tautan' => ['nullable', 'max:255', 'regex:#^(https?://|/)#'],
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'aktif' => 'boolean',
        ], [
            'tautan.regex' => 'Tautan harus diawali / atau http(s)://',
        ]);

        $item = $this->editId
            ? Mitra::mitra()->findOrFail($this->editId)
            : new Mitra(['jenis' => 'mitra', 'urutan' => (int) Mitra::mitra()->max('urutan') + 1]);

        $item->fill([
            'nama' => $data['nama'],
            'tautan' => $data['tautan'] ?: null,
            'aktif' => $data['aktif'],
        ]);

        if ($this->logo) {
            if ($item->logo) {
                Storage::disk('public')->delete($item->logo);
            }
            $item->logo = $this->logo->store('mitra', 'public');
        }

        $item->save();
        $this->tutup();
    }

    public function hapusLogo(): void
    {
        if ($this->editId && $this->logoLama) {
            Storage::disk('public')->delete($this->logoLama);
            Mitra::mitra()->whereKey($this->editId)->update(['logo' => null]);
        }

        $this->logo = null;
        $this->logoLama = null;
    }

    public function toggleAktif(int $id): void
    {
        $item = Mitra::mitra()->findOrFail($id);
        $item->update(['aktif' => ! $item->aktif]);
    }

    public function naik(int $id): void
    {
        $this->geser($id, -1);
    }

    public function turun(int $id): void
    {
        $this->geser($id, 1);
    }

    protected function geser(int $id, int $arah): void
    {
        $ids = Mitra::mitra()->orderBy('urutan')->orderBy('id')->pluck('id')->all();
        $i = array_search($id, $ids, true);

        if ($i === false || ! isset($ids[$i + $arah])) {
            return;
        }

        [$ids[$i], $ids[$i + $arah]] = [$ids[$i + $arah], $ids[$i]];

        foreach ($ids as $n => $mid) {
            Mitra::whereKey($mid)->update(['urutan' => $n + 1]);
        }
    }

    public function hapus(int $id): void
    {
        $item = Mitra::mitra()->findOrFail($id);

        if ($item->logo) {
            Storage::disk('public')->delete($item->logo);
        }

        $item->delete();
    }

    public function tutup(): void
    {
        $this->resetForm();
    }

    protected function resetForm(): void
    {
        $this->reset(['showForm', 'editId', 'nama', 'tautan', 'logo', 'logoLama', 'aktif']);
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.beranda.mitra-index', [
            'items' => Mitra::mitra()->orderBy('urutan')->orderBy('id')->get(),
        ]);
    }
}