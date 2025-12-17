@extends('layouts.app')

@section('content')
<style>
    thead th {
        background-color: #5093ffff !important;
        color: black !important;
    }
</style>

<div class="container mt-4">
    <h4>Data Barang</h4>

    {{-- SEARCH BAR --}}
    <form method="GET" action="{{ route('barang.index') }}" class="mb-3">
        <div class="input-group" style="max-width: 350px;">
            <input type="text" name="search" class="form-control" 
                   placeholder="Cari barang..." value="{{ request('search') }}">
            <button class="btn btn-primary">Cari</button>
        </div>
    </form>

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Client</th>
                <th>Kode</th>
                <th>Stok</th>
                <th>Lokasi</th>
                <th>Tanggal Masuk</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($barangs as $barang)
                <tr>
                    <td>{{ $barang->nama }}</td>
                    <td>{{ $barang->client->nama ?? '-' }}</td>
                    <td>{{ $barang->kode }}</td>
                    <td>{{ $barang->stok }}</td>
                    <td>{{ $barang->lokasi }}</td>
                    <td>{{ $barang->tanggal_masuk }}</td>
                    <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>

                    <td class="d-flex gap-2">
                        @if(auth()->user()->role === 'admin')

                            <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('barang.destroy', $barang->id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Yakin ingin menghapus?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>

                        @else
                            <span class="text-muted">View Only</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Belum ada data barang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
