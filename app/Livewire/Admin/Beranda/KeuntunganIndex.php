<?php

namespace App\Livewire\Admin\Beranda;

use App\Livewire\Concerns\PesanValidasi;
use App\Models\Keuntungan;
use App\Models\Pengaturan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
#[Title('Keuntungan')]
class KeuntunganIndex extends Component
{
    use WithFileUploads, PesanValidasi;

    public const IKON = [
        'gift'                => 'Hadiah',
        'shield-check'        => 'Perisai (aman / dijamin)',
        'map-pin'             => 'Lokasi',
        'bolt'                => 'Petir (cepat)',
        'banknotes'           => 'Uang',
        'credit-card'         => 'Kartu',
        'building-library'    => 'Gedung bank',
        'heart'               => 'Hati',
        'star'                => 'Bintang',
        'sparkles'            => 'Kilau',
        'clock'               => 'Jam',
        'users'               => 'Orang',
        'lock-closed'         => 'Gembok',
        'check-badge'         => 'Lencana',
        'hand-thumb-up'       => 'Jempol',
        'device-phone-mobile' => 'Ponsel',
    ];

    // Judul bagian
    public string $judulBagian = '';

    // Form kartu
    public bool $showForm = false;
    public ?int $editId = null;
    public string $judul = '';
    public string $deskripsi = '';
    public string $ikon = 'sparkles';
    public string $tautan = '';
    public bool $aktif = true;
    public $gambar = null;
    public ?string $gambarLama = null;

    public function mount(): void
    {
        $this->judulBagian = (string) Pengaturan::ambil('beranda.keuntungan_judul', '');
    }

    protected function rules(): array
    {
        return [
            'judul'     => ['required', 'string', 'max:120'],
            'deskripsi' => ['nullable', 'string', 'max:300'],
            'ikon'      => ['required', Rule::in(array_keys(self::IKON))],
            'tautan'    => ['nullable', 'string', 'max:255', 'regex:#^(/|https?://)#'],
            'aktif'     => ['boolean'],
            'gambar'    => ['nullable', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'judul' => 'Judul', 'deskripsi' => 'Deskripsi', 'ikon' => 'Ikon',
            'tautan' => 'Tautan', 'gambar' => 'Gambar', 'judulBagian' => 'Judul bagian',
        ];
    }

    public function simpanJudul(): void
    {
        $this->validate(['judulBagian' => ['nullable', 'string', 'max:200']]);

        Pengaturan::simpan('beranda.keuntungan_judul', trim($this->judulBagian) ?: null);

        $this->dispatch('notif', pesan: 'Judul bagian berhasil disimpan.');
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
        $k = Keuntungan::findOrFail($id);

        $this->kosongkanForm();
        $this->editId = $k->id;
        $this->judul = $k->judul;
        $this->deskripsi = $k->deskripsi ?? '';
        $this->ikon = $k->ikon;
        $this->tautan = $k->tautan ?? '';
        $this->aktif = $k->aktif;
        $this->gambarLama = $k->gambar;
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

        $k = $this->editId ? Keuntungan::findOrFail($this->editId) : new Keuntungan();

        $data = [
            'judul'     => $this->judul,
            'deskripsi' => $this->deskripsi ?: null,
            'ikon'      => $this->ikon,
            'tautan'    => $this->tautan ?: null,
            'aktif'     => $this->aktif,
        ];

        if ($this->gambar) {
            if ($k->gambar) {
                Storage::disk('public')->delete($k->gambar);
            }
            $data['gambar'] = $this->gambar->store('keuntungan', 'public');
        }

        if (! $k->exists) {
            $data['urutan'] = (Keuntungan::max('urutan') ?? 0) + 1;
        }

        $pesan = $k->exists ? 'Keuntungan berhasil diperbarui.' : 'Keuntungan berhasil ditambahkan.';

        $k->fill($data)->save();

        $this->tutup();
        $this->dispatch('notif', pesan: $pesan);
    }

    public function hapusGambar(): void
    {
        if (! $this->editId) {
            return;
        }

        $k = Keuntungan::findOrFail($this->editId);

        if ($k->gambar) {
            Storage::disk('public')->delete($k->gambar);
        }

        $k->update(['gambar' => null]);
        $this->gambarLama = null;
    }

    public function toggleAktif(int $id): void
    {
        $k = Keuntungan::findOrFail($id);
        $k->update(['aktif' => ! $k->aktif]);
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
        $k = Keuntungan::findOrFail($id);

        if ($k->gambar) {
            Storage::disk('public')->delete($k->gambar);
        }

        $k->delete();
        $this->dispatch('notif', pesan: 'Keuntungan dihapus.');
    }

    private function geser(int $id, int $arah): void
    {
        $ids = Keuntungan::orderBy('urutan')->orderBy('id')->pluck('id')->all();
        $i = array_search($id, $ids, true);
        $j = $i === false ? false : $i + $arah;

        if ($i === false || ! isset($ids[$j])) {
            return;
        }

        [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];

        foreach ($ids as $n => $kId) {
            Keuntungan::whereKey($kId)->update(['urutan' => $n + 1]);
        }
    }

    private function kosongkanForm(): void
    {
        $this->reset(['editId', 'judul', 'deskripsi', 'ikon', 'tautan', 'aktif', 'gambar', 'gambarLama']);
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.beranda.keuntungan-index', [
            'items' => Keuntungan::orderBy('urutan')->orderBy('id')->get(),
        ]);
    }
}