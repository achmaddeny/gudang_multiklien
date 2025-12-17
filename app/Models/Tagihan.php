<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    protected $fillable = [
        'nomor_tagihan',
        'tanggal',
        'barang_keluar_id',
        'jumlah',
        'harga_satuan',
        'total_harga',
        'status'
    ];

    public function barangKeluar()
    {
        return $this->belongsTo(BarangKeluar::class);
    }

    // Tambahkan relasi client melalui barang keluar
    public function client()
    {
        return $this->hasOneThrough(Client::class, BarangKeluar::class, 'id', 'id', 'barang_keluar_id', 'client_id');
    }
}
