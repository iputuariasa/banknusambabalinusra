<?php

namespace App\Livewire\Admin\Beranda;

use App\Models\LangkahPengajuan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
class LangkahIndex extends Component
{
    use WithFileUploads;

    public const IKON = [
        'check-circle' => 'Centang',
        'cursor-arrow-rays' => 'Pilih / klik',
        'document-text' => 'Dokumen',
        'clipboard-document-check' => 'Berkas lengkap',
        'identification' => 'Identitas',
        'paper-airplane' => 'Kirim',
        'phone' => 'Telepon',
        'chat-bubble-left-right' => 'Percakapan',
        'envelope' => 'Surat',
        'user-group' => 'Petugas',
        'banknotes' => 'Dana',
        'clock' => 'Proses / waktu',
        'shield-check' => 'Aman',
    ];

    public bool $showForm = false;
    public ?int $editId = null;

    public string $judul = '';
    public string $deskripsi = '';
    public $gambar = null;
    public ?string $gambarLama = null;
    public string $ikon = 'check-circle';
    public bool $aktif = true;

    public function buat(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function ubah(int $id): void
    {
        $this->resetForm();
        $item = LangkahPengajuan::findOrFail($id);

        $this->editId = $item->id;
        $this->judul = $item->judul;
        $this->deskripsi = $item->deskripsi ?? '';
        $this->gambarLama = $item->gambar;
        $this->ikon = $item->ikon;
        $this->aktif = $item->aktif;
        $this->showForm = true;
    }

    public function simpan(): void
    {
        $data = $this->validate([
            'judul' => 'required|string|max:150',
            'deskripsi' => 'nullable|string|max:300',
            'gambar' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'ikon' => ['required', Rule::in(array_keys(self::IKON))],
            'aktif' => 'boolean',
        ]);

        $item = $this->editId
            ? LangkahPengajuan::findOrFail($this->editId)
            : new LangkahPengajuan(['urutan' => (int) LangkahPengajuan::max('urutan') + 1]);

        $item->fill([
            'judul' => $data['judul'],
            'deskripsi' => $data['deskripsi'] ?: null,
            'ikon' => $data['ikon'],
            'aktif' => $data['aktif'],
        ]);

        if ($this->gambar) {
            if ($item->gambar) {
                Storage::disk('public')->delete($item->gambar);
            }
            $item->gambar = $this->gambar->store('langkah', 'public');
        }

        $item->save();
        $this->tutup();
    }

    public function hapusGambar(): void
    {
        if ($this->editId && $this->gambarLama) {
            Storage::disk('public')->delete($this->gambarLama);
            LangkahPengajuan::whereKey($this->editId)->update(['gambar' => null]);
        }

        $this->gambar = null;
        $this->gambarLama = null;
    }

    public function toggleAktif(int $id): void
    {
        $item = LangkahPengajuan::findOrFail($id);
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
        $ids = LangkahPengajuan::orderBy('urutan')->orderBy('id')->pluck('id')->all();
        $i = array_search($id, $ids, true);

        if ($i === false || ! isset($ids[$i + $arah])) {
            return;
        }

        [$ids[$i], $ids[$i + $arah]] = [$ids[$i + $arah], $ids[$i]];

        foreach ($ids as $n => $kid) {
            LangkahPengajuan::whereKey($kid)->update(['urutan' => $n + 1]);
        }
    }

    public function hapus(int $id): void
    {
        $item = LangkahPengajuan::findOrFail($id);

        if ($item->gambar) {
            Storage::disk('public')->delete($item->gambar);
        }

        $item->delete();
    }

    public function tutup(): void
    {
        $this->resetForm();
    }

    protected function resetForm(): void
    {
        $this->reset();
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.beranda.langkah-index', [
            'items' => LangkahPengajuan::orderBy('urutan')->orderBy('id')->get(),
        ]);
    }
}