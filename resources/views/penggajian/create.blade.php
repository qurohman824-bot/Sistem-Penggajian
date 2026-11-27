@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Tambah Data Penggajian</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('penggajian.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Nama Pegawai</label>
                <select name="id_pegawai" id="id_pegawai" class="form-control" required onchange="ambilDataJabatan(this)">
                    <option value="">-- Pilih Pegawai --</option>
                    @foreach($pegawais as $pegawai)
                        <option value="{{ $pegawai->id_pegawai }}" 
                                data-gajipokok="{{ $pegawai->jabatan->gaji_pokok ?? 0 }}" 
                                data-tunjangan="{{ $pegawai->jabatan->tunjangan ?? 0 }}">
                            {{ $pegawai->nama_pegawai }} ({{ $pegawai->jabatan->nama_jabatan ?? '-' }})
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Bulan</label>
                    <select name="bulan" class="form-control" required>
                        <option value="">-- Pilih Bulan --</option>
                        <option value="Januari">Januari</option>
                        <option value="Februari">Februari</option>
                        <option value="Maret">Maret</option>
                        <option value="April">April</option>
                        <option value="Mei">Mei</option>
                        <option value="Juni">Juni</option>
                        <option value="Juli">Juli</option>
                        <option value="Agustus">Agustus</option>
                        <option value="September">September</option>
                        <option value="Oktober">Oktober</option>
                        <option value="November">November</option>
                        <option value="Desember">Desember</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tahun</label>
                    <input type="text" name="tahun" class="form-control" value="{{ date('Y') }}" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Gaji Pokok</label>
                <input type="number" name="gaji_pokok" id="gaji_pokok" class="form-control" readonly required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Tunjangan</label>
                <input type="number" name="tunjangan" id="tunjangan" class="form-control" readonly required>
            </div>
            
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('penggajian.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Penggajian</button>
            </div>
        </form>
    </div>
</div>

<script>
    function ambilDataJabatan(select) {
        var selectedOption = select.options[select.selectedIndex];
        var gajiPokok = selectedOption.getAttribute('data-gajipokok');
        var tunjangan = selectedOption.getAttribute('data-tunjangan');

        document.getElementById('gaji_pokok').value = gajiPokok ? gajiPokok : '';
        document.getElementById('tunjangan').value = tunjangan ? tunjangan : '';
    }
</script>
@endsection