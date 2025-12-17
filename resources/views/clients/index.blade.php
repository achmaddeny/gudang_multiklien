@extends('layouts.app')

@section('content')

<style>
    thead th {
        background-color: #5093ffff !important;
        color: black !important;
    }
</style>

<div class="container mt-4">
  

  @if(session('success'))
      <div class="alert alert-success">
          {{ session('success') }}
      </div>
  @endif

  <div class="d-flex justify-content-between mb-3">
    <h3>Data Klien</h3>

    {{-- FORM PENCARIAN --}}
    <form action="{{ route('clients.index') }}" method="GET" class="d-flex">
        <input type="text" name="search" class="form-control" placeholder="Cari klien..."
               value="{{ request('search') }}">
        <button class="btn btn-primary ms-2">Cari</button>
    </form>

    {{-- TOMBOL TAMBAH (HANYA ADMIN) --}}
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('clients.create') }}" class="btn btn-primary ms-3">+ Tambah Klien</a>
    @endif
  </div>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Perusahaan</th>
        <th>Kontak</th>
        {{-- Kolom Aksi hanya untuk admin --}}
        @if(auth()->user()->role === 'admin')
            <th>Aksi</th>
        @endif
      </tr>
    </thead>
    <tbody>
      @forelse ($clients as $client)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $client->nama }}</td>
          <td>{{ $client->perusahaan }}</td>
          <td>{{ $client->kontak }}</td>

          {{-- ACTION BUTTONS (HANYA ADMIN) --}}
          @if(auth()->user()->role === 'admin')
          <td>
            <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-warning btn-sm">Edit</a>

            <form action="{{ route('clients.destroy', $client->id) }}" method="POST" class="d-inline">
              @csrf
              @method('DELETE')
              <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
            </form>
          </td>
          @endif
        </tr>
      @empty
        <tr>
          <td colspan="5" class="text-center">Belum ada data klien.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

</div>
@endsection
