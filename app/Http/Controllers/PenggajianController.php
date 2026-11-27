<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penggajian;
use App\Models\Pegawai;

class PenggajianController extends Controller
{
    public function index()
    {
        $penggajians = Penggajian::with('pegawai.jabatan')->get();
        return view('penggajian.index', compact('penggajians'));
    }

    public function create()
    {
        $pegawais = Pegawai::with('jabatan')->get();
        return view('penggajian.create', compact('pegawais'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pegawai' => 'required',
            'bulan' => 'required',
            'tahun' => 'required',
        ]);

        // Ambil data pegawai dan jabatannya
        $pegawai = Pegawai::with('jabatan')->where('id_pegawai', $request->id_pegawai)->first();
        
        $gajiPokok = $pegawai->jabatan->gaji_pokok ?? 0;
        $tunjangan = $pegawai->jabatan->tunjangan ?? 0;
        $totalGaji = $gajiPokok + $tunjangan;

        // Simpan data lengkap ke database
        Penggajian::create([
            'id_pegawai' => $request->id_pegawai,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'gaji_pokok' => $gajiPokok,
            'tunjangan' => $tunjangan,
            'total_gaji' => $totalGaji,
        ]);

        return redirect()->route('penggajian.index')->with('success', 'Data Penggajian berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        // Menggunakan id_penggajian sesuai primary key migration Anda
        $penggajian = Penggajian::where('id_penggajian', $id)->firstOrFail();
        $penggajian->delete();

        return redirect()->route('penggajian.index')->with('success', 'Data Penggajian berhasil dihapus!');
    }
}