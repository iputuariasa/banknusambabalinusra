<?php

namespace App\Livewire\Admin\Publikasi;

use App\Livewire\Concerns\PesanValidasi;
use App\Models\KategoriLaporan;
use App\Models\Laporan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
#[Title('Laporan Publikasi')]
class LaporanIndex extends Component
{
    use WithFileUploads, WithPagination, PesanValidasi;

    private const EKSTENSI = ['pdf', 'doc', 'docx', 'xls', 'xlsx'];

    public string $cari = '';
    public string $filterKategori = '';
    public string $filterTahun = '';

    public bool $showForm = false;
    public ?int $editId = null;
    public ?int $kategori_laporan_id = null;
    public int $tahun = 0;
    public string $judul = '';
    public string $deskripsi = '';
    public bool $aktif = true;
    public $berkas = null;
    public ?string $berkasLama = null;

    public function updatingCari(): void
    {
        $this->resetPage();
    }

    public function updatingFilterKategori(): void
    {
        $this->resetPage();
    }

    public function updatingFilterTahun(): void
    {
        $this->resetPage();
    }

    protected function rules(): array
    {
        return [
            'kategori_laporan_id' => ['required', Rule::exists('kategori_laporans', 'id')],
            'tahun'               => ['required', 'integer', 'between:2000,'.(now()->year + 1)],
            'judul'               => ['required', 'string', 'max:200'],
            'deskripsi'           => ['nullable', 'string', 'max:1000'],
            'aktif'               => ['boolean'],
            'berkas'              => [$this->editId ? 'nullable' : 'required', 'mimes:pdf,doc,docx,xls,xlsx', 'max:10240'],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'kategori_laporan_id' => 'Kategori', 'tahun' => 'Tahun', 'judul' => 'Judul',
            'deskripsi' => 'Deskripsi', 'berkas' => 'File',
        ];
    }

    public function updatedBerkas(): void
    {
        try {
            $this->validateOnly('berkas');
        } catch (ValidationException $e) {
            $this->reset('berkas');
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
        $laporan = Laporan::findOrFail($id);

        $this->kosongkanForm();
        $this->editId = $laporan->id;
        $this->kategori_laporan_id = $laporan->kategori_laporan_id;
        $this->tahun = $laporan->tahun;
        $this->judul = $laporan->judul;
        $this->deskripsi = $laporan->deskripsi ?? '';
        $this->aktif = $laporan->aktif;
        $this->berkasLama = $laporan->file;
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

        $laporan = $this->editId ? Laporan::findOrFail($this->editId) : new Laporan();

        $data = [
            'kategori_laporan_id' => $this->kategori_laporan_id,
            'tahun'               => $this->tahun,
            'judul'               => $this->judul,
            'deskripsi'           => $this->deskripsi ?: null,
            'aktif'               => $this->aktif,
        ];

        if ($this->berkas) {
            $ext = strtolower($this->berkas->getClientOriginalExtension());

            if (! in_array($ext, self::EKSTENSI, true)) {
                $this->addError('berkas', 'Format file tidak didukung.');

                return;
            }

            $data['ukuran'] = $this->berkas->getSize();
            $data['file'] = $this->berkas->storeAs('laporan', Str::random(40).'.'.$ext, 'public');

            if ($laporan->file) {
                Storage::disk('public')->delete($laporan->file);
            }
        }

        $pesan = $laporan->exists ? 'Laporan berhasil diperbarui.' : 'Laporan berhasil ditambahkan.';

        $laporan->fill($data)->save();

        $this->tutup();
        $this->dispatch('notif', pesan: $pesan);
    }

    public function toggleAktif(int $id): void
    {
        $laporan = Laporan::findOrFail($id);
        $laporan->update(['aktif' => ! $laporan->aktif]);
    }

    public function hapus(int $id): void
    {
        $laporan = Laporan::findOrFail($id);

        if ($laporan->file) {
            Storage::disk('public')->delete($laporan->file);
        }

        $laporan->delete();
        $this->dispatch('notif', pesan: 'Laporan dihapus.');
    }

    private function kosongkanForm(): void
    {
        $this->reset(['editId', 'judul', 'deskripsi', 'aktif', 'berkas', 'berkasLama']);
        $this->kategori_laporan_id = KategoriLaporan::orderBy('urutan')->orderBy('id')->value('id');
        $this->tahun = (int) now()->year;
        $this->resetValidation();
    }

    public function render()
    {
        $laporans = Laporan::with('kategori')
            ->when($this->cari !== '', fn ($q) => $q->where('judul', 'like', '%'.$this->cari.'%'))
            ->when($this->filterKategori !== '', fn ($q) => $q->where('kategori_laporan_id', $this->filterKategori))
            ->when($this->filterTahun !== '', fn ($q) => $q->where('tahun', $this->filterTahun))
            ->orderByDesc('tahun')
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.admin.publikasi.laporan-index', [
            'laporans'  => $laporans,
            'kategoris' => KategoriLaporan::orderBy('urutan')->orderBy('id')->get(),
            'tahuns'    => Laporan::query()->distinct()->orderByDesc('tahun')->pluck('tahun'),
        ]);
    }
}