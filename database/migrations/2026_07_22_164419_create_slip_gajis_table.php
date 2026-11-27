<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slip_gajis', function (Blueprint $table) {
            $table->id('id_slip');
            
            // Gunakan unsignedBigInteger agar tipe datanya kompatibel dengan id('id_penggajian')
            $table->unsignedBigInteger('id_penggajian'); 
            
            // Tambahkan kolom lain yang dibutuhkan untuk slip gaji, misal tanggal cetak, dll
            $table->timestamps();

            // Relasi foreign key
            $table->foreign('id_penggajian')
                  ->references('id_penggajian')
                  ->on('penggajians')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slip_gajis');
    }
};