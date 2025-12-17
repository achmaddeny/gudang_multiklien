@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Tambah Klien Baru</h3>

    <form action="{{ route('clients.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Klien</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Perusahaan</label>
            <input type="text" name="perusahaan" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kontak</label>
            <input type="text" name="kontak" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('clients.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
