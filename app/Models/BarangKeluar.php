<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'barang_id',
        'jumlah',
        'tanggal_keluar',
        'keterangan'
    ];

    // Relasi ke barang
    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    // ✅ Tambahkan relasi ke Client
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}
