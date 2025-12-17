@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
  <h3>Data Klien</h3>
  <a href="{{ route('clients.create') }}" class="btn btn-primary">+ Tambah Klien</a>
</div>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>Nama</th>
      <th>Perusahaan</th>
      <th>Kontak</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($clients as $client)
      <tr>
        <td>{{ $client->nama }}</td>
        <td>{{ $client->perusahaan }}</td>
        <td>{{ $client->kontak }}</td>
        <td>
          <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-warning btn-sm">Edit</a>
          <form action="{{ route('clients.destroy', $client->id) }}" method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm">Hapus</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection
