<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use App\Models\BarangKeluar;
use Illuminate\Http\Request;

class TagihanController extends Controller
{
    // ============================
    // 1. INDEX + SEARCH
    // ============================
    public function index(Request $request)
    {
        $search = $request->search;

        $tagihans = Tagihan::with(['barangKeluar.client', 'barangKeluar.barang'])
            ->when($search, function ($query, $search) {
                $query->where('nomor_tagihan', 'like', "%{$search}%")
                      ->orWhere('status', 'like', "%{$search}%")
                      ->orWhereHas('barangKeluar.client', function ($q) use ($search) {
                          $q->where('nama', 'like', "%{$search}%");
                      })
                      ->orWhereHas('barangKeluar.barang', function ($q) use ($search) {
                          $q->where('nama', 'like', "%{$search}%");
                      });
            })
            ->get();

        return view('tagihan.index', compact('tagihans'));
    }

    // ============================
    // 2. CREATE
    // ============================
    public function create()
    {
        $barangKeluar = BarangKeluar::with(['client', 'barang'])->get();
        return view('tagihan.create', compact('barangKeluar'));
    }

    // ============================
    // 3. STORE
    // ============================
    public function store(Request $request)
    {
        $request->validate([
            'barang_keluar_id' => 'required',
            'jumlah' => 'required|numeric',
            'harga_satuan' => 'required|numeric',
        ]);

        $total = $request->jumlah * $request->harga_satuan;

        Tagihan::create([
            'nomor_tagihan' => 'INV-' . time(),
            'tanggal' => now(),
            'barang_keluar_id' => $request->barang_keluar_id,
            'jumlah' => $request->jumlah,
            'harga_satuan' => $request->harga_satuan,
            'total_harga' => $total,
            'status' => 'belum bayar',
        ]);

        return redirect()->route('tagihan.index')->with('success', 'Tagihan berhasil dibuat.');
    }

    // ============================
    // 4. SHOW
    // ============================
    public function show($id)
    {
        $tagihan = Tagihan::with(['barangKeluar.client', 'barangKeluar.barang'])
            ->findOrFail($id);

        return view('tagihan.show', compact('tagihan'));
    }

    // ============================
    // 5. EDIT
    // ============================
    public function edit($id)
    {
        $tagihan = Tagihan::with(['barangKeluar.client', 'barangKeluar.barang'])
            ->findOrFail($id);

        $barangKeluar = BarangKeluar::with(['client', 'barang'])->get();

        return view('tagihan.edit', compact('tagihan', 'barangKeluar'));
    }

    // ============================
    // 6. UPDATE
    // ============================
    public function update(Request $request, $id)
    {
        $request->validate([
            'barang_keluar_id' => 'required',
            'jumlah' => 'required|numeric',
            'harga_satuan' => 'required|numeric',
            'status' => 'required'
        ]);

        $total = $request->jumlah * $request->harga_satuan;

        $tagihan = Tagihan::findOrFail($id);
        $tagihan->update([
            'barang_keluar_id' => $request->barang_keluar_id,
            'jumlah' => $request->jumlah,
            'harga_satuan' => $request->harga_satuan,
            'total_harga' => $total,
            'status' => $request->status
        ]);

        return redirect()->route('tagihan.index')->with('success', 'Tagihan berhasil diperbarui.');
    }

    // ============================
    // 7. DESTROY
    // ============================
    public function destroy($id)
    {
        $tagihan = Tagihan::findOrFail($id);
        $tagihan->delete();

        return redirect()->route('tagihan.index')->with('success', 'Tagihan berhasil dihapus.');
    }
}
