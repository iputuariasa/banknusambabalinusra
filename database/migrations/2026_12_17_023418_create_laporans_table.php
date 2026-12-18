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
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_laporan_id')->constrained('kategori_laporans')->restrictOnDelete();
            $table->unsignedSmallInteger('tahun')->index();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('file');
            $table->unsignedBigInteger('ukuran')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};
