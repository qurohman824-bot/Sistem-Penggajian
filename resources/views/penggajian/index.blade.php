@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold text-dark">Data Penggajian Pegawai</h5>
        <a href="{{ route('penggajian.create') }}" class="btn btn-primary btn-sm px-3 shadow-sm">
            <i class="fas fa-plus me-1"></i> + Tambah Penggajian
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle table-bordered mb-0">
                <thead class="table-dark text-center">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Pegawai</th>
                        <th>Bulan / Tahun</th>
                        <th>Gaji Pokok</th>
                        <th>Tunjangan</th>
                        <th>Total Gaji</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($penggajians as $index => $p)
                    <tr>
                        <td class="text-center fw-semibold">{{ $index + 1 }}</td>
                        <td>{{ $p->pegawai->nama_pegawai ?? '-' }}</td>
                        <td>{{ $p->bulan }} {{ $p->tahun }}</td>
                        <td>Rp {{ number_format($p->gaji_pokok, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($p->tunjangan, 0, ',', '.') }}</td>
                        <td><span class="text-success fw-bold">Rp {{ number_format($p->total_gaji, 0, ',', '.') }}</span></td>
                        <td class="text-center">
                            <!-- Tombol Cetak Slip -->
                            <a href="{{ route('penggajian.slip', $p->id_penggajian) }}" target="_blank" class="btn btn-success btn-sm shadow-sm" title="Cetak Slip">
                                Cetak
                            </a>

                            <!-- Tombol Hapus -->
                            <form action="{{ route('penggajian.destroy', $p->id_penggajian) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm shadow-sm" onclick="return confirm('Yakin ingin menghapus data penggajian ini?')" title="Hapus Data">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="fas fa-info-circle me-1"></i> Data penggajian belum tersedia.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection