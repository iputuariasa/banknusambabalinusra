<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_register');
            $table->string('periode', 10);
            $table->unsignedInteger('urut');
            $table->string('nomor_rekening', 30);
            $table->string('nama');
            $table->text('nik');
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->text('alamat');
            $table->string('jenis_transaksi');
            $table->date('tanggal_buka_rekening')->nullable();
            $table->string('telepon', 20);
            $table->string('email')->nullable();
            $table->text('isi');
            $table->string('tanda_tangan');
            $table->string('status', 20)->default('baru')->index();
            $table->text('tindak_lanjut')->nullable();
            $table->timestamps();

            $table->unique(['periode', 'urut']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
