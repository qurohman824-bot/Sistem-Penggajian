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
    Schema::create('jabatans', function (Blueprint $table) {

        $table->string('id_jabatan', 10)->primary();

        $table->string('nama_jabatan', 100);

        $table->decimal('gaji_pokok', 15, 2);

        $table->decimal('tunjangan', 15, 2);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jabatans');
    }
};
