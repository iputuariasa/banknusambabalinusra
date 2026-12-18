<?php

namespace App\Livewire\Admin\Lokasi;

use App\Models\Cabang;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.admin')]
#[Title('Jaringan Kantor')]
class CabangIndex extends Component
{
    public function toggleAktif(int $id): void
    {
        $cabang = Cabang::findOrFail($id);
        $cabang->update(['aktif' => ! $cabang->aktif]);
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
        Cabang::findOrFail($id)->delete();
        $this->dispatch('notif', pesan: 'Kantor dihapus.');
    }

    // Urutan hanya ditukar di dalam jenis yang sama
    private function geser(int $id, int $arah): void
    {
        $cabang = Cabang::findOrFail($id);

        $ids = Cabang::where('jenis', $cabang->jenis)
            ->orderBy('urutan')->orderBy('id')->pluck('id')->all();

        $i = array_search($id, $ids, true);
        $j = $i === false ? false : $i + $arah;

        if ($i === false || ! isset($ids[$j])) {
            return;
        }

        [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];

        foreach ($ids as $n => $cabangId) {
            Cabang::whereKey($cabangId)->update(['urutan' => $n + 1]);
        }
    }

    public function render()
    {
        return view('livewire.admin.lokasi.cabang-index', [
            'grup' => Cabang::orderBy('urutan')->orderBy('id')->get()->groupBy('jenis'),
        ]);
    }
}