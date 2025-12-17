@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Edit Data Klien</h3>

    <form action="{{ route('clients.update', $client->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Klien</label>
            <input type="text" name="nama" value="{{ $client->nama }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Perusahaan</label>
            <input type="text" name="perusahaan" value="{{ $client->perusahaan }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kontak</label>
            <input type="text" name="kontak" value="{{ $client->kontak }}" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('clients.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
