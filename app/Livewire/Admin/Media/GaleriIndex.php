<?php

namespace App\Livewire\Admin\Media;

use App\Models\Galeri;
use App\Models\GaleriFoto;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
class GaleriIndex extends Component
{
    use WithFileUploads;

    public bool $showForm = false;
    public ?int $editId = null;

    public string $judul = '';
    public string $tanggal = '';
    public string $lokasi = '';
    public string $deskripsi = '';
    public bool $aktif = true;
    public array $fotoBaru = [];

    public function buat(): void
    {
        $this->resetForm();
        $this->tanggal = now()->toDateString();
        $this->showForm = true;
    }

    public function ubah(int $id): void
    {
        $this->resetForm();
        $item = Galeri::findOrFail($id);

        $this->editId = $item->id;
        $this->judul = $item->judul;
        $this->tanggal = $item->tanggal->toDateString();
        $this->lokasi = $item->lokasi ?? '';
        $this->deskripsi = $item->deskripsi ?? '';
        $this->aktif = $item->aktif;
        $this->showForm = true;
    }

    public function simpan(): void
    {
        $data = $this->validate([
            'judul' => 'required|string|max:150',
            'tanggal' => 'required|date',
            'lokasi' => 'nullable|string|max:150',
            'deskripsi' => 'nullable|string|max:1000',
            'aktif' => 'boolean',
            'fotoBaru' => 'array|max:20',
            'fotoBaru.*' => 'image|mimes:png,jpg,jpeg,webp|max:4096',
        ], [
            'fotoBaru.max' => 'Maksimal 20 foto sekali simpan.',
        ]);

        $galeri = Galeri::updateOrCreate(['id' => $this->editId], [
            'judul' => $data['judul'],
            'tanggal' => $data['tanggal'],
            'lokasi' => $data['lokasi'] ?: null,
            'deskripsi' => $data['deskripsi'] ?: null,
            'aktif' => $data['aktif'],
        ]);

        $urutan = (int) GaleriFoto::where('galeri_id', $galeri->id)->max('urutan');

        foreach ($this->fotoBaru as $file) {
            GaleriFoto::create([
                'galeri_id' => $galeri->id,
                'path' => $file->store('galeri', 'public'),
                'urutan' => ++$urutan,
            ]);
        }

        $this->tutup();
    }

    public function hapusFoto(int $fotoId): void
    {
        $foto = GaleriFoto::where('galeri_id', $this->editId)->findOrFail($fotoId);

        Storage::disk('public')->delete($foto->path);
        $foto->delete();
    }

    public function jadikanSampul(int $fotoId): void
    {
        $ids = GaleriFoto::where('galeri_id', $this->editId)
            ->orderBy('urutan')->orderBy('id')->pluck('id')->all();

        if (! in_array($fotoId, $ids, true)) {
            return;
        }

        $ids = array_values(array_diff($ids, [$fotoId]));
        array_unshift($ids, $fotoId);

        foreach ($ids as $n => $id) {
            GaleriFoto::whereKey($id)->update(['urutan' => $n + 1]);
        }
    }

    public function toggleAktif(int $id): void
    {
        $item = Galeri::findOrFail($id);
        $item->update(['aktif' => ! $item->aktif]);
    }

    public function hapus(int $id): void
    {
        $item = Galeri::with('fotos')->findOrFail($id);

        foreach ($item->fotos as $foto) {
            Storage::disk('public')->delete($foto->path);
        }

        $item->delete();
    }

    public function tutup(): void
    {
        $this->resetForm();
    }

    protected function resetForm(): void
    {
        $this->reset(['showForm', 'editId', 'judul', 'tanggal', 'lokasi', 'deskripsi', 'aktif', 'fotoBaru']);
        $this->resetValidation();
    }

    public function render()
    {
        $urut = fn ($q) => $q->orderBy('urutan')->orderBy('id');

        return view('livewire.admin.media.galeri-index', [
            'items' => Galeri::with(['fotos' => $urut])->orderByDesc('tanggal')->orderByDesc('id')->get(),
            'fotosEdit' => $this->editId
                ? GaleriFoto::where('galeri_id', $this->editId)->orderBy('urutan')->orderBy('id')->get()
                : collect(),
        ]);
    }
}