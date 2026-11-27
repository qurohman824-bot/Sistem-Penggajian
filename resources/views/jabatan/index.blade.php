@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold">Data Jabatan</h5>
        <a href="{{ route('jabatan.create') }}" class="btn btn-primary btn-sm">+ Tambah Jabatan</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="50" class="text-center">No</th>
                        <th>ID Jabatan</th>
                        <th>Nama Jabatan</th>
                        <th>Gaji Pokok</th>
                        <th>Tunjangan</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jabatans as $index => $jabatan)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td><span class="badge bg-secondary">{{ $jabatan->id_jabatan }}</span></td>
                        <td>{{ $jabatan->nama_jabatan }}</td>
                        <td>Rp {{ number_format($jabatan->gaji_pokok, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($jabatan->tunjangan, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <a href="{{ route('jabatan.edit', $jabatan->id_jabatan) }}" class="btn btn-warning btn-sm">Edit</a>
                            
                            <form action="{{ route('jabatan.destroy', $jabatan->id_jabatan) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus jabatan ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Data jabatan belum tersedia.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection