@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Tambah Data Jabatan</h5>
    </div>
    <div class="card-body">
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('jabatan.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">ID Jabatan</label>
                <input type="text" name="id_jabatan" class="form-control" placeholder="Contoh: J06" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Nama Jabatan</label>
                <input type="text" name="nama_jabatan" class="form-control" placeholder="Contoh: Staff IT" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Gaji Pokok</label>
                <input type="number" name="gaji_pokok" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Tunjangan</label>
                <input type="number" name="tunjangan" class="form-control" required>
            </div>
            
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('jabatan.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Data</button>
            </div>
        </form>

    </div>
</div>
@endsection