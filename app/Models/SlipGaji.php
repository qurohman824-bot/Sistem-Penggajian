<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SlipGaji extends Model
{
    use HasFactory;

    protected $table = 'slip_gajis';
    protected $primaryKey = 'id_slip';
    protected $guarded = [];

    // Relasi ke tabel penggajian
    public function penggajian()
    {
        return $this->belongsTo(Penggajian::class, 'id_penggajian', 'id_penggajian');
    }
}