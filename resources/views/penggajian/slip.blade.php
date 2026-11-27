<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji - {{ $penggajian->pegawai->nama_pegawai ?? '' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #eee;
            font-family: Arial, sans-serif;
        }
        .slip-container {
            max-width: 700px;
            margin: 50px auto;
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        @media print {
            body {
                background: #fff;
            }
            .slip-container {
                box-shadow: none;
                margin: 0;
                padding: 20px;
                width: 100%;
                max-width: 100%;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="slip-container">
        <!-- Header Slip -->
        <div class="text-center border-bottom pb-3 mb-4">
            <h3 class="fw-bold text-uppercase mb-1">PT. APLIKASI PENGGAJIAN</h3>
            <p class="text-muted mb-0">Jl. Contoh Perkantoran No. 123, Kota Anda</p>
            <h5 class="fw-bold mt-3 text-secondary">SLIP GAJI PEGAWAI</h5>
        </div>

        <!-- Informasi Pegawai -->
        <table class="table table-borderless mb-4">
            <tr>
                <td width="150" class="fw-bold">ID Pegawai</td>
                <td>: {{ $penggajian->pegawai->id_pegawai ?? '-' }}</td>
                <td width="120" class="fw-bold">Bulan / Tahun</td>
                <td>: {{ $penggajian->bulan }} {{ $penggajian->tahun }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Nama Pegawai</td>
                <td>: {{ $penggajian->pegawai->nama_pegawai ?? '-' }}</td>
                <td class="fw-bold">Jabatan</td>
                <td>: {{ $penggajian->pegawai->jabatan->nama_jabatan ?? '-' }}</td>
            </tr>
        </table>

        <!-- Rincian Gaji -->
        <table class="table table-bordered mb-4">
            <thead class="table-light">
                <tr>
                    <th>Komponen Gaji</th>
                    <th class="text-end">Jumlah (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Gaji Pokok</td>
                    <td class="text-end">Rp {{ number_format($penggajian->gaji_pokok, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Tunjangan Jabatan</td>
                    <td class="text-end">Rp {{ number_format($penggajian->tunjangan, 0, ',', '.') }}</td>
                </tr>
                <tr class="table-active fw-bold">
                    <td>Total Gaji Bersih</td>
                    <td class="text-end">Rp {{ number_format($penggajian->total_gaji, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Tanda Tangan -->
        <div class="row mt-5">
            <div class="col-6"></div>
            <div class="col-6 text-center">
                <p class="mb-5">Mengetahui,<br>Finance / HRD</p>
                <p class="fw-bold text-decoration-underline mb-0">( Pimpinan )</p>
            </div>
        </div>

        <!-- Tombol Aksi (Hilang saat diprint) -->
        <div class="text-center mt-4 no-print">
            <button onclick="window.print()" class="btn btn-primary px-4">Cetak Slip Gaji</button>
            <a href="{{ route('penggajian.index') }}" class="btn btn-secondary px-4">Kembali</a>
        </div>
    </div>

</body>
</html>