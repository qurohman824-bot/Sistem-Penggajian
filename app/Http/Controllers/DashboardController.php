<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller; // <-- TAMBAHKAN BARIS INI
use App\Models\Pegawai;    
use App\Models\Penggajian; 

class DashboardController extends Controller
{
    public function index()
    {
        $totalPegawai = Pegawai::count();
        $totalGaji = Penggajian::sum('total_gaji'); // Sesuaikan nama kolom jika berbeda

        return view('dashboard', compact('totalPegawai', 'totalGaji'));
    }
}