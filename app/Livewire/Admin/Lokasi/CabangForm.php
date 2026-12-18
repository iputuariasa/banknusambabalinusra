<?php

namespace App\Livewire\Admin\Lokasi;

use App\Livewire\Concerns\PesanValidasi;
use App\Models\Cabang;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.admin')]
#[Title('Kantor')]
class CabangForm extends Component
{
    use PesanValidasi;

    public ?int $cabangId = null;
    public string $jenis = 'cabang';
    public string $nama = '';
    public string $alamat = '';
    public string $telepon = '';
    public string $jam_operasional = '';
    public ?string $latitude = null;
    public ?string $longitude = null;
    public bool $aktif = true;

    public function mount($cabang = null): void
    {
        if (! $cabang) {
            return;
        }

        $c = Cabang::findOrFail($cabang);

        $this->cabangId = $c->id;
        $this->jenis = $c->jenis;
        $this->nama = $c->nama;
        $this->alamat = $c->alamat ?? '';
        $this->telepon = $c->telepon ?? '';
        $this->jam_operasional = $c->jam_operasional ?? '';
        $this->latitude = $c->latitude !== null ? (string) $c->latitude : null;
        $this->longitude = $c->longitude !== null ? (string) $c->longitude : null;
        $this->aktif = $c->aktif;
    }

    protected function rules(): array
    {
        return [
            'jenis'           => ['required', Rule::in(array_keys(Cabang::JENIS))],
            'nama'            => ['required', 'string', 'max:120'],
            'alamat'          => ['nullable', 'string', 'max:500'],
            'telepon'         => ['nullable', 'string', 'max:150'],
            'jam_operasional' => ['nullable', 'string', 'max:150'],
            'latitude'        => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude'       => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
            'aktif'           => ['boolean'],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'jenis' => 'Jenis kantor', 'nama' => 'Nama kantor', 'alamat' => 'Alamat',
            'telepon' => 'Telepon', 'jam_operasional' => 'Jam operasional',
            'latitude' => 'Latitude', 'longitude' => 'Longitude',
        ];
    }

    public function simpan()
    {
        $this->validate();

        $cabang = $this->cabangId ? Cabang::findOrFail($this->cabangId) : new Cabang();

        $data = [
            'jenis'           => $this->jenis,
            'nama'            => $this->nama,
            'alamat'          => $this->alamat ?: null,
            'telepon'         => $this->telepon ?: null,
            'jam_operasional' => $this->jam_operasional ?: null,
            'latitude'        => filled($this->latitude) ? (float) $this->latitude : null,
            'longitude'       => filled($this->longitude) ? (float) $this->longitude : null,
            'aktif'           => $this->aktif,
        ];

        // Kantor baru, atau pindah jenis: taruh di urutan paling akhir pada jenisnya
        if (! $cabang->exists || $cabang->jenis !== $this->jenis) {
            $data['urutan'] = (Cabang::where('jenis', $this->jenis)->max('urutan') ?? 0) + 1;
        }

        $baru = ! $cabang->exists;
        $cabang->fill($data)->save();

        if ($baru) {
            session()->flash('notif', 'Kantor berhasil ditambahkan.');

            return redirect()->route('admin.cabang.index');
        }

        $this->dispatch('notif', pesan: 'Kantor berhasil disimpan.');
    }

    public function render()
    {
        return view('livewire.admin.lokasi.cabang-form');
    }
}