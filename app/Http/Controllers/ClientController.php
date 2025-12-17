<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Tampilkan daftar klien + fitur pencarian
     */
    public function index(Request $request)
    {
        // Ambil keyword dari input pencarian
        $search = $request->input('search');

        // Query pencarian
        $clients = Client::when($search, function ($query, $search) {
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('perusahaan', 'like', "%{$search}%")
                  ->orWhere('kontak', 'like', "%{$search}%");
        })->get();

        return view('clients.index', compact('clients', 'search'));
    }

    /**
     * Halaman form tambah data
     */
    public function create()
    {
        return view('clients.create');
    }

    /**
     * Simpan data baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'perusahaan' => 'required',
            'kontak' => 'required',
        ]);

        Client::create($request->all());

        return redirect()->route('clients.index')
            ->with('success', 'Klien berhasil ditambahkan');
    }

    /**
     * Halaman edit
     */
    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    /**
     * Update data klien
     */
    public function update(Request $request, Client $client)
    {
        $client->update($request->all());

        return redirect()->route('clients.index')
            ->with('success', 'Data klien berhasil diperbarui');
    }

    /**
     * Hapus data klien
     */
    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()->route('clients.index')
            ->with('success', 'Klien berhasil dihapus');
    }
}
