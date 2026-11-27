<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Jabatan;
use App\Models\Pegawai;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Matikan pemeriksaan foreign key sementara & kosongkan tabel agar tidak error duplikat
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        \App\Models\SlipGaji::truncate();
        \App\Models\Penggajian::truncate();
        Pegawai::truncate();
        Jabatan::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Buat data Jabatan (dari J01 sampai J05)
        $jabatans = [
            ['id_jabatan' => 'J01', 'nama_jabatan' => 'Manager', 'gaji_pokok' => 5000000, 'tunjangan' => 1500000],
            ['id_jabatan' => 'J02', 'nama_jabatan' => 'Supervisor', 'gaji_pokok' => 4000000, 'tunjangan' => 1000000],
            ['id_jabatan' => 'J03', 'nama_jabatan' => 'Staff Admin', 'gaji_pokok' => 3000000, 'tunjangan' => 500000],
            ['id_jabatan' => 'J04', 'nama_jabatan' => 'Staff IT', 'gaji_pokok' => 3500000, 'tunjangan' => 750000],
            ['id_jabatan' => 'J05', 'nama_jabatan' => 'Office Boy', 'gaji_pokok' => 2000000, 'tunjangan' => 300000],
        ];

        foreach ($jabatans as $jabatan) {
            Jabatan::create($jabatan);
        }

        // 3. Daftar 50 Data Pegawai dengan Nama Asli (Andi, Budi, Citra, dst.)
        $pegawais = [
            ['id_pegawai' => 'P001', 'nama_pegawai' => 'Andi', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J01', 'alamat' => 'Jl. Contoh Alamat No. 1'],
            ['id_pegawai' => 'P002', 'nama_pegawai' => 'Budi', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J02', 'alamat' => 'Jl. Contoh Alamat No. 2'],
            ['id_pegawai' => 'P003', 'nama_pegawai' => 'Citra', 'jenis_kelamin' => 'P', 'id_jabatan' => 'J02', 'alamat' => 'Jl. Contoh Alamat No. 3'],
            ['id_pegawai' => 'P004', 'nama_pegawai' => 'Dian', 'jenis_kelamin' => 'P', 'id_jabatan' => 'J02', 'alamat' => 'Jl. Contoh Alamat No. 4'],
            ['id_pegawai' => 'P005', 'nama_pegawai' => 'Eko', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J02', 'alamat' => 'Jl. Contoh Alamat No. 5'],
            ['id_pegawai' => 'P006', 'nama_pegawai' => 'Fajar', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J03', 'alamat' => 'Jl. Contoh Alamat No. 6'],
            ['id_pegawai' => 'P007', 'nama_pegawai' => 'Gita', 'jenis_kelamin' => 'P', 'id_jabatan' => 'J03', 'alamat' => 'Jl. Contoh Alamat No. 7'],
            ['id_pegawai' => 'P008', 'nama_pegawai' => 'Hadi', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J03', 'alamat' => 'Jl. Contoh Alamat No. 8'],
            ['id_pegawai' => 'P009', 'nama_pegawai' => 'Indah', 'jenis_kelamin' => 'P', 'id_jabatan' => 'J03', 'alamat' => 'Jl. Contoh Alamat No. 9'],
            ['id_pegawai' => 'P010', 'nama_pegawai' => 'Joko', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J03', 'alamat' => 'Jl. Contoh Alamat No. 10'],
            ['id_pegawai' => 'P011', 'nama_pegawai' => 'Kiki', 'jenis_kelamin' => 'P', 'id_jabatan' => 'J03', 'alamat' => 'Jl. Contoh Alamat No. 11'],
            ['id_pegawai' => 'P012', 'nama_pegawai' => 'Lutfi', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J03', 'alamat' => 'Jl. Contoh Alamat No. 12'],
            ['id_pegawai' => 'P013', 'nama_pegawai' => 'Maya', 'jenis_kelamin' => 'P', 'id_jabatan' => 'J03', 'alamat' => 'Jl. Contoh Alamat No. 13'],
            ['id_pegawai' => 'P014', 'nama_pegawai' => 'Nina', 'jenis_kelamin' => 'P', 'id_jabatan' => 'J03', 'alamat' => 'Jl. Contoh Alamat No. 14'],
            ['id_pegawai' => 'P015', 'nama_pegawai' => 'Oscar', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J03', 'alamat' => 'Jl. Contoh Alamat No. 15'],
            ['id_pegawai' => 'P016', 'nama_pegawai' => 'Putri', 'jenis_kelamin' => 'P', 'id_jabatan' => 'J04', 'alamat' => 'Jl. Contoh Alamat No. 16'],
            ['id_pegawai' => 'P017', 'nama_pegawai' => 'Qori', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J04', 'alamat' => 'Jl. Contoh Alamat No. 17'],
            ['id_pegawai' => 'P018', 'nama_pegawai' => 'Rini', 'jenis_kelamin' => 'P', 'id_jabatan' => 'J04', 'alamat' => 'Jl. Contoh Alamat No. 18'],
            ['id_pegawai' => 'P019', 'nama_pegawai' => 'Surya', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J04', 'alamat' => 'Jl. Contoh Alamat No. 19'],
            ['id_pegawai' => 'P020', 'nama_pegawai' => 'Tari', 'jenis_kelamin' => 'P', 'id_jabatan' => 'J04', 'alamat' => 'Jl. Contoh Alamat No. 20'],
            ['id_pegawai' => 'P021', 'nama_pegawai' => 'Umar', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J04', 'alamat' => 'Jl. Contoh Alamat No. 21'],
            ['id_pegawai' => 'P022', 'nama_pegawai' => 'Vina', 'jenis_kelamin' => 'P', 'id_jabatan' => 'J04', 'alamat' => 'Jl. Contoh Alamat No. 22'],
            ['id_pegawai' => 'P023', 'nama_pegawai' => 'Wawan', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J04', 'alamat' => 'Jl. Contoh Alamat No. 23'],
            ['id_pegawai' => 'P024', 'nama_pegawai' => 'Xaverius', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J04', 'alamat' => 'Jl. Contoh Alamat No. 24'],
            ['id_pegawai' => 'P025', 'nama_pegawai' => 'Yudi', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J04', 'alamat' => 'Jl. Contoh Alamat No. 25'],
            ['id_pegawai' => 'P026', 'nama_pegawai' => 'Zainal', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J04', 'alamat' => 'Jl. Contoh Alamat No. 26'],
            ['id_pegawai' => 'P027', 'nama_pegawai' => 'Arif', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J04', 'alamat' => 'Jl. Contoh Alamat No. 27'],
            ['id_pegawai' => 'P028', 'nama_pegawai' => 'Bella', 'jenis_kelamin' => 'P', 'id_jabatan' => 'J04', 'alamat' => 'Jl. Contoh Alamat No. 28'],
            ['id_pegawai' => 'P029', 'nama_pegawai' => 'Cici', 'jenis_kelamin' => 'P', 'id_jabatan' => 'J04', 'alamat' => 'Jl. Contoh Alamat No. 29'],
            ['id_pegawai' => 'P030', 'nama_pegawai' => 'Dodi', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J04', 'alamat' => 'Jl. Contoh Alamat No. 30'],
            ['id_pegawai' => 'P031', 'nama_pegawai' => 'Edi', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J05', 'alamat' => 'Jl. Contoh Alamat No. 31'],
            ['id_pegawai' => 'P032', 'nama_pegawai' => 'Farhan', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J05', 'alamat' => 'Jl. Contoh Alamat No. 32'],
            ['id_pegawai' => 'P033', 'nama_pegawai' => 'Galih', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J05', 'alamat' => 'Jl. Contoh Alamat No. 33'],
            ['id_pegawai' => 'P034', 'nama_pegawai' => 'Hesti', 'jenis_kelamin' => 'P', 'id_jabatan' => 'J05', 'alamat' => 'Jl. Contoh Alamat No. 34'],
            ['id_pegawai' => 'P035', 'nama_pegawai' => 'Intan', 'jenis_kelamin' => 'P', 'id_jabatan' => 'J05', 'alamat' => 'Jl. Contoh Alamat No. 35'],
            ['id_pegawai' => 'P036', 'nama_pegawai' => 'Jamal', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J05', 'alamat' => 'Jl. Contoh Alamat No. 36'],
            ['id_pegawai' => 'P037', 'nama_pegawai' => 'Kevin', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J05', 'alamat' => 'Jl. Contoh Alamat No. 37'],
            ['id_pegawai' => 'P038', 'nama_pegawai' => 'Lina', 'jenis_kelamin' => 'P', 'id_jabatan' => 'J05', 'alamat' => 'Jl. Contoh Alamat No. 38'],
            ['id_pegawai' => 'P039', 'nama_pegawai' => 'Mira', 'jenis_kelamin' => 'P', 'id_jabatan' => 'J05', 'alamat' => 'Jl. Contoh Alamat No. 39'],
            ['id_pegawai' => 'P040', 'nama_pegawai' => 'Nando', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J05', 'alamat' => 'Jl. Contoh Alamat No. 40'],
            ['id_pegawai' => 'P041', 'nama_pegawai' => 'Oki', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J05', 'alamat' => 'Jl. Contoh Alamat No. 41'],
            ['id_pegawai' => 'P042', 'nama_pegawai' => 'Pandu', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J05', 'alamat' => 'Jl. Contoh Alamat No. 42'],
            ['id_pegawai' => 'P043', 'nama_pegawai' => 'Rian', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J05', 'alamat' => 'Jl. Contoh Alamat No. 43'],
            ['id_pegawai' => 'P044', 'nama_pegawai' => 'Siska', 'jenis_kelamin' => 'P', 'id_jabatan' => 'J05', 'alamat' => 'Jl. Contoh Alamat No. 44'],
            ['id_pegawai' => 'P045', 'nama_pegawai' => 'Tono', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J05', 'alamat' => 'Jl. Contoh Alamat No. 45'],
            ['id_pegawai' => 'P046', 'nama_pegawai' => 'Ujang', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J05', 'alamat' => 'Jl. Contoh Alamat No. 46'],
            ['id_pegawai' => 'P047', 'nama_pegawai' => 'Vivi', 'jenis_kelamin' => 'P', 'id_jabatan' => 'J05', 'alamat' => 'Jl. Contoh Alamat No. 47'],
            ['id_pegawai' => 'P048', 'nama_pegawai' => 'Wahyu', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J05', 'alamat' => 'Jl. Contoh Alamat No. 48'],
            ['id_pegawai' => 'P049', 'nama_pegawai' => 'Yoga', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J05', 'alamat' => 'Jl. Contoh Alamat No. 49'],
            ['id_pegawai' => 'P050', 'nama_pegawai' => 'Zaki', 'jenis_kelamin' => 'L', 'id_jabatan' => 'J05', 'alamat' => 'Jl. Contoh Alamat No. 50'],
        ];

        foreach ($pegawais as $pegawai) {
            Pegawai::create($pegawai);
        }
    }
}