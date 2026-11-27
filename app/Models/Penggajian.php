<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penggajian extends Model
{
    use HasFactory;

    protected $table = 'penggajians';
    
    // TAMBAHKAN BARIS INI AGAR LARAVEL TAHU PRIMARY KEY ANDA ADALAH id_penggajian
    protected $primaryKey = 'id_penggajian'; 

    protected $guarded = [];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai', 'id_pegawai');
    }
}