<?php

namespace App\Livewire\Admin\Sosmed;

use App\Livewire\Concerns\PesanValidasi;
use App\Models\SocialMedia;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.admin')]
#[Title('Sosial Media')]
class Index extends Component
{
    use PesanValidasi;

    public const ICONS = [
        'fab-facebook-f'  => 'Facebook',
        'fab-instagram'   => 'Instagram',
        'fab-whatsapp'    => 'WhatsApp',
        'fab-youtube'     => 'YouTube',
        'fab-tiktok'      => 'TikTok',
        'fab-telegram'    => 'Telegram',
        'fab-linkedin-in' => 'LinkedIn',
    ];

    public bool $showForm = false;
    public ?int $editId = null;
    public string $icon = 'fab-facebook-f';
    public string $label = 'Facebook';
    public string $url = '';
    public bool $aktif = true;

    protected function rules(): array
    {
        return [
            'icon'  => ['required', Rule::in(array_keys(self::ICONS))],
            'label' => ['required', 'string', 'max:50'],
            'url'   => ['required', 'url', 'max:255'],
            'aktif' => ['boolean'],
        ];
    }

    protected function validationAttributes(): array
    {
        return ['icon' => 'Ikon', 'label' => 'Label', 'url' => 'URL'];
    }

    public function updatedIcon(string $nilai): void
    {
        $this->label = self::ICONS[$nilai] ?? $this->label;
    }

    public function buat(): void
    {
        $this->kosongkanForm();
        $this->showForm = true;
    }

    public function ubah(int $id): void
    {
        $item = SocialMedia::findOrFail($id);

        $this->kosongkanForm();
        $this->editId = $item->id;
        $this->icon = $item->icon;
        $this->label = $item->label;
        $this->url = $item->url;
        $this->aktif = $item->aktif;
        $this->showForm = true;
    }

    public function tutup(): void
    {
        $this->showForm = false;
        $this->kosongkanForm();
    }

    public function simpan(): void
    {
        $data = $this->validate();

        if ($this->editId) {
            SocialMedia::findOrFail($this->editId)->update($data);
            $pesan = 'Sosial media berhasil diperbarui.';
        } else {
            SocialMedia::create($data + ['urutan' => (SocialMedia::max('urutan') ?? 0) + 1]);
            $pesan = 'Sosial media berhasil ditambahkan.';
        }

        $this->tutup();
        $this->dispatch('notif', pesan: $pesan);
    }

    public function toggleAktif(int $id): void
    {
        $item = SocialMedia::findOrFail($id);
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

    public function hapus(int $id): void
    {
        SocialMedia::findOrFail($id)->delete();
        $this->dispatch('notif', pesan: 'Sosial media dihapus.');
    }

    private function geser(int $id, int $arah): void
    {
        $ids = SocialMedia::orderBy('urutan')->orderBy('id')->pluck('id')->all();
        $i = array_search($id, $ids, true);
        $j = $i === false ? false : $i + $arah;

        if ($i === false || ! isset($ids[$j])) {
            return;
        }

        [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];

        foreach ($ids as $n => $itemId) {
            SocialMedia::whereKey($itemId)->update(['urutan' => $n + 1]);
        }
    }

    private function kosongkanForm(): void
    {
        $this->reset(['editId', 'icon', 'label', 'url', 'aktif']);
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.sosmed.index', [
            'items' => SocialMedia::orderBy('urutan')->orderBy('id')->get(),
        ]);
    }
}