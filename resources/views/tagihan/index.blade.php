@extends('layouts.app')

@section('content')

<style>
    thead th {
        background-color: #5093ffff !important;
        color: black !important;
    }
</style>

<div class="container">
    <h3>Data Tagihan</h3>

    {{-- TOMBOL TAMBAH (HANYA ADMIN) --}}
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('tagihan.create') }}" class="btn btn-primary mb-3">
            + Buat Tagihan
        </a>
    @endif

    {{-- SEARCH BAR --}}
    <form method="GET" action="{{ route('tagihan.index') }}" class="mb-3">
        <div class="input-group" style="max-width: 350px;">
            <input type="text" name="search" class="form-control"
                   placeholder="Cari tagihan..." value="{{ request('search') }}">
            <button class="btn btn-primary">Cari</button>
        </div>
    </form>

    {{-- TABEL --}}
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Client</th>
                <th>Tanggal</th>
                <th>Total Harga</th>
                <th>Catatan</th>

                {{-- Kolom Aksi hanya admin --}}
                @if(auth()->user()->role === 'admin')
                    <th width="120px">Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse($tagihans as $t)
                <tr>
                    <td>{{ $t->barangKeluar->client->nama ?? '-' }}</td>
                    <td>{{ $t->tanggal }}</td>
                    <td>Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                    <td>{{ $t->catatan ?? '-' }}</td>

                    {{-- Aksi admin --}}
                    @if(auth()->user()->role === 'admin')
                        <td>
                            <form action="{{ route('tagihan.destroy', $t->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Hapus tagihan ini?')"
                                  style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}" class="text-center">
                        Belum ada tagihan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
