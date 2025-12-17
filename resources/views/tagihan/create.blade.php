@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Buat Tagihan Baru (Otomatis)</h2>

    <a href="{{ route('tagihan.index') }}" class="btn btn-secondary mb-3">
        ← Kembali
    </a>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('tagihan.store') }}" method="POST">
                @csrf

                {{-- PILIH BARANG KELUAR --}}
                <div class="mb-3">
                    <label class="form-label">Pilih Barang Keluar</label>
                    <select id="bkSelect" name="barang_keluar_id" class="form-control" required>
                        <option value="">-- pilih --</option>
                        @foreach($barangKeluar as $bk)
                            <option 
                                value="{{ $bk->id }}"
                                data-jumlah="{{ $bk->jumlah }}"
                                data-harga="{{ $bk->barang->harga ?? 0 }}"
                                data-client="{{ $bk->client->nama ?? '' }}"
                                data-clientid="{{ $bk->client->id ?? '' }}"
                            >
                                {{ $bk->barang->nama ?? 'Barang Tidak Ditemukan' }} - {{ $bk->jumlah }} unit
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- CLIENT (OTOMATIS) --}}
                <div class="mb-3">
                    <label class="form-label">Client</label>
                    <input id="client_nama" type="text" class="form-control" readonly>

                    {{-- Hidden input dikirim ke controller --}}
                    <input id="client_id" type="hidden" name="client_id">
                </div>

                {{-- JUMLAH --}}
                <div class="mb-3">
                    <label class="form-label">Jumlah Keluar (otomatis)</label>
                    <input id="jumlah" type="number" name="jumlah" class="form-control" readonly>
                </div>

                {{-- HARGA --}}
                <div class="mb-3">
                    <label class="form-label">Harga Sewa per Rak (otomatis)</label>
                    <input id="harga_sewa" type="number" name="harga_satuan" class="form-control" readonly>
                </div>

                {{-- TOTAL --}}
                <div class="mb-3">
                    <label class="form-label">Total Harga Sewa (otomatis)</label>
                    <input id="total_harga" type="number" name="total_harga" class="form-control" readonly>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Tagihan
                </button>
            </form>

        </div>
    </div>
</div>

<script>
    const select = document.getElementById('bkSelect');
    const jumlah = document.getElementById('jumlah');
    const harga  = document.getElementById('harga_sewa');
    const total  = document.getElementById('total_harga');

    const clientNama = document.getElementById('client_nama');
    const clientID   = document.getElementById('client_id');

    select.addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];

        const jml = opt.getAttribute('data-jumlah') || 0;
        const hrg = opt.getAttribute('data-harga') || 0;

        jumlah.value = jml;
        harga.value = hrg;
        total.value = jml * hrg;

        // SET CLIENT
        clientNama.value = opt.getAttribute('data-client') || '';
        clientID.value   = opt.getAttribute('data-clientid') || '';
    });
</script>

@endsection
