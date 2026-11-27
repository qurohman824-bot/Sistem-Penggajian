<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penggajian;

class SlipGajiController extends Controller
{
    public function index()
    {
        $penggajians = Penggajian::with('pegawai.jabatan')->get();
        return view('penggajian.index', compact('penggajians'));
    }

    public function cetak($id)
    {
        $penggajian = Penggajian::with('pegawai.jabatan')->where('id_penggajian', $id)->firstOrFail();
        
        // Pastikan baris ini persis seperti ini:
        return view('penggajian.slip', compact('penggajian'));
    }
}