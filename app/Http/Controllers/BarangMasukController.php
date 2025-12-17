<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\Client;

class BarangMasukController extends Controller
{
    public function index()
    {
        $barangMasuks = BarangMasuk::with(['barang', 'client'])->latest()->get();
        return view('barang_masuk.index', compact('barangMasuks'));
    }

    public function create()
    {
        $clients = Client::all();
        return view('barang_masuk.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'nama' => 'required',
            'kode' => 'required',
            'jumlah' => 'required|integer|min:1',
            'lokasi' => 'required',
            'tanggal_masuk' => 'required|date',
            'harga' => 'required|integer|min:0',
        ]);

        // Cek apakah barang sudah ada berdasarkan kode
        $barang = Barang::where('kode', $request->kode)->first();

        if ($barang) {
            // UPDATE barang yang sudah ada (termasuk client_id)
            $barang->update([
                'client_id' => $request->client_id,            
                'nama' => $request->nama,                     
                'stok' => $barang->stok + $request->jumlah,
                'harga' => $request->harga,
                'lokasi' => $request->lokasi,
                'tanggal_masuk' => $request->tanggal_masuk,
            ]);

        } else {
            // BUAT barang baru
            $barang = Barang::create([
                'client_id' => $request->client_id,
                'nama' => $request->nama,
                'kode' => $request->kode,
                'stok' => $request->jumlah,
                'lokasi' => $request->lokasi,
                'tanggal_masuk' => $request->tanggal_masuk,
                'harga' => $request->harga,
            ]);
        }

        // CATAT RIWAYAT BARANG MASUK
        BarangMasuk::create([
            'client_id' => $request->client_id,
            'barang_id' => $barang->id,
            'jumlah' => $request->jumlah,
            'tanggal_masuk' => $request->tanggal_masuk,
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang masuk berhasil ditambah!');
    }
}
