<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Kolom deskripsi baru (isi dari editor teks) dan ganti nama deskripsi_singkat
        Schema::table('kantors', function (Blueprint $table) {
            $table->longText('deskripsi')->nullable()->after('jam_operasional');
            $table->renameColumn('deskripsi_singkat', 'deskripsi_footer');
        });

        // 2. Pindahkan isi visi dan misi yang sudah ada ke deskripsi
        $kantor = DB::table('kantors')->first();

        if ($kantor) {
            $html = '';

            if (filled($kantor->visi)) {
                $html .= '<h2>Visi</h2><p>'.e(trim($kantor->visi)).'</p>';
            }

            if (filled($kantor->misi)) {
                $baris = array_values(array_filter(array_map(
                    fn ($b) => trim(preg_replace('/^\s*(\d+[\.\)]|[-•*])\s*/u', '', $b)),
                    preg_split('/\r\n|\r|\n/', $kantor->misi)
                )));

                if ($baris) {
                    $html .= '<h2>Misi</h2><ol>'
                        .implode('', array_map(fn ($b) => '<li>'.e($b).'</li>', $baris))
                        .'</ol>';
                }
            }

            if ($html !== '') {
                DB::table('kantors')->where('id', $kantor->id)->update(['deskripsi' => $html]);
            }
        }

        // 3. Hapus kolom visi dan misi
        Schema::table('kantors', function (Blueprint $table) {
            $table->dropColumn(['visi', 'misi']);
        });
    }

    public function down(): void
    {
        Schema::table('kantors', function (Blueprint $table) {
            $table->text('visi')->nullable();
            $table->text('misi')->nullable();
            $table->renameColumn('deskripsi_footer', 'deskripsi_singkat');
            $table->dropColumn('deskripsi');
        });
    }
};