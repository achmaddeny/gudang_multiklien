@extends('layouts.app')

@section('content')

<style>
    thead th {
        background-color: #5093ffff !important;
        color: black !important;
    }
</style>

<div class="container">
    <h3>Data Barang Keluar</h3>
    {{-- TOMBOL TAMBAH (HANYA ADMIN) --}}
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('barang_keluar.create') }}" class="btn btn-primary mb-3">+ Tambah</a>
    @endif

     {{-- SEARCH BAR --}}
    <form method="GET" action="{{ route('barang_keluar.index') }}" class="mb-3">
        <div class="input-group" style="max-width: 350px;">
            <input type="text" name="search" class="form-control" 
                   placeholder="Cari barang..." value="{{ request('search') }}">
            <button class="btn btn-primary">Cari</button>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Barang</th>
                <th>Client</th>
                <th>Jumlah</th>
                <th>Tanggal Keluar</th>
                <th>Keterangan</th>

                {{-- Kolom Aksi hanya admin --}}
                @if(auth()->user()->role === 'admin')
                    <th width="180px">Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($barangKeluar as $row)
                <tr>
                    <td>{{ $row->barang->nama }}</td>
                    <td>{{ $row->client->nama ?? '-' }}</td>
                    <td>{{ $row->jumlah }}</td>
                    <td>{{ $row->tanggal_keluar }}</td>
                    <td>{{ $row->keterangan }}</td>

                    {{-- Aksi hanya admin --}}
                    @if(auth()->user()->role === 'admin')
                        <td>
                            <a href="{{ route('barang_keluar.edit', $row->id) }}" 
                               class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('barang_keluar.destroy', $row->id) }}" 
                                  method="POST" 
                                  style="display:inline-block;"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}" class="text-center">
                        Belum ada data
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
