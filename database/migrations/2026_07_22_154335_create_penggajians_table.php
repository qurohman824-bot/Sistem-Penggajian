<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penggajians', function (Blueprint $table) {
            $table->id('id_penggajian');
            $table->string('id_pegawai', 10);
            $table->string('bulan', 20);
            $table->string('tahun', 10);
            $table->decimal('gaji_pokok', 12, 2);
            $table->decimal('tunjangan', 12, 2);
            $table->decimal('total_gaji', 12, 2);
            $table->timestamps();

            $table->foreign('id_pegawai')->references('id_pegawai')->on('pegawais')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penggajians');
    }
};
