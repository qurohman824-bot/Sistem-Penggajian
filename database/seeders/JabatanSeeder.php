<?php

namespace Database\Seeders;
use App\Models\Jabatan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JabatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    Jabatan::insert([
        [
            'id_jabatan' => 'J01',
            'nama_jabatan' => 'Direktur',
            'gaji_pokok' => 15000000,
            'tunjangan' => 5000000,
        ],
        [
            'id_jabatan' => 'J02',
            'nama_jabatan' => 'Manajer',
            'gaji_pokok' => 10000000,
            'tunjangan' => 3000000,
        ],
        [
            'id_jabatan' => 'J03',
            'nama_jabatan' => 'Supervisor',
            'gaji_pokok' => 7000000,
            'tunjangan' => 1500000,
        ],
        [
            'id_jabatan' => 'J04',
            'nama_jabatan' => 'Staf',
            'gaji_pokok' => 5000000,
            'tunjangan' => 1000000,
        ],
        [
            'id_jabatan' => 'J05',
            'nama_jabatan' => 'Operator',
            'gaji_pokok' => 3500000,
            'tunjangan' => 500000,
        ],
    ]);
}
}
