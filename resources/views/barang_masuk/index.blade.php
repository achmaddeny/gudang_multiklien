@extends('layouts.app')

@section('content')
<div class="container mt-4 text-center">
    
    <h1 class="mb-4">Masukan Barang Disini</h1>

    {{-- Tombol Tambah Barang Masuk (HANYA ADMIN) --}}
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('barang_masuk.create') }}" 
        class="btn btn-primary mb-3">
            + Tambah Barang Masuk
        </a>
    @endif

</div>
@endsection
