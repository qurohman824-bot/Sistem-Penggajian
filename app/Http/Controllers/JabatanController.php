<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
    public function index()
    {
        $jabatans = Jabatan::all(); 
        return view('jabatan.index', compact('jabatans'));
    }

    public function create()
    {
        return view('jabatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_jabatan' => 'required|unique:jabatans,id_jabatan|max:10',
            'nama_jabatan' => 'required|max:100',
            'gaji_pokok' => 'required|numeric',
            'tunjangan' => 'required|numeric',
        ]);

        Jabatan::create([
            'id_jabatan' => $request->id_jabatan,
            'nama_jabatan' => $request->nama_jabatan,
            'gaji_pokok' => $request->gaji_pokok,
            'tunjangan' => $request->tunjangan,
        ]);

        return redirect()->route('jabatan.index')->with('success', 'Data Jabatan berhasil ditambahkan!');
    }

    // 1. Menampilkan Form Edit
    public function edit($id)
    {
        // Cari data jabatan berdasarkan id_jabatan
        $jabatan = Jabatan::findOrFail($id);
        return view('jabatan.edit', compact('jabatan'));
    }

    // 2. Memproses Perubahan Data (Update)
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_jabatan' => 'required|max:100',
            'gaji_pokok' => 'required|numeric',
            'tunjangan' => 'required|numeric',
        ]);

        $jabatan = Jabatan::findOrFail($id);
        $jabatan->update([
            'nama_jabatan' => $request->nama_jabatan,
            'gaji_pokok' => $request->gaji_pokok,
            'tunjangan' => $request->tunjangan,
        ]);

        return redirect()->route('jabatan.index')->with('success', 'Data Jabatan berhasil diperbarui!');
    }

    // 3. Menghapus Data (Delete)
    public function destroy($id)
    {
        $jabatan = Jabatan::findOrFail($id);
        $jabatan->delete();

        return redirect()->route('jabatan.index')->with('success', 'Data Jabatan berhasil dihapus!');
    }
}