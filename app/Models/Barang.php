<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = [
    'client_id',
    'nama',
    'kode',
    'stok',
    'lokasi',
    'tanggal_masuk',
    'harga',
];

    public function barangMasuks()
    {
        return $this->hasMany(BarangMasuk::class);
    }

    //  RELASI KE TABEL CLIENT
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
