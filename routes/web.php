<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\UnggahGambarController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\JaringanKantorController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\GaleriController;
use App\Livewire\Admin\Kantor\Edit as KantorEdit;
use App\Livewire\Admin\Slider\Index as SliderIndex;
use App\Livewire\Admin\Sosmed\Index as SosmedIndex;
use App\Livewire\Admin\Produk\KategoriIndex as KategoriProdukIndex;
use App\Livewire\Admin\Produk\ProdukForm;
use App\Livewire\Admin\Produk\ProdukIndex;
use App\Livewire\Admin\Lokasi\CabangForm;
use App\Livewire\Admin\Lokasi\CabangIndex;
use App\Livewire\Admin\Publikasi\KategoriIndex as KategoriLaporanIndex;
use App\Livewire\Admin\Publikasi\LaporanIndex;
use App\Livewire\Admin\Pengaduan\NomorSetting;
use App\Livewire\Admin\Pengaduan\PengaduanIndex;
use App\Livewire\Admin\Pengaduan\KontakEdit;
use App\Livewire\Admin\Profil\PenghargaanIndex;
use App\Livewire\Admin\Beranda\KeuntunganIndex;
use App\Livewire\Admin\Beranda\LangkahIndex;
use App\Livewire\Admin\Beranda\MitraIndex;
use App\Livewire\Admin\Media\GaleriIndex;
use App\Support\LpkPdf;
use App\Models\Kantor;
use App\Models\Slider;
use App\Models\SocialMedia;
use App\Models\Pengaduan;

Route::get('/', HomeController::class)->name('home');
Route::get('produk/{kategori}', [ProdukController::class, 'kategori'])->name('produk.kategori');
Route::get('produk/{kategori}/{produk}', [ProdukController::class, 'show'])->name('produk.show');
Route::get('jaringan-kantor', JaringanKantorController::class)->name('jaringan-kantor');
Route::get('laporan-publikasi', [LaporanController::class, 'index'])->name('laporan-publikasi');
Route::get('laporan-publikasi/{laporan}/unduh', [LaporanController::class, 'unduh'])->name('laporan.unduh');
Route::get('pengaduan', [PengaduanController::class, 'index'])->name('pengaduan');
Route::get('pengaduan/{pengaduan}/pdf', [PengaduanController::class, 'pdf'])
    ->middleware('signed')
    ->name('pengaduan.pdf');
Route::get('tentang-kami', [ProfilController::class, 'tentang'])->name('tentang');
Route::get('penghargaan', [ProfilController::class, 'penghargaan'])->name('penghargaan');
Route::get('galeri', [GaleriController::class, 'index'])->name('galeri');


Route::middleware(['auth', 'verified'])->group(function () {
    Route::redirect('dashboard', '/admin')->middleware('auth')->name('dashboard');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        $kantor = Kantor::first();
        $kolom = ['logo', 'telepon', 'email', 'alamat', 'jam_operasional', 'deskripsi'];

        return view('admin.dashboard', [
            'jumlahSlider' => Slider::count(),
            'sliderAktif'  => Slider::where('aktif', true)->count(),
            'sosmedAktif'  => SocialMedia::where('aktif', true)->count(),
            'lengkap'      => collect($kolom)->filter(fn ($k) => filled($kantor?->{$k}))->count(),
            'totalKolom'   => count($kolom),
        ]);
    })->name('dashboard');

    Route::get('kantor', KantorEdit::class)->name('kantor');
    Route::get('slider', SliderIndex::class)->name('slider');
    Route::get('sosial-media', SosmedIndex::class)->name('sosmed');
    Route::get('produk/kategori', KategoriProdukIndex::class)->name('produk.kategori');
    Route::get('produk', ProdukIndex::class)->name('produk.index');
    Route::get('produk/buat', ProdukForm::class)->name('produk.buat');
    Route::get('produk/{produk}/ubah', ProdukForm::class)->name('produk.ubah');
    Route::post('unggah-gambar', UnggahGambarController::class)->name('unggah-gambar');
    Route::get('cabang', CabangIndex::class)->name('cabang.index');
    Route::get('cabang/buat', CabangForm::class)->name('cabang.buat');
    Route::get('cabang/{cabang}/ubah', CabangForm::class)->name('cabang.ubah');
    Route::get('publikasi/laporan', LaporanIndex::class)->name('publikasi.laporan');
    Route::get('publikasi/kategori', KategoriLaporanIndex::class)->name('publikasi.kategori');
    Route::get('pengaduan', PengaduanIndex::class)->name('pengaduan.index');
    Route::get('pengaduan/nomor', NomorSetting::class)->name('pengaduan.nomor');
    Route::get('pengaduan/{pengaduan}/pdf', fn (Pengaduan $pengaduan) => LpkPdf::unduh($pengaduan))->name('pengaduan.pdf');
    Route::get('pengaduan/kontak', KontakEdit::class)->name('pengaduan.kontak');
    Route::get('profil/penghargaan', PenghargaanIndex::class)->name('profil.penghargaan');
    Route::get('beranda/keuntungan', KeuntunganIndex::class)->name('beranda.keuntungan');
    Route::get('beranda/langkah', LangkahIndex::class)->name('beranda.langkah');
    Route::get('beranda/mitra', MitraIndex::class)->name('beranda.mitra');
    Route::get('media/galeri', GaleriIndex::class)->name('media.galeri');
});

require __DIR__.'/settings.php';
