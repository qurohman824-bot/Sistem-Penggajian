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
    Schema::create('pegawais', function (Blueprint $table) {

        // Primary Key
        $table->string('id_pegawai', 10)->primary();

        // Nama Pegawai
        $table->string('nama_pegawai', 100);

        // Jenis Kelamin
        $table->string('jenis_kelamin', 20);

        // Foreign Key ke tabel jabatans
        $table->string('id_jabatan', 10);

        $table->text('alamat');


        // Timestamp Laravel
        $table->timestamps();

        // Relasi ke tabel jabatans
        $table->foreign('id_jabatan')
              ->references('id_jabatan')
              ->on('jabatans')
              ->cascadeOnDelete();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawais');
    }
};
