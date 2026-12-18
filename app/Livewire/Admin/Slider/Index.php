<?php

namespace App\Livewire\Admin\Slider;

use App\Livewire\Concerns\PesanValidasi;
use App\Models\Slider;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
#[Title('Slider')]
class Index extends Component
{
    use WithFileUploads, PesanValidasi;

    public bool $showForm = false;
    public ?int $editId = null;
    public string $judul = '';
    public string $url = '';
    public bool $aktif = true;
    public $gambar = null;
    public ?string $gambarLama = null;

    protected function rules(): array
    {
        return [
            'judul'  => ['nullable', 'string', 'max:150'],
            'url'    => ['nullable', 'string', 'max:255'],
            'aktif'  => ['boolean'],
            'gambar' => [$this->editId ? 'nullable' : 'required', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    protected function validationAttributes(): array
    {
        return ['judul' => 'Judul', 'url' => 'Tautan', 'gambar' => 'Gambar'];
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
        $slider = Slider::findOrFail($id);

        $this->kosongkanForm();
        $this->editId = $slider->id;
        $this->judul = $slider->judul ?? '';
        $this->url = $slider->url ?? '';
        $this->aktif = $slider->aktif;
        $this->gambarLama = $slider->gambar_url;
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
            'judul' => $this->judul ?: null,
            'url'   => $this->url ?: null,
            'aktif' => $this->aktif,
        ];

        $path = $this->gambar ? $this->gambar->store('sliders', 'public') : null;

        if ($this->editId) {
            $slider = Slider::findOrFail($this->editId);
            if ($path) {
                Storage::disk('public')->delete($slider->gambar);
                $data['gambar'] = $path;
            }
            $slider->update($data);
            $pesan = 'Slider berhasil diperbarui.';
        } else {
            Slider::create($data + [
                'gambar' => $path,
                'urutan' => (Slider::max('urutan') ?? 0) + 1,
            ]);
            $pesan = 'Slider berhasil ditambahkan.';
        }

        $this->tutup();
        $this->dispatch('notif', pesan: $pesan);
    }

    public function toggleAktif(int $id): void
    {
        $slider = Slider::findOrFail($id);
        $slider->update(['aktif' => ! $slider->aktif]);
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
        $slider = Slider::findOrFail($id);
        Storage::disk('public')->delete($slider->gambar);
        $slider->delete();

        $this->dispatch('notif', pesan: 'Slider dihapus.');
    }

    private function geser(int $id, int $arah): void
    {
        $ids = Slider::orderBy('urutan')->orderBy('id')->pluck('id')->all();
        $i = array_search($id, $ids, true);
        $j = $i === false ? false : $i + $arah;

        if ($i === false || ! isset($ids[$j])) {
            return;
        }

        [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];

        foreach ($ids as $n => $sliderId) {
            Slider::whereKey($sliderId)->update(['urutan' => $n + 1]);
        }
    }

    private function kosongkanForm(): void
    {
        $this->reset(['editId', 'judul', 'url', 'aktif', 'gambar', 'gambarLama']);
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.slider.index', [
            'sliders' => Slider::orderBy('urutan')->orderBy('id')->get(),
        ]);
    }
}