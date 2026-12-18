<?php

namespace App\Livewire\Admin\Pengaduan;

use App\Livewire\Concerns\PesanValidasi;
use App\Models\Pengaduan as ModelPengaduan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
#[Title('Pengaduan')]
class PengaduanIndex extends Component
{
    use WithPagination, PesanValidasi;

    public string $cari = '';
    public string $filterStatus = '';

    public ?int $detailId = null;
    public string $status = 'baru';
    public string $tindak_lanjut = '';

    public function updatingCari(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function lihat(int $id): void
    {
        $p = ModelPengaduan::findOrFail($id);

        $this->detailId = $p->id;
        $this->status = $p->status;
        $this->tindak_lanjut = $p->tindak_lanjut ?? '';
        $this->resetValidation();
    }

    public function tutup(): void
    {
        $this->detailId = null;
        $this->status = 'baru';
        $this->tindak_lanjut = '';
        $this->resetValidation();
    }

    public function simpan(): void
    {
        $this->validate([
            'status'        => ['required', Rule::in(array_keys(ModelPengaduan::STATUS))],
            'tindak_lanjut' => ['nullable', 'string', 'max:3000'],
        ]);

        ModelPengaduan::findOrFail($this->detailId)->update([
            'status'        => $this->status,
            'tindak_lanjut' => $this->tindak_lanjut ?: null,
        ]);

        $this->dispatch('notif', pesan: 'Pengaduan berhasil diperbarui.');
    }

    public function hapus(int $id): void
    {
        $p = ModelPengaduan::findOrFail($id);

        if ($p->tanda_tangan) {
            Storage::disk('local')->delete($p->tanda_tangan);
        }

        $p->delete();

        if ($this->detailId === $id) {
            $this->tutup();
        }

        $this->dispatch('notif', pesan: 'Pengaduan dihapus.');
    }

    public function render()
    {
        $daftar = ModelPengaduan::query()
            ->when($this->cari !== '', fn ($q) => $q->where(function ($w) {
                $w->where('nomor_register', 'like', '%'.$this->cari.'%')
                  ->orWhere('nama', 'like', '%'.$this->cari.'%')
                  ->orWhere('nomor_rekening', 'like', '%'.$this->cari.'%');
            }))
            ->when($this->filterStatus !== '', fn ($q) => $q->where('status', $this->filterStatus))
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.admin.pengaduan.pengaduan-index', [
            'daftar' => $daftar,
            'detail' => $this->detailId ? ModelPengaduan::find($this->detailId) : null,
        ]);
    }
}