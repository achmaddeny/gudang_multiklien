@extends('layouts.app')

@section('content')

<div class="container">

    <div class="p-5 rounded-4"
        style="background: url('{{ asset('images/bg-gudang.jpeg') }}') center/cover; min-height: 260px; position: relative;">

        <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50 rounded-4"></div>

        <div class="position-relative text-center text-white">
            <h1 class="fw-bold display-5 mb-3">Gudang Sentosa Mandiri</h1>
            <p class="fs-5">Selamat datang di Pengelolaan Gudang Publik (Multi-Tenant Warehousing), {{ Auth::user()->name }} 👋</p>
        </div>
    </div>

    {{-- Statistik Dashboard --}}
    <div class="row mt-4">

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-3">
                <h5 class="fw-bold">Klien</h5>
                <p class="fs-2 text-primary">{{ $totalKlien }}</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-3">
                <h5 class="fw-bold">Barang</h5>
                <p class="fs-2 text-warning">{{ $totalBarang }}</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-3">
                <h5 class="fw-bold">Barang Masuk</h5>
                <p class="fs-2 text-success">{{ $barangMasukHariIni }}</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-3">
                <h5 class="fw-bold">Barang Keluar</h5>
                <p class="fs-2 text-danger">{{ $barangKeluarHariIni }}</p>
            </div>
        </div>

    </div>

</div>

@endsection
