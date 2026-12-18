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
        Schema::table('langkah_pengajuans', function (Blueprint $table) {
            $table->renameColumn('ikon', 'gambar');
        });

        Schema::table('langkah_pengajuans', function (Blueprint $table) {
            $table->string('ikon')->default('check-circle')->after('deskripsi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('langkah_pengajuans', function (Blueprint $table) {
            $table->dropColumn('ikon');
        });

        Schema::table('langkah_pengajuans', function (Blueprint $table) {
            $table->renameColumn('gambar', 'ikon');
        });
    }
};
