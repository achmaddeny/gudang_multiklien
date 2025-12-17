<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Client;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $barangs = Barang::with('client')
            ->when($search, function ($query) use ($search) {
                $query->where('nama', 'like', "%$search%")
                      ->orWhere('kode', 'like', "%$search%");
            })
            ->orderBy('id', 'DESC')
            ->get();

        return view('barang.index', compact('barangs'));
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $clients = Client::all();

        return view('barang.edit', compact('barang', 'clients'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'client_id' => 'required|exists:clients,id',
            'kode' => 'required',
            'stok' => 'required|integer|min:0',
            'lokasi' => 'nullable',
            'tanggal_masuk' => 'required|date',
            'harga' => 'required|integer|min:0',
        ]);

        $barang = Barang::findOrFail($id);

        $barang->update([
            'nama' => $request->nama,
            'client_id' => $request->client_id,
            'kode' => $request->kode,
            'stok' => $request->stok,
            'lokasi' => $request->lokasi,
            'tanggal_masuk' => $request->tanggal_masuk,
            'harga' => $request->harga,
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diupdate!');
    }
}
