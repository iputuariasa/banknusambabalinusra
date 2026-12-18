<?php

namespace App\Livewire\Publik;

use App\Livewire\Concerns\PesanValidasi;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Component;

class PengaduanForm extends Component
{
    use PesanValidasi;

    public string $nomor_rekening = '';
    public string $nama = '';
    public string $nik = '';
    public string $tempat_lahir = '';
    public string $tanggal_lahir = '';
    public string $alamat = '';
    public string $jenis_transaksi = '';
    public string $tanggal_buka_rekening = '';
    public string $telepon = '';
    public string $email = '';
    public string $isi = '';
    public string $tandaTangan = '';
    public bool $setuju = false;
    public string $website = ''; // kolom jebakan untuk bot

    #[Locked]
    public bool $terkirim = false;
    #[Locked]
    public ?string $nomorRegister = null;
    #[Locked]
    public ?string $unduhUrl = null;

    protected function rules(): array
    {
        return [
            'nomor_rekening'        => ['required', 'string', 'max:30', 'regex:/^[0-9\-\.\s]+$/'],
            'nama'                  => ['required', 'string', 'max:120'],
            'nik'                   => ['required', 'digits:16'],
            'tempat_lahir'          => ['required', 'string', 'max:80'],
            'tanggal_lahir'         => ['required', 'date', 'before:today', 'after:1900-01-01'],
            'alamat'                => ['required', 'string', 'max:500'],
            'jenis_transaksi'       => ['required', 'string', 'max:120'],
            'tanggal_buka_rekening' => ['nullable', 'date', 'before_or_equal:today'],
            'telepon'               => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'email'                 => ['nullable', 'email', 'max:150'],
            'isi'                   => ['required', 'string', 'min:20', 'max:3000'],
            'tandaTangan'           => ['required', 'string', 'starts_with:data:image/png;base64,', 'max:900000'],
            'setuju'                => ['accepted'],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'nomor_rekening' => 'Nomor rekening', 'nama' => 'Nama', 'nik' => 'NIK',
            'tempat_lahir' => 'Tempat lahir', 'tanggal_lahir' => 'Tanggal lahir', 'alamat' => 'Alamat',
            'jenis_transaksi' => 'Jenis transaksi', 'tanggal_buka_rekening' => 'Tanggal pembukaan rekening',
            'telepon' => 'Nomor telepon', 'email' => 'Email', 'isi' => 'Permasalahan',
            'tandaTangan' => 'Tanda tangan',
        ];
    }

    public function kirim(): void
    {
        // Bot yang mengisi kolom jebakan diabaikan diam-diam
        if ($this->website !== '') {
            return;
        }

        $kunci = 'pengaduan:'.request()->ip();

        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            $this->addError('setuju', 'Terlalu banyak pengiriman dari perangkat Anda. Silakan coba lagi nanti.');

            return;
        }

        $this->validate();

        $png = $this->bacaTandaTangan();

        if ($png === null) {
            $this->addError('tandaTangan', 'Tanda tangan tidak valid. Silakan gambar ulang.');

            return;
        }

        $pengaduan = Pengaduan::buat([
            'nomor_rekening'        => trim($this->nomor_rekening),
            'nama'                  => trim($this->nama),
            'nik'                   => $this->nik,
            'tempat_lahir'          => trim($this->tempat_lahir),
            'tanggal_lahir'         => $this->tanggal_lahir,
            'alamat'                => trim($this->alamat),
            'jenis_transaksi'       => trim($this->jenis_transaksi),
            'tanggal_buka_rekening' => $this->tanggal_buka_rekening ?: null,
            'telepon'               => trim($this->telepon),
            'email'                 => $this->email ?: null,
            'isi'                   => trim($this->isi),
        ], $png);

        RateLimiter::hit($kunci, 3600);

        $this->nomorRegister = $pengaduan->nomor_register;
        $this->unduhUrl = URL::temporarySignedRoute('pengaduan.pdf', now()->addDay(), ['pengaduan' => $pengaduan->id]);
        $this->terkirim = true;
    }

    public function ulang(): void
    {
        $this->reset();
        $this->resetValidation();
    }

    private function bacaTandaTangan(): ?string
    {
        $png = base64_decode(Str::after($this->tandaTangan, 'base64,'), true);

        if ($png === false || strlen($png) > 600000) {
            return null;
        }

        $info = @getimagesizefromstring($png);

        return ($info && $info[2] === IMAGETYPE_PNG) ? $png : null;
    }

    public function render()
    {
        return view('livewire.publik.pengaduan-form');
    }
}