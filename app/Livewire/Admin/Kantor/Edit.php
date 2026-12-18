<?php

namespace App\Livewire\Admin\Kantor;

use App\Livewire\Concerns\PesanValidasi;
use App\Models\Kantor;
use App\Support\HtmlBersih;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
#[Title('Profil Perusahaan')]
class Edit extends Component
{
    use WithFileUploads, PesanValidasi;

    private const KOLOM = [
        'nama_perusahaan', 'telepon', 'whatsapp', 'email', 'alamat',
        'jam_operasional', 'deskripsi_footer', 'google_maps_url',
    ];

    public string $nama_perusahaan = '';
    public ?string $telepon = null;
    public ?string $whatsapp = null;
    public ?string $email = null;
    public ?string $alamat = null;
    public ?string $jam_operasional = null;
    public ?string $deskripsi_footer = null;
    public ?string $google_maps_url = null;
    public string $deskripsi = '';

    public ?string $logoSaatIni = null;
    public $logoBaru = null;

    public function mount(): void
    {
        if ($kantor = Kantor::first()) {
            $this->fill($kantor->only(self::KOLOM));
            $this->deskripsi = $kantor->deskripsi ?? '';
            $this->logoSaatIni = $kantor->logo;
        }
    }

    protected function rules(): array
    {
        return [
            'nama_perusahaan'  => ['required', 'string', 'max:150'],
            'telepon'          => ['nullable', 'string', 'max:150'],
            'whatsapp'         => ['nullable', 'string', 'max:20'],
            'email'            => ['nullable', 'email', 'max:150'],
            'alamat'           => ['nullable', 'string', 'max:500'],
            'jam_operasional'  => ['nullable', 'string', 'max:150'],
            'deskripsi_footer' => ['nullable', 'string', 'max:600'],
            'deskripsi'        => ['nullable', 'string', 'max:200000'],
            'google_maps_url'  => ['nullable', 'url', 'max:500'],
            'logoBaru'         => ['nullable', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'nama_perusahaan' => 'Nama perusahaan', 'telepon' => 'Telepon', 'whatsapp' => 'WhatsApp',
            'email' => 'Email', 'alamat' => 'Alamat', 'jam_operasional' => 'Jam operasional',
            'deskripsi_footer' => 'Deskripsi footer', 'deskripsi' => 'Deskripsi',
            'google_maps_url' => 'Tautan Google Maps', 'logoBaru' => 'Logo',
        ];
    }

    public function updatedLogoBaru(): void
    {
        try {
            $this->validateOnly('logoBaru');
        } catch (ValidationException $e) {
            $this->reset('logoBaru');
            throw $e;
        }
    }

    public function simpan(): void
    {
        $this->validate();

        $kantor = Kantor::first() ?? new Kantor();

        $data = collect($this->only(self::KOLOM))
            ->map(fn ($nilai) => $nilai === '' ? null : $nilai)
            ->all();

        $data['deskripsi'] = HtmlBersih::bersihkan($this->deskripsi);

        if ($this->logoBaru) {
            if ($kantor->logo) {
                Storage::disk('public')->delete($kantor->logo);
            }
            $data['logo'] = $this->logoBaru->store('logo', 'public');
        }

        $kantor->fill($data)->save();

        $this->logoSaatIni = $kantor->logo;
        $this->reset('logoBaru');
        $this->dispatch('notif', pesan: 'Profil perusahaan berhasil disimpan.');
    }

    public function render()
    {
        return view('livewire.admin.kantor.edit');
    }
}