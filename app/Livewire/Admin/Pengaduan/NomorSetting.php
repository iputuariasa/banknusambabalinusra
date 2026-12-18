<?php

namespace App\Livewire\Admin\Pengaduan;

use App\Livewire\Concerns\PesanValidasi;
use App\Models\Pengaturan;
use App\Support\NomorRegister;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.admin')]
#[Title('Format Nomor Register')]
class NomorSetting extends Component
{
    use PesanValidasi;

    private const KODE = ['{no}', '{bulan}', '{bulan_romawi}', '{tahun}', '{tahun2}'];

    public string $format = '';
    public int $digit = 3;
    public string $periodeReset = 'tahun';
    public string $namaPt = '';

    public function mount(): void
    {
        $this->format = NomorRegister::format();
        $this->digit = NomorRegister::digit();
        $this->periodeReset = NomorRegister::reset();
        $this->namaPt = Pengaturan::ambil('lpk.nama_pt', NomorRegister::NAMA_PT);
    }

    protected function rules(): array
    {
        return [
            'format' => [
                'required', 'string', 'max:100',
                function ($atribut, $nilai, $gagal) {
                    if (! str_contains($nilai, '{no}')) {
                        $gagal('Format harus mengandung kode {no}.');

                        return;
                    }

                    preg_match_all('/\{[^{}]*\}/', $nilai, $cocok);

                    foreach ($cocok[0] as $kode) {
                        if (! in_array($kode, self::KODE, true)) {
                            $gagal("Kode {$kode} tidak dikenal.");

                            return;
                        }
                    }
                },
            ],
            'digit'        => ['required', 'integer', 'between:1,8'],
            'periodeReset' => ['required', Rule::in(['tahun', 'bulan', 'tidak'])],
            'namaPt'       => ['required', 'string', 'max:120'],
        ];
    }

    protected function validationAttributes(): array
    {
        return ['format' => 'Format nomor', 'digit' => 'Jumlah digit', 'periodeReset' => 'Reset nomor', 'namaPt' => 'Nama perusahaan'];
    }

    public function sisip(string $kode): void
    {
        $this->format .= $kode;
    }

    public function simpan(): void
    {
        $this->validate();

        Pengaturan::simpan('lpk.format_nomor', $this->format);
        Pengaturan::simpan('lpk.digit_nomor', (string) $this->digit);
        Pengaturan::simpan('lpk.reset_nomor', $this->periodeReset);
        Pengaturan::simpan('lpk.nama_pt', $this->namaPt);

        $this->dispatch('notif', pesan: 'Pengaturan disimpan. Berlaku untuk pengaduan berikutnya.');
    }

    public function render()
    {
        $sekarang = now();
        $digit = max(1, min(8, $this->digit));
        $reset = in_array($this->periodeReset, ['tahun', 'bulan', 'tidak'], true) ? $this->periodeReset : 'tahun';

        $urut = NomorRegister::urutBerikutnya($sekarang, $reset);
        $contoh = NomorRegister::susun($this->format ?: NomorRegister::BAWAAN, $digit, $urut, $sekarang);

        return view('livewire.admin.pengaduan.nomor-setting', ['contoh' => $contoh]);
    }
}