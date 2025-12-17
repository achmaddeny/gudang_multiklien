<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use Carbon\Carbon;

class DashboardController extends Controller
{
    // ============================================
    // DASHBOARD DEFAULT (tidak dipakai lagi nanti)
    // ============================================
    public function index()
    {
        // Hitung total
        $totalKlien    = Client::count();
        $totalBarang   = Barang::count();

        // Hitung hari ini
        $today = Carbon::today();

        $barangMasukHariIni  = BarangMasuk::whereDate('created_at', $today)->count();
        $barangKeluarHariIni = BarangKeluar::whereDate('created_at', $today)->count();

        return view('dashboard', compact(
            'totalKlien',
            'totalBarang',
            'barangMasukHariIni',
            'barangKeluarHariIni'
        ));
    }

    // ============================================
    // DASHBOARD ADMIN
    // ============================================
    public function admin()
    {
        // Data sama seperti index()
        $totalKlien    = Client::count();
        $totalBarang   = Barang::count();

        $today = Carbon::today();

        $barangMasukHariIni  = BarangMasuk::whereDate('created_at', $today)->count();
        $barangKeluarHariIni = BarangKeluar::whereDate('created_at', $today)->count();

        return view('dashboard.admin', compact(
            'totalKlien',
            'totalBarang',
            'barangMasukHariIni',
            'barangKeluarHariIni'
        ));
    }

    // ============================================
    // DASHBOARD CLIENT
    // ============================================
    public function client()
    {
        // Client hanya melihat barang
        $barang = Barang::all();

        return view('dashboard.client', compact('barang'));
    }
}
