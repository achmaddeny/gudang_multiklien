@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Tambah Barang Keluar</h3>

    <a href="{{ route('barang_keluar.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    <form action="{{ route('barang_keluar.store') }}" method="POST">
        @csrf

        {{-- PILIH CLIENT --}}
        <div class="mb-3">
            <label class="form-label">Pilih Client</label>
            <select name="client_id" class="form-control" required>
                <option value="">-- pilih client --</option>
                @foreach($clients as $c)
                    <option value="{{ $c->id }}">{{ $c->nama }}</option>
                @endforeach
            </select>
        </div>

        {{-- PILIH BARANG --}}
        <div class="mb-3">
            <label class="form-label">Pilih Barang</label>
            <select name="barang_id" class="form-control" required>
                <option value="">-- pilih barang --</option>
                @foreach($barang as $b)
                    <option value="{{ $b->id }}">
                        {{ $b->nama }} (stok: {{ $b->stok }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- JUMLAH --}}
        <div class="mb-3">
            <label class="form-label">Jumlah Keluar</label>
            <input type="number" name="jumlah" class="form-control" required min="1">
        </div>

        {{-- KETERANGAN --}}
        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
