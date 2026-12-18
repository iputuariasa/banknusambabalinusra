<?php

namespace App\Livewire\Admin\Pengaduan;

use App\Livewire\Concerns\PesanValidasi;
use App\Models\KontakPengaduan;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.admin')]
#[Title('Kontak Pengaduan')]
class KontakEdit extends Component
{
    use PesanValidasi;

    public string $alamat = '';
    public string $telepon = '';
    public string $email = '';
    public string $whatsapp = '';

    public function mount(): void
    {
        if ($kontak = KontakPengaduan::first()) {
            $this->alamat = $kontak->alamat ?? '';
            $this->telepon = $kontak->telepon ?? '';
            $this->email = $kontak->email ?? '';
            $this->whatsapp = $kontak->whatsapp ?? '';
        }
    }

    protected function rules(): array
    {
        return [
            'alamat'   => ['nullable', 'string', 'max:500'],
            'telepon'  => ['nullable', 'string', 'max:150'],
            'email'    => ['nullable', 'email', 'max:150'],
            'whatsapp' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
        ];
    }

    protected function validationAttributes(): array
    {
        return ['alamat' => 'Alamat', 'telepon' => 'Telepon', 'email' => 'Email', 'whatsapp' => 'WhatsApp'];
    }

    public function simpan(): void
    {
        $this->validate();

        $kontak = KontakPengaduan::first() ?? new KontakPengaduan();

        $kontak->fill([
            'alamat'   => $this->alamat ?: null,
            'telepon'  => $this->telepon ?: null,
            'email'    => $this->email ?: null,
            'whatsapp' => $this->whatsapp ?: null,
        ])->save();

        $this->dispatch('notif', pesan: 'Kontak pengaduan berhasil disimpan.');
    }

    public function render()
    {
        return view('livewire.admin.pengaduan.kontak-edit');
    }
}