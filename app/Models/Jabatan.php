<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    use HasFactory;

    // Menentukan nama tabel
    protected $table = 'jabatans';

    // Memberitahu Laravel bahwa Primary Key kita adalah id_jabatan, bukan id
    protected $primaryKey = 'id_jabatan';

    // Memberitahu Laravel bahwa Primary Key tidak auto-increment (bukan angka urut)
    public $incrementing = false;

    // Memberitahu Laravel bahwa tipe Primary Key adalah string (teks)
    protected $keyType = 'string';

    // Mengizinkan semua kolom diisi secara massal
    protected $guarded = [];
}