@extends('layouts.app')

@section('content')
<div class="container mt-5">
   <center><h2>Tambah Barang Masuk</h2></center>
    <form action="{{ route('barang_masuk.store') }}" method="POST">
    @csrf
        {{-- Dropdown Pilih Klien --}}
        <div class="mb-3">
            <label class="form-label">Pilih Klien</label>
            <select name="client_id" class="form-control" required>
                <option value="">-- Pilih Klien --</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}">{{ $client->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kode Barang</label>
            <input type="text" name="kode" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlah" class="form-control" required>
        </div>

        <div class="mb-3">
             <label class="form-label">Harga Sewa</label>
             <input type="number" name="harga" class="form-control" placeholder="Masukkan harga sewa" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Lokasi</label>
            <input type="text" name="lokasi" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" id="tanggal_masuk" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('barang_masuk.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
