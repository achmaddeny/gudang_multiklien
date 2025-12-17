<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\Client;
use Illuminate\Http\Request;

class BarangKeluarController extends Controller
{
    public function index(Request $request)
    {
        // Ambil nilai pencarian
        $search = $request->search;

        // Query barang keluar + join barang + client
        $barangKeluar = BarangKeluar::with(['barang', 'client'])
            ->when($search, function ($query, $search) {
                $query->whereHas('barang', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('kode', 'like', "%{$search}%")
                      ->orWhere('lokasi', 'like', "%{$search}%");
                })
                ->orWhereHas('client', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('barang_keluar.index', compact('barangKeluar'));
    }

    public function create()
    {
        $barang  = Barang::all();
        $clients = Client::all();

        return view('barang_keluar.create', compact('barang', 'clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'barang_id' => 'required|exists:barangs,id',
            'jumlah'    => 'required|integer|min:1',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        // Cek stok
        if ($barang->stok < $request->jumlah) {
            return back()->with('error', 'Stok tidak cukup!');
        }

        // Simpan barang keluar
        BarangKeluar::create([
            'client_id'      => $request->client_id,
            'barang_id'      => $request->barang_id,
            'jumlah'         => $request->jumlah,
            'tanggal_keluar' => now(),
            'keterangan'     => $request->keterangan,
        ]);

        // Kurangi stok barang
        $barang->stok -= $request->jumlah;
        $barang->save();

        return redirect()->route('barang_keluar.index')
            ->with('success', 'Barang keluar berhasil dicatat!');
    }

    public function destroy($id)
    {
        $keluar = BarangKeluar::findOrFail($id);
        $barang = Barang::findOrFail($keluar->barang_id);

        // Kembalikan stok
        $barang->stok += $keluar->jumlah;
        $barang->save();

        // Hapus data
        $keluar->delete();

        return redirect()->route('barang_keluar.index')
            ->with('success', 'Data barang keluar berhasil dihapus!');
    }
}
